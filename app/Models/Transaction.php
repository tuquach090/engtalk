<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'order_id',
        'transaction_code',
        'type',
        'amount',
        'payment_method',
        'status',
        'payment_gateway_code',
        'description',
        'proof_image', // Ảnh chứng từ (nếu có)
        'processed_by' // ID của admin đã xử lý giao dịch (nếu có)
    ];

    const TYPE_PAYMENT = 'payment'; // Thu tiền
    const TYPE_REFUND  = 'refund';  // Hoàn tiền

    const REFUND_TYPE_API = 'api'; // Hoàn tiền tự động qua API
    const REFUND_TYPE_MANUAL = 'manual'; // Hoàn tiền thủ công (Admin   xử lý)

    // Định nghĩa trạng thái
    const STATUS_PENDING = 'pending';
    const STATUS_SUCCESS = 'success';
    const STATUS_FAILED  = 'failed';

    public function order()
    {
        return $this->belongsTo(Order::class)->withTrashed();
    }

    public function processedByUser()
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    public static function prefixTransactionCode($type)
    {
        $types = [
            self::TYPE_PAYMENT => 'PAY',
            self::TYPE_REFUND => "REF"
        ];

        if (array_key_exists($type, $types)) {
            return $types[$type];
        }

        return $type;
    }


    public static function refundType($rf_type)
    {
        $types = [
            self::REFUND_TYPE_API => 'api',
            self::REFUND_TYPE_MANUAL => "manual"
        ];

        if (array_key_exists($rf_type, $types)) {
            return $types[$rf_type];
        }

        return $rf_type;
    }



    public static function totalIncome()
    {
        return (int)Transaction::where('type', self::TYPE_PAYMENT)->sum('amount');
    }
}
