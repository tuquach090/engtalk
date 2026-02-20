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


class OrderController extends Controller
{
    public function index()
    {
        $NumberHelper = NumberHelper::class;
        $OrderClass = Order::class;
        $methods = Payment::methods();
        $orders = Order::with('items')->latest()->paginate(10);
        return view('admin.orders.index', compact('orders', 'methods', 'NumberHelper', 'OrderClass'));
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
        if ($status == Order::STATUS_PAID && $order->payment_method === Payment::METHOD_BANK) {
            $transactionData = [
                'payment_gateway_code' => "MANUAL_BANK_" . $order->order_code . "_" . $order->user_id,
                'description' => "{$user->type} {$user->name} duyệt thủ công (Bank Transfer)"
            ];
        }

        // 3. XỬ LÝ HOÀN TIỀN
        if ($status == Order::STATUS_REFUNDED) {
            $refundType = $request->input('refund_type', Transaction::REFUND_TYPE_API);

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
}
