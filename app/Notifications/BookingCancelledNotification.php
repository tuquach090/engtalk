<?php

namespace App\Notifications;

use App\Models\Admin;
use App\Models\Booking;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BookingCancelledNotification extends Notification implements ShouldQueue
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
        // 1. Database là bắt buộc cho tất cả (In-app)
        $channels = ['database'];

        // 2. Giáo viên nhận Mail khi Học viên hủy
        if ($notifiable instanceof Teacher && $this->booking->cancel_reason === Booking::REASON_STUDENT_CANCELLED) {
            $channels[] = 'mail';
        }

        // 3. Học viên nhận Mail khi Giáo viên báo bận (Hủy)
        if ($notifiable instanceof Student && $this->booking->cancel_reason === Booking::REASON_TEACHER_CANCELLED) {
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

        // 1. Trường hợp gửi cho Học viên (Giáo viên hủy/báo bận)
        if ($this->booking->cancel_reason === Booking::REASON_TEACHER_CANCELLED) {
            $subject = $this->isAdminAction 
                ? '🔴 Quản trị viên hủy lớp - Giáo viên báo bận' 
                : '🔴 Thông báo đổi lịch - Giáo viên báo bận: ' . $this->booking->teacher->name;

            return (new MailMessage)
                ->subject($subject)
                ->view('emails.notifications.student.cancel-booking', [
                    'booking' => $this->booking,
                    'student' => $notifiable,
                    'time'    => $time,
                    'date'    => $date,
                    'isAdminAction' => $this->isAdminAction
                ]);
        }

        // 2. Trường hợp gửi cho Giáo viên (Học viên hủy)
        $subject = $this->isAdminAction 
            ? '🔴 Quản trị viên hủy lớp - Học viên báo bận' 
            : '🔴 Hủy Lịch Dạy - Học viên: ' . $this->booking->student->name;

        return (new MailMessage)
            ->subject($subject)
            ->view('emails.notifications.teacher.cancel-booking', [
                'booking' => $this->booking,
                'teacher' => $notifiable,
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
        $url = route('home');
        $title = 'Thông báo hủy lịch';
        $message = "Buổi học lúc {$time} ngày {$date} đã bị hủy.";

        // --- XÁC ĐỊNH NỘI DUNG DỰA TRÊN VAI TRÒ NHẬN THÔNG BÁO ---

        // 1. Nếu là ADMIN (Cần biết rõ ai hủy ai)
        if ($notifiable instanceof Admin) {
            $url = route('admin.bookings');
            if ($reason === Booking::REASON_TEACHER_CANCELLED) {
                $title = $this->isAdminAction ? '[Admin thao tác] Hủy lịch' : 'Giáo viên hủy lịch';
                $message = $this->isAdminAction 
                    ? "Quản trị viên đã hủy hệ thống lớp của GV {$this->booking->teacher->name} (Lý do: Giáo viên báo bận)." 
                    : "Giáo viên {$this->booking->teacher->name} đã báo bận/hủy lịch với học viên {$this->booking->student->name}.";
            } else {
                $title = $this->isAdminAction ? '[Admin thao tác] Hủy lịch' : 'Học viên hủy lịch';
                $message = $this->isAdminAction 
                    ? "Quản trị viên đã hủy hệ thống lớp học của HV {$this->booking->student->name} (Lý do: Học viên báo bận/hủy)."
                    : "Học viên {$this->booking->student->name} đã hủy lịch học với giáo viên {$this->booking->teacher->name}.";
            }
        }
        // 2. Nếu là HỌC VIÊN (Chỉ nhận tin khi Giáo viên hủy)
        elseif ($notifiable instanceof Student) {
            $url = route('student.index');
            $title = $this->isAdminAction ? 'Trung tâm hủy lịch' : 'Giáo viên báo bận';
            $message = $this->isAdminAction
                ? "Quản trị viên One2Eng đã thao tác hủy lớp học lúc {$time} ngày {$date} của giáo viên {$this->booking->teacher->name}. Hệ thống đã hoàn trả buổi học."
                : "Giáo viên {$this->booking->teacher->name} đã báo bận ca học lúc {$time} ngày {$date}. Hệ thống đã hoàn trả buổi học.";
        }
        // 3. Nếu là GIÁO VIÊN (Chỉ nhận tin khi Học viên hủy)
        elseif ($notifiable instanceof Teacher) {
            $url = route('teacher.index');
            $title = $this->isAdminAction ? 'Trung tâm hủy lịch' : 'Học viên hủy lịch';
            $message = $this->isAdminAction
                ? "Quản trị viên One2Eng đã thao tác hủy lớp học lúc {$time} ngày {$date} của học viên {$this->booking->student->name}."
                : "Học viên {$this->booking->student->name} đã hủy ca học lúc {$time} ngày {$date}.";
        }

        return [
            'type'       => 'booking_cancelled',
            'title'      => $title,
            'message'    => $message,
            'booking_id' => $this->booking->id,
            'url'        => $url . '?highlight=' . $this->booking->id,
            'icon'       => $reason === Booking::REASON_TEACHER_CANCELLED ? 'fa-solid fa-person-chalkboard' : 'fa-solid fa-calendar-xmark',
            'color'      => 'text-red-500'
        ];
    }
}
