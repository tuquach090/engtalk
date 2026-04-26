<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Schedule extends Model
{
    const STATUS_AVAILABLE = 'available'; // Trống, sẵn sàng cho học viên book
    const STATUS_BOOKED    = 'booked';    // Đã có người book
    const STATUS_DISABLED  = 'disabled';  // Đã bị vô hiệu hóa (Giáo viên bận/đóng ca)

    protected $fillable = [
        'teacher_id',
        'date',
        'start_time',
        'end_time',
        'status',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'date' => 'date',
    ];


    public static function timeSlots()
    {
        return [
            '07:00',
            '08:00',
            '09:00',
            '10:00',
            '11:00',
            '13:00',
            '14:00',
            '15:00',
            '16:00',
            '17:00',
            '18:00',
            '19:00',
            '20:00',
            '21:00',
            '22:00',
            '23:00',
        ];
    }

    /**
     * Lấy ngày tháng năm kèm theo Thứ (đã dịch sang tiếng Việt)
     * Ví dụ: Thứ Hai, 15/08/2026
     */
    public function getFullFormattedDateAttribute()
    {
        $date = Carbon::parse($this->date);

        if ($date->isToday()) {
            return 'Hôm nay ' . $date->format('d/m');
        }

        if ($date->isTomorrow()) {
            return 'Ngày mai ' . $date->format('d/m');
        }

        return $date->translatedFormat('l, d/m/Y');
    }


    public function getFormattedDateAttribute()
    {
        return Carbon::parse($this->date)->format('d/m/Y');
    }

    public function getFormattedTimeAttribute()
    {
        return Carbon::parse($this->start_time)->format('H:i');
    }

    public function getFormattedEndTimeAttribute()
    {
        return Carbon::parse($this->end_time)->format('H:i');
    }
    public function getIsoStartTimeAttribute()
    {
        $startDateTime = Carbon::parse($this->date)->setTimeFromTimeString(
            $this->start_time
        );
        return $startDateTime->toIso8601String();
    }
    public function getIsoEndTimeAttribute()
    {
        $startDateTime = Carbon::parse($this->date)->setTimeFromTimeString($this->start_time);
        $endDateTime = Carbon::parse($this->date)->setTimeFromTimeString($this->end_time);

        // Xử lý cấn ngày (vd: 23:00 -> 00:00)
        if ($endDateTime->lessThan($startDateTime)) {
            $endDateTime->addDay();
        }

        return $endDateTime->toIso8601String();
    }

    // Accessor: Tự động phân loại buổi học
    public function getSessionAttribute()
    {
        $hour = Carbon::parse($this->start_time)->hour;
        if ($hour < 12) return 'morning';
        if ($hour < 18) return 'afternoon';
        return 'evening';
    }

    public function getIsPastBookingTimeAttribute()
    {
        $dateStr = $this->date->format('Y-m-d');
        $slotDateTime = Carbon::parse($dateStr . ' ' . $this->start_time);
        return Carbon::now()->addHours(Booking::ACTION_LIMIT_HOURS)->greaterThan($slotDateTime);
    }

    public static function statuses($status = null)
    {
        $statuses = [
            Str::upper(self::STATUS_AVAILABLE) => self::STATUS_AVAILABLE,
            Str::upper(self::STATUS_BOOKED)   => self::STATUS_BOOKED,
            Str::upper(self::STATUS_DISABLED)  => self::STATUS_DISABLED,
        ];
        if (array_key_exists($status, $statuses) && !empty($status)) {
            return $statuses[$status];
        }
        return $statuses;
    }

    public function booking()
    {
        return $this->hasOne(Booking::class, 'schedule_id');
    }

    public function teacher()
    {
        return $this->belongsTo(Teacher::class, 'teacher_id');
    }

    public function creator()
    {
        return $this->belongsTo(Admin::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(Admin::class, 'updated_by');
    }

    public function scopeAvailable($query)
    {
        return $query->where('status', self::STATUS_AVAILABLE);
    }

    public function scopeBooked($query)
    {
        return $query->where('status', self::STATUS_BOOKED);
    }

    public function scopeDisabled($query)
    {
        return $query->where('status', self::STATUS_DISABLED);
    }
}
