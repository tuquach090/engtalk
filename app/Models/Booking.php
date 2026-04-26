<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use App\Observers\BookingObserver;

#[ObservedBy(BookingObserver::class)]
class Booking extends Model
{
    protected $fillable = [
        'student_id',
        'teacher_id',
        'schedule_id',
        'enrollment_id',
        'status',
        'cancel_reason',
        'note',
        'cancel_note',
        'meeting_link'
    ];

    const STATUS_BOOKED  = 'booked';  // Đã được đặt nhưng chưa diễn ra
    const STATUS_CANCELLED = 'cancelled'; // Đã bị hủy (Có thể do học viên, giáo viên hoặc hệ thống)
    const STATUS_COMPLETED = 'completed'; // Đã diễn ra thành công (Học viên đã tham gia, giáo viên đã dạy)

    const REASON_STUDENT_CANCELLED = 'student_cancelled'; // Học viên chủ động hủy (Có thể hủy trước, có thể báo trước)
    const REASON_TEACHER_CANCELLED = 'teacher_cancelled'; // Giáo viên chủ động hủy (Có thể hủy trước, có thể báo trước)
    const REASON_STUDENT_NO_SHOW  = 'student_no_show'; // Học viên không tham gia (Không hủy trước, không báo trước)
    const REASON_TEACHER_NO_SHOW  = 'teacher_no_show'; // Giáo viên không dạy (Không báo trước, có thể do sự cố đột xuất)
    const REASON_SYSTEM_ERROR     = 'system_error'; // Lỗi hệ thống (Có thể do lỗi kỹ thuật, lỗi thanh toán, lỗi lịch, v.v.)

    const ACTION_LIMIT_HOURS = 1; // Số giờ giới hạn để đặt lịch trước giờ dạy
    const MAX_PENDING_BOOKINGS = 4; // Số buổi học tối đa được phép đặt lịch trước mà chưa diễn ra
    const GRACE_PERIOD_MINUTES = 5; // Số phút tối đa cho phép học viên suy nghĩ lại để hủy khi đặt lịch sát giờ học VD: đặt lịch lớp 10:00 lúc 9:00 được phép hủy lớp từ 9:00 -> 9:05 quá thời gian trên lớp sẽ ko cho phép họ hủy nữa

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    public function teacher()
    {
        return $this->belongsTo(Teacher::class, 'teacher_id');
    }

    public function schedule()
    {
        return $this->belongsTo(Schedule::class, 'schedule_id');
    }

    public function enrollment()
    {
        return $this->belongsTo(Enrollment::class, 'enrollment_id');
    }

    public function review()
    {
        return $this->hasOne(BookingReview::class);
    }

    public function evaluation()
    {
        return $this->hasOne(Evaluation::class);
    }

    public static function getStatus()
    {
        return [
            self::STATUS_BOOKED => 'Đã đặt',
            self::STATUS_CANCELLED => 'Đã hủy',
            self::STATUS_COMPLETED => 'Đã hoàn thành',
        ];
    }

    public static function getCancelReasons()
    {
        return [
            self::REASON_STUDENT_CANCELLED => 'Học viên chủ động hủy',
            self::REASON_TEACHER_CANCELLED => 'Giáo viên chủ động hủy',
            self::REASON_STUDENT_NO_SHOW  => 'Học viên không tham gia',
            self::REASON_TEACHER_NO_SHOW  => 'Giáo viên không dạy',
            self::REASON_SYSTEM_ERROR     => 'Lỗi hệ thống',
        ];
    }

    public function getCancelReasonTextAttribute()
    {
        $reasons = self::getCancelReasons();
        return $reasons[$this->cancel_reason] ?? null;
    }

    public function getStatusTextAttribute()
    {
        $statuses = self::getStatus();
        return $statuses[$this->status] ?? null;
    }


    public function getCanCancelAttribute()
    {
        // 1. Tính thời gian bắt đầu học
        $startDateTime = Carbon::parse($this->schedule->date)
            ->setTimeFromTimeString($this->schedule->start_time);

        // 2. Logic 1: Thời gian hiện tại cộng 1 tiếng vẫn còn bé hơn giờ học?
        $isMoreThanOneHour = now()->addHours(self::ACTION_LIMIT_HOURS)->lessThan($startDateTime);

        // 3. Logic 2: Vừa đặt chưa quá 5 phút?
        $isWithinGracePeriod = now()->diffInMinutes($this->created_at) <= self::GRACE_PERIOD_MINUTES;

        return $isMoreThanOneHour || $isWithinGracePeriod;
    }

