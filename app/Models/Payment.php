<?php

namespace App\Models;

use App\Services\Payment\BankTransferService;
use App\Services\Payment\MomoService;
use App\Services\Payment\VnpayService;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    const METHOD_BANK = "bank_transfer";
    const METHOD_VNPAY = "vnpay";
    const METHOD_MOMO = "momo";

    const EVENT_CREATE_REQUEST = 'create_request';   // Tạo QR Bank, gọi API lấy link thanh toán
    const EVENT_CALLBACK_RETURN = 'callback_return'; // User thanh toán xong, bị redirect về web (GET Request)
    const EVENT_USER_CANCEL     = 'user_cancel';     // User bấm nút "Hủy đơn" (Dùng cho Bank Transfer)
    const EVENT_USER_CONFIRM    = 'user_confirm';    // Ghi nhận sự kiện hệ thống báo chuyển khoản thành công
    const EVENT_WEBHOOK_IPN     = 'webhook_ipn';     // Momo/VNPAY bắn webhook
    const EVENT_QUERY_STATUS    = 'query_status';    // Cronjob tự đi hỏi trạng thái
    const EVENT_REFUND          = 'refund_request';  // Admin hoàn tiền
    const EVENT_SYSTEM_ERROR    = 'system_error';


    protected $fillable = [
        'order_id',
        'payment_method',
        'event_type',
        'payload_sent',
        'payload_received',
        'status_code',
        'ip_address',
        'message'
    ];

    protected $casts = [
        'payload_sent' => 'array',
        'payload_received' => 'array'
    ];



    public static function listMethod()
    {
        return [
            self::METHOD_BANK => [
                'id' => self::METHOD_BANK,
                'name' => 'Chuyển khoản',
                'icon_type' => 'fontawesome',
                'icon' => 'fa-solid fa-building-columns',
                'color' => 'blue',
                'service' => BankTransferService::class
            ],

            self::METHOD_VNPAY => [
                'id' => self::METHOD_VNPAY,
                'name' => 'VNPAY',
                'icon_type' => 'svg',
                'icon' => asset("payment-icon/VNPAY.svg"),
                'color' => 'purple',
                'service' => VnpayService::class
            ],

            self::METHOD_MOMO => [
                'id' => self::METHOD_MOMO,
                'name' => 'Momo',
                'icon_type' => 'svg',
                'icon' => asset("payment-icon/MOMO-Logo-App.svg"),
                'color' => 'pink',
                'service' => MomoService::class
            ],
        ];
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
    public static function methods()
    {
        $methods = self::listMethod();
        return collect($methods)->map(function ($item) {
            return (object) $item;
        });
    }

    public static function getMethodById($id)
    {
        $methods = self::methods();
        return $methods->where('id', $id)->first() ?? null;
    }
}
