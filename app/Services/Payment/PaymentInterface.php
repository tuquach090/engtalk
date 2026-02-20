<?php

namespace App\Services\Payment;

use Illuminate\Http\Request;

interface PaymentInterface
{
    /**
     * Tạo URL thanh toán hoặc xử lý logic tạo đơn hàng bên thứ 3
     * @param $order
     * @return string (Trả về URL redirect hoặc thông báo)
     */
    public function create($order);
    /*
    * Xử lý khi refund học phí
    */
    public function refund($order, $user);

    /**
     * Xử lý khi cổng thanh toán gọi lại (IPN/Callback/Return)
     */
    public function callback(Request $request);



    /**
     * Dịch mã lỗi từ cổng thanh toán
     * @param string|int $code Mã lỗi trả về (resultCode, vnp_ResponseCode...)
     * @return string
     */
    public function getErrorMessage($code);
}
