<?php

namespace App\Http\Controllers\Student;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Services\OrderService;
use App\Services\Payment\PaymentFactory;
use App\Services\PaymentService;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    private function handleResponsePaymentFactory($response, $paymentLog)
    {
        $data = $response->data ?? (object)[];
        $logData = data_get($data, 'data_payment_log', []);
        if (!empty($logData)) {
            $paymentLog->update((array)$logData);
        }
        if (!empty($response->error)) {
            $redirectUrl = data_get($data, 'redirect_url') ?? route('student.index');
            return redirect($redirectUrl)->with('error', $response->message ?? 'Giao dịch thất bại');
        }

        $this->processOrderUpdate($data);
        return $this->resolveResponseAction($data);
    }

    /**
     * Xử lý cập nhật đơn hàng nếu có dữ liệu
     */
    private function processOrderUpdate($data)
    {
        $updateData = data_get($data, 'data_order_update.data_update');
        $status = data_get($data, 'data_order_update.status');
        if (!empty($updateData) && !empty($status)) {
            app(OrderService::class)->update($updateData, $status);
        }
    }

    /**
     * Xác định hành động trả về 
     */
    private function resolveResponseAction($data)
    {
        // Ưu tiên Redirect
        if ($url = data_get($data, 'redirect_url')) {
            return redirect($url);
        }

        // Sau đó đến View
        if ($view = data_get($data, 'view')) {
            $compactData = data_get($data, 'compact', []);
            return view($view, (array)$compactData);
        }
    }

    public function index(Request $request)
    {
        $orderCode = $request->input('order_code');

        $order = Order::with('user', 'items')
            ->where('order_code', $orderCode)
            ->where('user_id', Auth::id())
            ->firstOrFail();


        if ($order->status !== Order::STATUS_PENDING) {
            return redirect()->route('payment.result', ['order_code' => $orderCode]);
        }

        if (!PaymentFactory::isValid($order->payment_method)) {
            $data = ['order' => $order, 'cancel_reason' => "Cổng thanh toán không hợp lệ"];
            app(OrderService::class)->update($data, Order::STATUS_FAILED);
            return redirect()->route('payment.result', ['order_code' => $orderCode])
                ->with('message', 'Cổng thanh toán không hợp lệ.');
        }

        // Khởi tạo paymentLog
        $paymentLog = app(PaymentService::class)->create($order->id, $order->payment_method, Payment::EVENT_CREATE_REQUEST);

        $response = PaymentFactory::make($order->payment_method)->create($order);

        return $this->handleResponsePaymentFactory($response, $paymentLog);
    }

    public function callback(Request $request)
    {
        $method = null;
        // 1. Check Bank Transfer
        if ($request->filled('payment_method') && $request->input('payment_method') == 'bank_transfer') {
            $method = Payment::METHOD_BANK;
        }

        // 2. Check VNPay (Dấu hiệu: vnp_TmnCode)
        elseif ($request->has('vnp_TmnCode')) {
            $method = Payment::METHOD_VNPAY;
        }

        // 3. Check MoMo (Dấu hiệu: partnerCode HOẶC resultCode)
        elseif ($request->has('partnerCode') || $request->has('orderId')) {
            $method = Payment::METHOD_MOMO;
        }

        // 4. Nếu không nhận diện được
        if (!PaymentFactory::isValid($method)) {
            return redirect()->route('payment.result', ['status' => 'failed'])
                ->with('message', 'Cổng thanh toán không hợp lệ.');
        }


        // Khởi tạo paymentLog
        $paymentLog = app(PaymentService::class)->create(null, $method, Payment::EVENT_CALLBACK_RETURN);

        // Gọi services callback
        $response = PaymentFactory::make($method)->callback($request);

        return $this->handleResponsePaymentFactory($response, $paymentLog);
    }

    public function webhook(Request $request) {}

    public function result($order_code)
    {
        $order = Order::where('order_code', $order_code)->firstOrFail();
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }
        $theme = $order->theme ?? [
            'color' => 'red',
            'icon' => 'fa-triangle-exclamation',
            'animation' => '',
            'title' => 'Lỗi dữ liệu',
            'desc' => 'Không tìm thấy thông tin đơn hàng.',
            'primary_btn' => [
                'text' => 'Về trang chủ',
                'url' => url('/'),
                'icon' => 'fa-house',
            ],
        ];
        return view('orders.payment.result', compact('order', 'theme'));
    }
}
