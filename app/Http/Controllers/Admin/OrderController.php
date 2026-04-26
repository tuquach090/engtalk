<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\NumberHelper;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Transaction;
use App\Services\OrderService;
use App\Services\Payment\PaymentFactory;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Notifications\OrderPaidNotification;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $NumberHelper = NumberHelper::class;
        $OrderClass = Order::class;
        $PaymentClass = Payment::class;
        $methods = Payment::methods();
        $statuses = Order::getLabelByStatus();
        

        // 1. Khởi tạo Query Builder
        $query = Order::with('items')->latest();

        // 2. Xử lý tìm kiếm (Search keyword)
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('order_code', 'like', '%' . $search . '%')
                    ->orWhere('user_name', 'like', '%' . $search . '%')
                    ->orWhere('user_email', 'like', '%' . $search . '%')
                    ->orWhere('user_phone', 'like', '%' . $search . '%'); // Thêm tìm theo SĐT cho đầy đủ
            });
        }

        // 3. Xử lý lọc theo ngày tạo (Date)
        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->input('date'));
        }

        // 4. Xử lý lọc theo trạng thái (Status)
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        // 5. Xử lý lọc theo phương thức thanh toán (Method)
        if ($request->filled('method')) {
            $query->where('payment_method', $request->input('method'));
        }

        // 6. Thực thi truy vấn và phân trang
        $orders = $query->paginate(10)->withQueryString();

        return view('admin.orders.index', compact('orders', 'methods', 'NumberHelper', 'OrderClass', 'statuses', 'PaymentClass'));
    }

    public function detail(Order $order)
    {
        $order->load('histories', 'items', 'user');
        $OrderClass = Order::class;
        $NumberHelper = NumberHelper::class;
        $PaymentClass = Payment::class;
        $TransactionClass = Transaction::class;
        return view('admin.orders.detail', compact('order', 'NumberHelper', 'OrderClass', 'PaymentClass', 'TransactionClass'));
    }

    public function update(Request $request, Order $order)
    {


        // 1. VALIDATION
        $request->validate([
            'status'           => 'required|in:' . implode(',', [Order::STATUS_PAID, Order::STATUS_CANCELLED, Order::STATUS_REFUNDED]),
            'cancel_reason'    => 'nullable|string',
            'transaction_code' => 'nullable|string',
            'description'      => 'nullable|string',

            // Các field cho Modal Hoàn tiền
            'refund_type'      => 'nullable|in:' . implode(',', [Transaction::REFUND_TYPE_API, Transaction::REFUND_TYPE_MANUAL]),
            'refund_note'      => 'required_if:refund_type,' . Transaction::REFUND_TYPE_MANUAL . '|nullable|string|max:500',
            'proof_image'      => 'required_if:refund_type,' . Transaction::REFUND_TYPE_MANUAL . '|nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);
        $status = $request->input('status');
        $user   = Auth::guard('admin')->user();
        $transactionData = [];

        // 2. XỬ LÝ DUYỆT THANH TOÁN THỦ CÔNG 
        if ($status == Order::STATUS_PAID) {
            $imagePath = null;


            if ($request->hasFile('proof_image')) {
                $imagePath = $request->file('proof_image')->store('payment_proofs', 'public');
            }

            $transactionData = [
                'payment_gateway_code' => $request->input('transaction_code', "MANUAL_APPROVE_" . $order->order_code . "_" . $order->user_id),
                'description' => $request->input('description', "{$user->type} {$user->name} duyệt thủ công"),
                'proof_image' => $imagePath,
                'processed_by' => $user->id,
            ];
        }

        // 3. XỬ LÝ HOÀN TIỀN
        if ($status == Order::STATUS_REFUNDED) {
            $refundType = $request->input('refund_type', Transaction::REFUND_TYPE_API);

            if ($order->payment_method === Payment::METHOD_BANK && $refundType !== Transaction::REFUND_TYPE_MANUAL) {
                return redirect()->back()->with('error', 'Lỗi: Đơn hàng thanh toán bằng Chuyển khoản (Bank) BẮT BUỘC phải hoàn tiền thủ công và đính kèm chứng từ!');
            }

            if ($refundType === Transaction::REFUND_TYPE_API) {

                $paymentLog = app(PaymentService::class)->create($order->id, $order->payment_method, Payment::EVENT_REFUND);
                $paymentFactoryResponse = PaymentFactory::make($order->payment_method)->refund($order, $user);

                $data = (object) $paymentFactoryResponse->data;
                $logData = data_get($data, 'data_payment_log', []);
                $paymentLog->update((array) $logData);
                // Fail fast nếu API báo lỗi
                if ($paymentFactoryResponse->error) {
                    return redirect()->back()->with('error', $paymentFactoryResponse->message);
                }

                $transactionData = (array) data_get($data, 'transaction_data', []);
                $transactionData['processed_by'] = $user->id;
            } elseif ($refundType === Transaction::REFUND_TYPE_MANUAL) {
                $imagePath = null;
                if ($request->hasFile('proof_image')) {
                    $imagePath = $request->file('proof_image')->store('refund_proofs', 'public');
                }
                // Tạo Transaction Data cho việc hoàn tay
                $transactionData = [
                    'payment_gateway_code' => 'MANUAL_REF_' . time() . '_' . $order->id,
                    'payment_method'       => Payment::METHOD_BANK,
                    'type'                 => Transaction::TYPE_REFUND,
                    'amount'               => $order->total_amount, // Hoàn 100%
                    'description'          => $request->input('refund_note'),
                    'proof_image'          => $imagePath,
                    'processed_by'         => $user->id,
                ];
            }
        }

        // 4. CHUẨN BỊ DỮ LIỆU CẬP NHẬT ĐƠN HÀNG
        $dataUpdate = [
            'order'            => $order,
            'user'             => $user,
            'cancel_reason'    => $request->input("cancel_reason", null),
            'transaction_data' => $transactionData
        ];

        $orderServiceResponse = app(OrderService::class)->update((object) $dataUpdate, $status);

        // 5. TRẢ VỀ KẾT QUẢ
        return redirect()->back()->with(
            $orderServiceResponse->error ? "error" : "success",
            $orderServiceResponse->message
        );
    }

    public function resendEmail(Order $order)
    {
        try {
            if (!$order->user) {
                return redirect()->back()->with('error', 'Không tìm thấy thông tin người dùng liên kết với đơn hàng này.');
            }

            $order->user->notify(new OrderPaidNotification($order));
            return redirect()->back()->with('success', 'Đã gửi thông báo và biên lai đến: ' . $order->user_email);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }
}
