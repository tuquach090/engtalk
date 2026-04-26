<?php

namespace App\Notifications;

use App\Models\Booking;
use App\Models\Student;
use App\Models\Teacher;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BookingNoShowNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public $booking;
    public $isAdminAction;

    public function __construct(Booking $booking, $isAdminAction = false)
    {
        $this->booking = $booking;
        $this->isAdminAction = $isAdminAction;
    }

    /**
     * Determine notification channels.
     */
    public function via(object $notifiable): array
    {
        $channels = ['database'];

        // Only Student receives Email for No Show events (both their own fault or teacher's fault)
        if ($notifiable instanceof Student) {
            $channels[] = 'mail';
        }

        return $channels;
    }

    /**
     * Mail body.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $time = Carbon::parse($this->booking->schedule->start_time)->format('H:i');
        $date = Carbon::parse($this->booking->schedule->date)->format('d-m-Y');

        if ($this->booking->cancel_reason === Booking::REASON_STUDENT_NO_SHOW) {
            return (new MailMessage)
                ->subject('🔴 Thông báo Vắng Mặt - Buổi học: ' . $date)
                ->view('emails.notifications.student.student-no-show', [
                    'booking' => $this->booking,
                    'student' => $notifiable,
                    'time'    => $time,
                    'date'    => $date,
                    'isAdminAction' => $this->isAdminAction
                ]);
        }

        // REASON_TEACHER_NO_SHOW
        return (new MailMessage)
            ->subject('🟢 Xin lỗi sự cố lớp học - Hoàn trả Session')
            ->view('emails.notifications.student.teacher-no-show', [
                'booking' => $this->booking,
                'student' => $notifiable,
                'time'    => $time,
                'date'    => $date,
                'isAdminAction' => $this->isAdminAction
            ]);
    }

    /**
     * Database body (In-app).
     */
    public function toDatabase(object $notifiable): array
    {
        $time = Carbon::parse($this->booking->schedule->start_time)->format('H:i');
        $date = Carbon::parse($this->booking->schedule->date)->format('d-m-Y');
        $reason = $this->booking->cancel_reason;

        // Default Student No Show
        $url = route('home');
        $title = $this->isAdminAction ? '[Admin] Vắng mặt ca học' : 'Vắng mặt ca học';
        $message = "Bạn đã vắng mặt lúc {$time} ngày {$date}. Hệ thống đã thu phí buổi học này.";
        if ($this->isAdminAction) {
            $message = "Quản trị viên đã ghi nhận bạn vắng mặt lúc {$time} ngày {$date}. Hệ thống đã thu phí buổi học này.";
        }
        
        $icon = 'fa-solid fa-user-xmark';
        $color = 'text-red-500';

        if ($notifiable instanceof Student) {
            $url = route('student.index');
            if ($reason === Booking::REASON_TEACHER_NO_SHOW) {
                $title = $this->isAdminAction ? '[Admin thao tác] Sự cố giáo viên' : 'Sự cố giáo viên';
                $message = $this->isAdminAction 
                   ? "Quản trị viên ghi nhận giáo viên vắng mặt ca học {$time} ngày {$date}. Hệ thống đã cộng trả lại 1 session cho bạn."
                   : "Giáo viên vắng mặt ca học {$time} ngày {$date}. Hệ thống đã cộng trả lại 1 session cho bạn.";
                $icon = 'fa-solid fa-gift';
                $color = 'text-green-500';
            }
        } elseif ($notifiable instanceof Teacher) {
            $url = route('teacher.index');
            if ($reason === Booking::REASON_STUDENT_NO_SHOW) {
                $title = $this->isAdminAction ? '[Admin] Học viên vắng mặt' : 'Học viên vắng mặt';
                $message = $this->isAdminAction
                    ? "Admin xác nhận học viên {$this->booking->student->name} vắng mặt ở ca dạy {$time} ngày {$date}."
                    : "Học viên {$this->booking->student->name} vắng mặt ở ca dạy {$time} ngày {$date}.";
                $icon = 'fa-solid fa-user-minus';
                $color = 'text-orange-500';
            } else {
                $title = $this->isAdminAction ? '[Admin] Cảnh cáo vắng dạy' : 'Cảnh cáo vắng dạy';
                $message = $this->isAdminAction
                    ? "Admin đã ghi nhận bạn vấp lỗi không tham gia ca dạy học viên {$this->booking->student->name} lúc {$time}."
                    : "Bạn đã vấp lỗi không tham gia ca dạy học viên {$this->booking->student->name} lúc {$time}.";
                $icon = 'fa-solid fa-triangle-exclamation';
                $color = 'text-red-600';
            }
        }

        return [
            'type'       => 'booking_no_show',
            'title'      => $title,
            'message'    => $message,
            'booking_id' => $this->booking->id,
            'url'        => $url . '?highlight=' . $this->booking->id,
            'icon'       => $icon,
            'color'      => $color
        ];
    }
}
