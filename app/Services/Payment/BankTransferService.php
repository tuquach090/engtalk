<?php

namespace App\Services\Payment;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Setting;
use App\Services\Payment\PaymentInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class BankTransferService implements PaymentInterface
{
    private function buildErrorResponse($message, $payloadReceived)
    {
        return $this->response(true, $message, [
            'redirect_url'     => route('student.index'),
            'data_payment_log' => [
                'payload_sent'     => [],
                'payload_received' => $payloadReceived,
                'status_code'      => 500,
                'message'          => $message
            ]
        ]);
    }

    private function response(bool $error, string $message, $data = [])
    {
        return (object) [
            'error' => $error,
            'message' => $message,
            'data' => (object)$data
        ];
    }

    public function create($order)
    {
        $expireMinutes = 30;
        $createdAt = $order->created_at;
        $expireAt = $createdAt->copy()->addMinutes($expireMinutes);

        $secondsRemaining = now()->diffInSeconds($expireAt, false);

        $bankSettingJson = Setting::where('setting_key', 'bank')->value('setting_value');
        $bankData        = json_decode($bankSettingJson, true) ?? [];
        $bankCode        = $bankData['code'] ?? 'ACB';
        $bankAccount     = $bankData['account_no'] ?? '012345798';
        $bankAccountName = $bankData['account_name'] ?? "NGUYENVANA";
        $payment_method  = Payment::METHOD_BANK;
        $amount          = $order->total_amount;
        $content         = $order->order_code;
        $qrUrl = "https://img.vietqr.io/image/{$bankCode}-{$bankAccount}-compact.png?amount={$amount}&addInfo={$content}&accountName={$bankAccountName}";


        $dataPaymentLog = [
            'payload_sent' =>  [
                'bank_code'    => $bankCode,
                'account_no'   => $bankAccount,
                'amount'       => $amount,
                'content'      => $content,
                'qr_url'       => $qrUrl
            ],
            'status_code' => 200,
            'message' => 'Người dùng truy cập trang thanh toán chuyển khoản'
        ];

        $dataRes = [
            'view' => 'orders.payment.index',
            'compact' => compact(
                'payment_method',
                'order',
                'qrUrl',
                'bankAccount',
                'bankCode',
                'bankAccountName',
                'content',
                'secondsRemaining'
            ),
            'data_payment_log' => $dataPaymentLog
        ];

        return $this->response(false, 'Người dùng truy cập trang thanh toán chuyển khoản', $dataRes);
    }

    public function refund($order, $user)
    {
        $transaction_data = [
            'payment_gateway_code' => "MANUAL_BANK_" . $order->order_code . "_" . $order->user_id,
            'description' => "{$user->type} {$user->name} duyệt thủ công (Bank Transfer)"
        ];

        return $this->response(false, "Đã hoàn tiền đơn hàng #{$order->order_code}", ['transaction_data' => $transaction_data]);
    }


    public function callback(Request $request)
    {
        // 1. VALIDATE DỮ LIỆU
        $request->merge(['payment' => $request->boolean('payment')]);

        $validator = Validator::make($request->all(), [
            'order_code' => 'required|string',
            'payment'    => 'required|boolean'
        ]);

        if ($validator->fails()) {
            return $this->buildErrorResponse('Dữ liệu không hợp lệ', $request->all());
        }

        // 2. TÌM ĐƠN HÀNG
        $orderCode = $request->order_code;
        $order = Order::with('user')->where('order_code', $orderCode)->first();

        // Security Check: Đảm bảo đơn hàng tồn tại và đúng là của người đang đăng nhập
        if (!$order || $order->user_id !== Auth::id()) {
            return $this->buildErrorResponse($this->getErrorMessage('ORDER_NOT_FOUND'), $request->all());
        }

        // 3. XỬ LÝ TRẠNG THÁI (Mapping)
        $isPaymentConfirmed = $request->boolean('payment');

        // Xác định status và message dựa trên hành động user
        $status = match ($isPaymentConfirmed) {
            true  => Order::STATUS_PROCESSING, // User báo đã ck -> Chờ admin duyệt
            false => Order::STATUS_CANCELLED,  // User bấm hủy
        };

        $message = match ($isPaymentConfirmed) {
            true  => 'Đã ghi nhận yêu cầu. Vui lòng chờ hệ thống đối soát giao dịch (1-3 phút).',
            false => 'Đã hủy đơn hàng thành công!',
        };

        $logMessage = match ($isPaymentConfirmed) {
            true  => 'Người dùng xác nhận đã chuyển khoản',
            false => 'Người dùng hủy đơn hàng (Bank Transfer)',
        };

        // 4. CHUẨN BỊ DỮ LIỆU UPDATE
        $dataUpdate = [
            'order' => $order,
            'user'  => $order->user,
        ];

        if ($status === Order::STATUS_CANCELLED) {
            $dataUpdate['cancel_reason'] = $logMessage;
        }
        // Với Bank Transfer, trạng thái PROCESSING chưa cần transaction_data phức tạp, 
        // hoặc có thể lưu ảnh bill nếu có upload (xử lý sau).
        $user = Auth::user();
        // 5. CHUẨN BỊ LOG PAYMENT
        $paymentLogData = [
            'order_id'         => $order->id,
            'payment_method'   => $order->payment_method, // Cần thiết để log đúng loại
            'payload_sent'     => [],
            'payload_received' => $request->all(),
            'status_code'      => 200,
            'message'          => $logMessage,
        ];

        // 6. TRẢ KẾT QUẢ VỀ 
        return $this->response(false, $message, [
            'redirect_url'      => route('payment.result', ['order_code' => $orderCode]),

            // Controller sẽ dùng cục này gọi OrderService->update()
            'data_order_update' => [
                'data_update' => $dataUpdate,
                'status'      => $status
            ],

            // Controller sẽ dùng cục này để gọi PaymentService->create() (Log)
            'data_payment_log'  => $paymentLogData,
        ]);
    }

    public function getErrorMessage($code)
    {
        return match ($code) {
            'ORDER_NOT_FOUND' => 'Không tìm thấy đơn hàng hoặc bạn không có quyền truy cập.',
            'INVALID_STATUS'  => 'Trạng thái đơn hàng không hợp lệ để xác nhận (Đơn đã hoàn thành hoặc bị hủy).',
            'SYSTEM_ERROR'    => 'Có lỗi xảy ra, vui lòng thử lại sau.',
            default           => 'Lỗi không xác định.'
        };
    }
}