    public function getHasStartedAttribute()
    {
        if (!$this->schedule) {
            return true;
        }
        $startDateTime = Carbon::parse($this->schedule->date)
            ->setTimeFromTimeString($this->schedule->start_time);

        return $startDateTime->isPast();
    }

    /**
     * Tự động xuất thông tin Badge cho UI dựa vào Status và Lý do hủy
     * Gọi ở View: $booking->ui_badge->text và $booking->ui_badge->class
     */
    public function getUiBadgeAttribute()
    {
        // 1. NHÓM SẮP TỚI (Sắp diễn ra / Chờ học)
        if ($this->status === self::STATUS_BOOKED) {
            // Check xem ca học có diễn ra trong hôm nay không
            $isToday = Carbon::parse($this->schedule->date)->isToday();

            return $this->responseUiBadge(
                $isToday ? 'Hôm nay' : 'Đã đặt',
                $isToday ? 'bg-yellow-100 text-yellow-600 font-bold px-3 py-1 rounded-full text-[10px] block text-center' : 'bg-blue-100 text-blue-600 font-bold px-3 py-1 rounded-full text-[10px] block text-center'
            );
        }

        // 2. NHÓM LỊCH SỬ ĐÃ HỌC (Hoàn thành / Vắng mặt)
        if ($this->status === self::STATUS_COMPLETED) {
            return $this->responseUiBadge(
                'Đã hoàn thành',
                'bg-green-100 text-green-600 font-bold px-3 py-1 rounded-full text-[10px] block text-center'
            );
        }

        // Nếu nhóm trạng thái STUDENT_NO_SHOW vào tab Lịch sử (Trạng thái DB có thể là CANCELLED hoặc một status riêng)
        if ($this->cancel_reason === self::REASON_STUDENT_NO_SHOW) {
            return $this->responseUiBadge(
                'Vắng mặt',
                'bg-red-100 text-red-600 font-bold px-3 py-1 rounded-full text-[10px] block text-center'
            );
        }

        // 3. NHÓM ĐÃ HỦY (Theo UI thiết kế)
        if ($this->status === self::STATUS_CANCELLED) {
            return match ($this->cancel_reason) {
                self::REASON_STUDENT_CANCELLED => $this->responseUiBadge(
                    'Học viên hủy',
                    'text-red-600 border border-red-200 bg-red-50 font-bold px-2 py-1 rounded text-[10px] block text-center'
                ),
                self::REASON_TEACHER_CANCELLED => $this->responseUiBadge(
                    'Giáo viên hủy',
                    'text-purple-600 border border-purple-200 bg-purple-50 font-bold px-2 py-1 rounded text-[10px] block text-center'
                ),
                self::REASON_TEACHER_NO_SHOW => $this->responseUiBadge(
                    'GV vắng mặt',
                    'text-purple-600 border border-purple-200 bg-purple-50 font-bold px-2 py-1 rounded text-[10px] block text-center'
                ),
                self::REASON_SYSTEM_ERROR => $this->responseUiBadge(
                    'Hệ thống hủy',
                    'text-gray-500 border border-gray-200 bg-gray-50 font-bold px-2 py-1 rounded text-[10px] block text-center'
                ),
                default => $this->responseUiBadge(
                    'Đã hủy',
                    'text-gray-500 border border-gray-200 bg-gray-50 font-bold px-2 py-1 rounded text-[10px] block text-center'
                ),
            };
        }

        return $this->responseUiBadge('Không xác định', 'bg-gray-100 text-gray-500');
    }

    private function responseUiBadge($text, $class)
    {
        return (object) [
            'text'  => $text,
            'class' => $class,
        ];
    }

    public function getDropdownBgColorAttribute()
    {
        return match ($this->status) {
            self::STATUS_COMPLETED => 'bg-green-50 text-green-600 border-green-200',
            self::STATUS_CANCELLED => 'bg-red-50 text-red-600 border-red-200',
            default => 'bg-blue-50 text-blue-600 border-blue-200',
        };
    }

    public function getDropdownCaretColorAttribute()
    {
        return match ($this->status) {
            self::STATUS_COMPLETED => 'bg-green-100 text-green-600 border-green-200 hover:bg-green-200',
            self::STATUS_CANCELLED => 'bg-red-100 text-red-600 border-red-200 hover:bg-red-200',
            default => 'bg-blue-100 text-blue-600 border-blue-200 hover:bg-blue-200',
        };
    }
}
