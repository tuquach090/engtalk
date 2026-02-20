<?php

namespace App\Services;

use App\Models\Voucher;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class VoucherService
{
    /**
     * Xử lý áp dụng mã giảm giá
     * * @param string $code Mã voucher
     * @param float $subtotal Tổng tiền hàng
     * @param object|null $user User đang mua (để check giới hạn dùng)
     * @return object|stdClass Kết quả trả về
     */
    public function applyVoucher($code, $subtotal, $user = null)
    {
        // 1. Nếu không có mã thì trả về 0
        if (empty($code)) {
            return $this->response(true, 'Không có mã giảm giá.');
        }

        if (empty($subtotal)) {
            return $this->response(true, 'Thiếu thông tin subtotal.');
        }

        $voucher = Voucher::where('code', $code)->first();

        // 2. Kiểm tra tồn tại
        if (!$voucher) {
            return $this->response(true, 'Mã giảm giá không tồn tại.');
        }

        // 3. Kiểm tra tính hợp lệ cơ bản (Model đã viết hàm checkValid)
        // (Active, Ngày tháng, Số lượng tổng, Đơn tối thiểu)
        $checkValid = $voucher->checkValid($subtotal);
        if ($checkValid !== true) {
            return $this->response(true, $checkValid);
        }

        // 4. Kiểm tra giới hạn riêng của User (User Limit)
        // Nếu user đã đăng nhập, ta cần đếm xem họ đã dùng mã này bao nhiêu lần trong bảng orders
        if ($user && $voucher->user_limit > 0) {
            $usedCount = Order::where('user_id', $user->id)
                ->where('voucher_code', $code)
                ->whereIn('status', [
                    Order::STATUS_PAID,
                    Order::STATUS_PENDING,
                    Order::STATUS_PROCESSING
                ])
                ->count();

            if ($usedCount >= $voucher->user_limit) {
                return $this->response(true, 'Bạn đã hết lượt sử dụng mã giảm giá này.');
            }
        }

        // 5. Tính toán số tiền giảm (Model đã viết hàm calculateDiscountAmount)
        $discountAmount = $voucher->calculateDiscountAmount($subtotal);

        $data =  [
            'discount_amount' => $discountAmount,
            'voucher' => $voucher // Trả về cả object voucher để lưu ID nếu cần
        ];

        return $this->response(false, 'Áp dụng mã giảm giá thành công!', $data);
    }

    public function incrementUsage($code)
    {
        if (empty($code)) {
            return;
        }
        Voucher::where('code', $code)->increment('usage_count');
    }
    public function decrementUsage($code)
    {
        if (empty($code)) {
            return;
        }
        Voucher::where('code', $code)
            ->where('usage_count', '>', 0)
            ->decrement('usage_count');
    }

    /**
     * Helper tạo response chuẩn
     */
    private function response(bool $error, string $message, $data = [])
    {
        return (object)['error' => $error, 'message' => $message, 'data' => (object)$data];
    }
}
