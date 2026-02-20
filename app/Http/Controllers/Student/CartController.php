<?php

namespace App\Http\Controllers\Student;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Course;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Models\Payment;

class CartController extends Controller
{

    public function add(Request $request, Course $course)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();


        if ($user->hasInCart($course->id)) {
            return back()->with('warning', 'Khóa học này đã nằm trong giỏ hàng của bạn rồi.');
        }
        Cart::create([
            'user_id' => $user->id,
            'course_id' => $course->id,
        ]);

        if ($request->has('buy_now') && $request->input('buy_now') == true) {
            return redirect()->route('orders.checkout');
        }

        return back()->with('add-cart-success', true)
            ->with('course_name', $course->name)
            ->with('course_thumb', $course->thumb);
    }

    public function remove(Request $request, Cart $cart)
    {
        $openCart = $request->input('open_cart', true);
        $payment_method = $request->input('payment_method', Payment::METHOD_BANK);
        $cart->delete();

        return back()->with('openCart', (bool)$openCart)->withInput(['payment_method' => $payment_method]);
    }
}
