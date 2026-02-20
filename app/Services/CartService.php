<?php

namespace App\Services;

use App\Models\Cart;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class CartService
{
    protected $voucherService;

    public function __construct(VoucherService $voucherService)
    {
        $this->voucherService = $voucherService;
    }

    private function response(bool $error, string $message, $data = [])
    {
        return (object) ['error' => $error, 'message' => $message, 'data' => (object)$data];
    }

    public function handleCarts($voucher_code = "")
    {
        $user = Auth::guard('web')->user();

        if (!$user) {
            return $this->response(true, "Người dùng không hợp lệ hoặc không có quyền truy cập vào giỏ hàng này !");
        }

        // Lấy giỏ hàng
        $carts = Cart::with('course')->where('user_id', $user->id)->get();
        if (!$carts || $carts->count() == 0) {
            return $this->response(true, "Giỏ hàng không tồn tại hoặc bị xóa");
        }

        // Map courses & tính Subtotal
        $courses = $carts->map(function ($cartItem) {
            $cartItem->course->cart_id = $cartItem->id;
            return $cartItem->course ?? [];
        });

        $subtotal = $courses->sum('sale_price');

        $voucher_discount_amount = 0;
        $voucher_message = null; // Biến để lưu thông báo lỗi/thành công
        $voucher_id = null;      // Lưu ID voucher để sau này lưu vào order
        $voucher_type = null;
        $voucher_value = null;
        $add_voucher = false;

        if (!empty($voucher_code)) {
            // Gọi Service để tính toán
            $res = $this->voucherService->applyVoucher($voucher_code, $subtotal, $user);

            if (!$res->error) {
                $voucher_discount_amount = $res->data->discount_amount;
                $voucher_id = $res->data->voucher->id;
                $voucher_message = $res->message;
                $voucher_type = $res->data->voucher->discount_type;
                $voucher_value = $res->data->voucher->discount_value;
                $add_voucher = true;
            } else {
                $voucher_message = $res->message;
                $voucher_code = null;
                $voucher_discount_amount = 0;
            }
        }

        // Tính tổng cuối cùng
        $total_amount = $subtotal - $voucher_discount_amount;

        // Đảm bảo không âm
        if ($total_amount < 0) $total_amount = 0;

        $data = [
            'add_voucher' => $add_voucher,
            'user' => $user,
            'courses' => $courses,
            'subtotal' => $subtotal,
            'total_amount' => $total_amount,
            'voucher_message' => $voucher_message,
            'voucher_id' => $voucher_id,
            'voucher_code' => $voucher_code,
            'voucher_value' => $voucher_value, // Giá trị gốc của voucher (% hoặc số tiền)
            'voucher_type' => $voucher_type, //Loại giảm giá của voucher (percent, fixed)
            'voucher_discount_amount' => $voucher_discount_amount, //Số tiền thực sẽ trừ vào thanh toán
        ];


        return $this->response(false, 'Xử lý giỏ hàng thành công', $data);
    }

    public function removeCart($user_id)
    {
        if (!$user_id) return null;
        Cart::where('user_id', $user_id)->delete();
    }
}
