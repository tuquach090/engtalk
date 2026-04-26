<?php

namespace App\Notifications;

use App\Models\Admin;
use App\Models\Evaluation;
use App\Models\Student;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Illuminate\Queue\SerializesModels;

class TeacherEvaluatedNotification extends Notification implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $evaluation;

    public function __construct(Evaluation $evaluation)
    {
        $this->evaluation = $evaluation;
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        $isAdmin = $notifiable instanceof Admin;
        $booking = $this->evaluation->booking;
        $teacherName = $this->evaluation->teacher->name;

        if ($isAdmin) {
            $url = route('admin.bookings') . '?highlight=' . $booking->id;
            $title = 'Báo cáo học tập mới';
            $message = "Giáo viên {$teacherName} vừa gửi nhận xét cho học viên {$this->evaluation->student->name}. Điểm TB: {$this->evaluation->average_score}";
            $icon = 'fa-solid fa-chart-line';
            $color = 'text-blue-500';
        } else {
            // Đối với Student, có thể trỏ về trang dashboard hoặc chi tiết booking
            $url = route('student.index') . '#bookings';
            $title = 'Kết quả học tập mới';
            $message = "Giáo viên {$teacherName} vừa gửi đánh giá cho buổi học của bạn. Hãy xem ngay kết quả nhé!";
            $icon = 'fa-solid fa-graduation-cap';
            $color = 'text-green-600';
        }

        return [
            'type'          => 'evaluation_submitted',
            'title'         => $title,
            'message'       => $message,
            'evaluation_id' => $this->evaluation->id,
            'booking_id'    => $booking->id,
            'url'           => $url,
            'icon'          => $icon,
            'color'         => $color
        ];
    }
}
