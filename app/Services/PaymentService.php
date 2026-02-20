<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\Order;
use Illuminate\Support\Facades\Request;

class PaymentService
{
    /**
     * Ghi log giao dịch thanh toán (Request/Response)
     *
     * @param Order $order Đơn hàng liên quan
     * @param string $event Tên sự kiện (VD: CREATE_LINK, CALLBACK, QUERY_STATUS)
     * @param array $payloadSent Dữ liệu gửi đi (VD: Body gửi sang Momo)
     * @param array|null $payloadReceived Dữ liệu nhận về (VD: Response từ Momo)
     * @param int $statusCode Mã lỗi HTTP hoặc Mã lỗi logic (200, 400, 500...)
     * @param string|null $message Ghi chú hoặc thông báo lỗi
     * @return Payment
     */
    public function create(
        $order_id = null,
        string $payment_method,
        string $event,
        array $payloadSent = [],
        $payloadReceived = [],
        int $statusCode = 200,
        ?string $message = null
    ) {
        // Chuẩn bị dữ liệu
        $dataCreate = [
            'order_id'       => $order_id,
            'payment_method' => $payment_method,
            'event_type'     => $event,

            'payload_sent'     => $payloadSent,
            'payload_received' => $payloadReceived,

            'status_code'    => $statusCode,

            'ip_address'     => Request::ip(),

            'message'        => $message ?? 'Ghi nhận log hệ thống',
            'created_at'     => now(),
        ];

        return Payment::create($dataCreate);
    }
}
