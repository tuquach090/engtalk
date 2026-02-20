<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id',
        'course_id',

        'course_name',
        'discount_type',
        'discount_value',
        'price',
        'sale_price',

        // Snapshot Logic (Dùng cho Enrollment)
        'duration_days',
        'total_sessions',
        'each_time',
        // Snapshot Full (JSON)
        'course_data',
    ];

    protected $casts = [
        'course_data' => 'array',
        'price' => 'integer',
        'sale_price' => 'integer',
        'discount_value' => 'integer',
    ];


    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function enrollment()
    {
        return $this->hasOne(Enrollment::class);
    }

    protected function durationMonth(): Attribute
    {
        return Attribute::make(
            get: function () {
                if (!$this->duration_days) return 0;

                $months = $this->duration_days / 30;
                return (float)$months == (int)$months ? (int)$months : round($months, 1);
            }
        );
    }
}
