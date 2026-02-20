<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Enrollment extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Các trạng thái của gói học
     */
    const STATUS_ACTIVE    = 'active';
    const STATUS_EXPIRED   = 'expired';   // Hết hạn ngày
    const STATUS_EXHAUSTED = 'exhausted'; // Hết số buổi
    const STATUS_SUSPENDED = 'suspended'; // Bị Admin khóa
    const STATUS_REFUNDED = 'refunded'; // Thu hồi

    protected $fillable = [
        'user_id',
        'course_id',
        'order_id',
        'order_item_id',

        // Snapshot Data
        'course_name',
        'price_paid',

        // Quản lý buổi học (Booking Wallet)
        'duration_days',
        'each_time',
        'total_sessions',
        'remaining_sessions',

        // Trạng thái & Thời gian
        'status',
        'activated_at',
        'expired_at',
        'last_booking_at',

    ];

    /**
     * Ép kiểu dữ liệu tự động
     */
    protected $casts = [
        // Tự động chuyển về đối tượng Carbon để xử lý ngày tháng
        'expired_at'         => 'datetime',
        'last_booking_at'    => 'datetime',

        // Ép kiểu số
        'price_paid'         => 'integer',
        'total_sessions'     => 'integer',
        'remaining_sessions' => 'integer',
    ];

    public function statusCollection()
    {
        $list = [
            self::STATUS_ACTIVE => [
                'id' => self::STATUS_ACTIVE,
                'name' => 'Đang hoạt động',
                'color' => "blue",
                'classes' => 'group'
            ],
            self::STATUS_EXHAUSTED => [
                'id' => self::STATUS_EXHAUSTED,
                'name' => 'Đã dùng hết',
                'color' => 'gray',
                'classes' => 'group opacity-60 hover:opacity-100 transition'
            ],
            self::STATUS_EXPIRED => [
                'id' => self::STATUS_EXPIRED,
                'name' => "Hết hạn sử dụng",
                'color' => 'zinc',
                'classes' => 'group opacity-60 hover:opacity-100 transition'
            ],
            self::STATUS_SUSPENDED => [
                'id' => self::STATUS_SUSPENDED,
                'name' => "Bị khóa",
                'color' => 'red',
                'classes' => 'group opacity-60 hover:opacity-100 transition'
            ],
            self::STATUS_REFUNDED => [
                'id' => self::STATUS_REFUNDED,
                'name' => "Hoàn tiền",
                'color' => 'orange',
                'classes' => 'group opacity-60 hover:opacity-100 transition'
            ]
        ];

        return collect($list)->map(function ($item) {
            return (object) $item;
        });
    }


    public function getStatusLabelAttribute()
    {
        return $this->statusCollection()->where('id', $this->status)->first();
    }

    public function getPercentRemainingAttribute()
    {
        if ($this->total_sessions <= 0) return 0;

        return round(($this->remaining_sessions / $this->total_sessions) * 100, 2);
    }

    // --- RELATIONSHIPS ---

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function orderItem()
    {
        return $this->belongsTo(OrderItem::class);
    }

    // --- SCOPE ----

    public function scopeActive($query)
    {
        return $query->where('enrollments.status', self::STATUS_ACTIVE);
    }

    // --- HELPER FUNCTIONS ---

    /**
     * Kiểm tra xem gói này có thể book lịch được không
     */
    public function canBook()
    {
        // 1. Phải đang active
        if ($this->status !== self::STATUS_ACTIVE) {
            return false;
        }

        // 2. Phải còn buổi
        if ($this->remaining_sessions <= 0) {
            return false;
        }

        // 3. Phải còn hạn
        if ($this->expired_at && now()->gt($this->expired_at)) {
            return false;
        }

        return true;
    }

    /**
     * Trừ buổi học (Dùng khi Booking thành công)
     */
    public function deductSession($count = 1)
    {
        if ($this->remaining_sessions < $count) {
            return false;
        }

        $this->decrement('remaining_sessions', $count);
        $this->update(['last_booking_at' => now()]);

        // Nếu hết buổi thì có thể chuyển status
        if ($this->remaining_sessions == 0) {
            $this->update(['status' => self::STATUS_EXHAUSTED]);
        }

        return true;
    }
}
