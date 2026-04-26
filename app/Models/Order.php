<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use App\Models\Payment;
use App\Models\Student;
use App\Observers\OrderObserver;


#[ObservedBy(OrderObserver::class)] // Lắng nghe sự kiện Create và Update của Order để tạo lịch sử của đơn hàng quản lý ở Order Histories
class Order extends Model
{
    use SoftDeletes;

    const STATUS_PENDING   = 'pending';
    const STATUS_PAID      = 'paid';
    const STATUS_FAILED    = 'failed';
    const STATUS_CANCELLED = 'cancelled';
    const STATUS_REFUNDED  = 'refunded';
    const STATUS_PROCESSING  = 'processing';

    protected $fillable = [
        // 1. Thông tin User (Snapshot)
        'user_id',
        'user_name',
        'user_email',
        'user_phone',

        // 2. Thông tin đơn hàng
        'order_code',
        'subtotal',
        'voucher_code',
        'voucher_type',
        'voucher_value',
        'voucher_discount_amount',
        'total_amount',

        // 3. Trạng thái & Ghi chú
        'payment_method',
        'status',
        'note',          // Ghi chú của khách
        'cancel_reason', // Lý do hủy đơn (Admin/System)
        'paid_at',
        'cancelled_at',
        'refunded_at'
    ];


    protected $casts = [
        'paid_at' => 'datetime',
        'subtotal' => 'integer',
        'total_amount' => 'integer',
        'voucher_discount_amount' => 'integer',
    ];


    public function getStatusColorAttribute()
    {
        return match ($this->status) {
            self::STATUS_PENDING    => 'amber',
            self::STATUS_PROCESSING => 'blue',
            self::STATUS_PAID       => 'emerald',
            self::STATUS_FAILED     => 'red',
            self::STATUS_CANCELLED  => 'slate',
            self::STATUS_REFUNDED   => 'indigo',
            default => 'gray',
        };
    }

    public static function getLabelByStatus($status = null)
    {
        $list = [
            self::STATUS_PENDING    => 'Chờ thanh toán',
            self::STATUS_PAID       => 'Đã thanh toán',
            self::STATUS_FAILED     => 'Thất bại',
            self::STATUS_CANCELLED  => 'Đã hủy',
            self::STATUS_REFUNDED   => 'Đã hoàn tiền',
            self::STATUS_PROCESSING => 'Chờ xử lý',
        ];

        if (!$status) {
            return $list;
        }

        if (!array_key_exists($status, $list)) {
            return 'Không xác định';
        }

        return $list[$status];
    }

    public function getStatusLabelAttribute()
    {
        return self::getLabelByStatus($this->status);
    }

    public function getPaymentMethodLabelAttribute()
    {
        $methods = Payment::methods();
        $method = $methods->get($this->payment_method);
        return $method ? $method->name : 'Không xác định';
    }

    public function getThemeAttribute()
    {
        return match ($this->status) {
            // 1. THÀNH CÔNG (PAID)
            self::STATUS_PAID => [
                'color' => $this->status_color,
                'icon' => 'fa-circle-check',
                'animation' => 'animate-bounce-slow',
                'title' => 'Thanh toán thành công!',
                'desc' => 'Tuyệt vời! Bạn đã hoàn tất thanh toán và có thể bắt đầu học ngay.',
                'primary_btn' => [
                    'text' => 'Đặt lịch học ngay',
                    'url'  => route('booking'),
                    'icon' => 'fa-book-open',
                ],
            ],

            // 2. CHỜ XỬ LÝ (PROCESSING) - Bank Transfer
            self::STATUS_PROCESSING => [
                'color' => $this->status_color,
                'icon' => 'fa-spinner',
                'animation' => 'animate-spin-slow',
                'title' => 'Đang xử lý giao dịch',
                'desc' => 'Hệ thống đang đối soát khoản chuyển khoản của bạn. Vui lòng đợi trong giây lát (1-3 phút).',
                'primary_btn' => [
                    'text' => 'Kiểm tra đơn hàng',
                    'url'  => route('orders.detail', ['order_code' => $this->order_code]), // về chi tiết đơn hàng
                    'icon' => 'fa-list-check',
                ],
            ],

            // 3. CHỜ THANH TOÁN (PENDING)
            self::STATUS_PENDING => [
                'color' => $this->status_color,
                'icon' => 'fa-clock',
                'animation' => 'animate-pulse',
                'title' => 'Chờ thanh toán',
                'desc' => 'Đơn hàng đã được tạo nhưng chưa hoàn tất thanh toán.',
                'primary_btn' => [
                    'text' => 'Thanh toán ngay',
                    'url'  => route('payment.index', ['order_code' => $this->order_code]), // Gọi lại route thanh toán
                    'icon' => 'fa-credit-card',
                ],
            ],

            // 4. THẤT BẠI (FAILED)
            self::STATUS_FAILED => [
                'color' => $this->status_color,
                'icon' => 'fa-circle-xmark',
                'animation' => '',
                'title' => 'Giao dịch thất bại',
                'desc' => 'Rất tiếc, quá trình thanh toán đã gặp sự cố hoặc bị từ chối.',
                'primary_btn' => [
                    'text' => 'Mua khóa học khác',
                    'url'  => route('courses'),
                    'icon' => 'fa-rotate-right',
                ],
            ],

            // 5. ĐÃ HỦY (CANCELLED)
            self::STATUS_CANCELLED => [
                'color' => $this->status_color,
                'icon' => 'fa-ban',
                'animation' => '',
                'title' => 'Đơn hàng đã hủy',
                'desc' => 'Đơn hàng này đã bị hủy và không thể tiếp tục thanh toán.',
                'primary_btn' => [
                    'text' => 'Mua khóa học khác',
                    'url'  => route('courses'),
                    'icon' => 'fa-cart-plus',
                ],
            ],

            // 6. HOÀN TIỀN (REFUNDED)
            self::STATUS_REFUNDED => [
                'color' => $this->status_color,
                'icon' => 'fa-money-bill-transfer',
                'animation' => '',
                'title' => 'Đã hoàn tiền',
                'desc' => 'Đơn hàng này đã được hoàn tiền thành công.',
                'primary_btn' => [
                    'text' => 'Về trang cá nhân',
                    'url'  => route('student.index'),
                    'icon' => 'fa-house',
                ],
            ],

            // Mặc định (Phòng trường hợp lỗi data)
            default => [
                'color' => 'gray',
                'icon' => 'fa-question',
                'animation' => '',
                'title' => 'Trạng thái không xác định',
                'desc' => 'Không tìm thấy thông tin trạng thái đơn hàng.',
                'primary_btn' => [
                    'text' => 'Về trang chủ',
                    'url'  => url('/'),
                    'icon' => 'fa-house',
                ],
            ]
        };
    }



    public function user()
    {
        return $this->belongsTo(Student::class, 'user_id');
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    // Lịch sử đơn hàng
    public function histories()
    {
        return $this->hasMany(OrderHistory::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function transactionPayment()
    {
        return $this->hasMany(Transaction::class)->where('type', Transaction::TYPE_PAYMENT);
    }

    public function transactionRefund()
    {
        return $this->hasMany(Transaction::class)->where('type', Transaction::TYPE_REFUND);
    }
}
