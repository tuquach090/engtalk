<?php

namespace App\Http\Controllers\Student;

use App\Helpers\NumberHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOrderRequest;
use App\Models\Order;
use App\Models\Payment;
use App\Services\CartService;
use App\Services\OrderService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function detail($orderCode)
    {
        $order = Order::with('user', 'items', 'transactions', 'histories')->where('order_code', $orderCode)->firstOrFail();
        $PaymentClass = Payment::class;
        $OrderClass = Order::class;
        $NumberHelper = NumberHelper::class;
        return view('orders.detail', compact('order', 'PaymentClass', 'OrderClass', 'NumberHelper'));
    }

    public function checkout(Request $request)
    {
        $cartResponse = app(CartService::class)->handleCarts($request->input('voucher_code', ''));

        if ($cartResponse->error) {
            return redirect()->route('student.index')->with('error', $cartResponse->message);
        }

        $data = (array)$cartResponse->data;
        $data['methods'] = Payment::methods();
        $data['payment_method'] = $request->input('payment_method', Payment::METHOD_BANK);
        $data['NumberHelper'] = NumberHelper::class;

        return view('orders.checkout', $data);
    }

    public function store(StoreOrderRequest $request)
    {
        $orderData = $request->validated();

        $cartResponse = app(CartService::class)->handleCarts($orderData['voucher_code'] ?? '');

        if ($cartResponse->error) {
            return redirect()->route('student.index')->with('error', $cartResponse->message);
        }

        $data = $cartResponse->data;
        $data->payment_method = $orderData['payment_method'];

        $orderResponse = app(OrderService::class)->create($data);

        if ($orderResponse->error) {
            return redirect()->route('student.index')->with("error", $orderResponse->message);
        }

        $order = $orderResponse->data;

        return redirect()->route('payment.index', ['order_code' => $order->order_code])
            ->with('success', 'Đơn hàng đã được tạo thành công!');
    }
}
