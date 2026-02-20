<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Transaction;
use Exception;
use Illuminate\Support\Str;

class OrderService
{
    protected $voucherService;
    protected $transactionService;
    protected $enrollmentService;
    protected $cartService;

    public function __construct(
        VoucherService $voucherService,
        TransactionService $transactionService,
        EnrollmentService $enrollmentService,
        CartService $cartService
    ) {
        $this->voucherService = $voucherService;
        $this->transactionService = $transactionService;
        $this->enrollmentService = $enrollmentService;
        $this->cartService = $cartService;
    }

    protected function response(bool $error, string $message, $data = [])
    {
        return (object)['error' => $error, 'message' => $message, 'data' => (object)$data];
    }

    public function create($data)
    {
        $user = $data->user;
        $courses = $data->courses;

        // Tạo mã đơn hàng duy nhất
        do {
            $orderCode = 'ET' . date('dmy') . 'U' . $user->id  . strtoupper(Str::random(4));
        } while (Order::where('order_code', $orderCode)->exists());

        // Chuẩn bị dữ liệu Order
        $dataInsert = [
            'user_id' => $user->id,
            'user_name' => $data->user_name ?? $user->name,
            'user_email' => $data->user_email ?? $user->email,
            'user_phone' => $data->user_phone ?? ($user->profile->phone ?? null),

            'order_code' => $orderCode,
            'subtotal' => $data->subtotal,

            // Voucher data
            'voucher_code' => $data->voucher_code ?? null,
            'voucher_type' => $data->voucher_type ?? null,
            'voucher_value' => $data->voucher_value ?? null,
            'voucher_discount_amount' =>  $data->voucher_discount_amount ?? 0,

            'total_amount' => $data->total_amount,
            'payment_method' => $data->payment_method ?? Payment::METHOD_BANK,
            'note' => $data->note ?? null,
            'status' => Order::STATUS_PENDING,
        ];

        // 2. Tạo Order
        $order = Order::create($dataInsert);

        // 3. Chuẩn bị dữ liệu Order Items
        $dataOrderItemInsert = $courses->map(function ($course) {
            return [
                'course_id'     => $course->id,
                'course_name'   => $course->name,
                'discount_type' => $course->discount_type,
                'discount_value' => $course->discount_value,
                'price'         => $course->price,
                'sale_price'    => $course->sale_price,

                // Snapshot thông tin khóa học
                'duration_days' => $course->duration_days,
                'total_sessions' => $course->total_sessions,
                'each_time'     => $course->each_time,
                'course_data'   => $course->toArray(), // Lưu full JSON để đối soát sau này
            ];
        })->toArray();

        // 4. Lưu Order Items
        $order->items()->createMany($dataOrderItemInsert);

        // 5. Xóa giỏ hàng (Gọi qua service đã inject)
        $this->cartService->removeCart($user->id);

        // 6. Trừ lượt dùng Voucher (Gọi qua service đã inject)
        if (!empty($data->voucher_code) && ($data->voucher_discount_amount ?? 0) > 0) {
            $this->voucherService->incrementUsage($data->voucher_code);
        }

        // Trả về kết quả thành công
        return $this->response(false, 'Tạo Order thành công', $order);
    }


    public function update($data, $updateStatus)
    {
        return $this->$updateStatus((object)$data);
    }

    public function processing($data)
    {
        $order = $data->order;
        $order->update(['status' => Order::STATUS_PROCESSING]);
        return $this->response(false, "Đơn hàng {$order->order_code} đang được chờ xử lý");
    }

    public function cancelled($data)
    {
        $order = $data->order;
        $cancel_reason = $data->cancel_reason;
        $order_code = $order->order_code;


        $dataUpdate = [
            'status' => Order::STATUS_CANCELLED,
            'cancel_reason' => $cancel_reason ?? null,
            'cancelled_at' => now()
        ];

        $order->update($dataUpdate);

        if ($order->voucher_code) {
            $this->voucherService->decrementUsage($order->voucher_code);
        }

        return $this->response(false, "Đã hủy đơn hàng #{$order_code}");
    }

    public function paid($data)
    {
        $order = $data->order;
        $user = $data->user; //Admin hoặc học viên
        $transactionData = (object)$data->transaction_data;

        $dataUpdate = [
            'status' => Order::STATUS_PAID,
            'paid_at' => now()
        ];

        $order_code = $order->order_code;

        $order->update($dataUpdate);

        $this->transactionService->create($order, $user, Transaction::TYPE_PAYMENT, Transaction::STATUS_SUCCESS, $transactionData->payment_gateway_code, $transactionData->description);
        $this->enrollmentService->create($order);

        return $this->response(false, "Đơn hàng #{$order_code} thanh toán thành công", $data);
    }

    public function refunded($data)
    {
        $order = $data->order;
        $user = $data->user; //Admin hoặc học viên
        $transactionData = (object)$data->transaction_data;

        $dataUpdate = [
            'status' => Order::STATUS_REFUNDED,
            'refunded_at' => now()
        ];
        $order->update($dataUpdate);

        $this->transactionService->create($order, $user, Transaction::TYPE_REFUND, Transaction::STATUS_SUCCESS, $transactionData->payment_gateway_code, $transactionData->description);
        $this->enrollmentService->refund($order->id);
        if ($order->voucher_code) {
            $this->voucherService->decrementUsage($order->voucher_code);
        }

        return $this->response(false, "Đã hoàn tiền đơn hàng #{$order->order_code}", ['order' => $order]);
    }

    public function failed($data)
    {
        $order = $data->order;
        $cancel_reason = $data->cancel_reason;
        $order_code = $order->order_code;
        $dataUpdate = [
            'status' => Order::STATUS_FAILED,
            'cancel_reason' => $cancel_reason ?? null,
            'cancelled_at' => now()
        ];

        $order->update($dataUpdate);

        // --- HOÀN VOUCHER ---
        if ($order->voucher_code) {
            $this->voucherService->decrementUsage($order->voucher_code);
        }

        return $this->response(false, "Đơn hàng {$order_code} thanh toán thất bại ", ['order' => $order]);
    }
}
