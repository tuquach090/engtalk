<?php

namespace App\Notifications;

use App\Models\Booking;
use App\Models\Student;
use App\Models\Teacher;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class BookingCompletedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public $booking;

    public function __construct(Booking $booking)
    {
        $this->booking = $booking;
    }

    /**
     * Determine notification channels.
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Database body (In-app).
     */
    public function toDatabase(object $notifiable): array
    {
        $time = Carbon::parse($this->booking->schedule->start_time)->format('H:i');
        $date = Carbon::parse($this->booking->schedule->date)->format('d-m-Y');

        if ($notifiable instanceof Student) {
            $url = route('student.index');
            $title = 'Đánh giá buổi học';
            $message = "Buổi học lúc {$time} ngày {$date} đã hoàn tất. Hãy dành 1 phút đánh giá giáo viên nhé!";
            $icon = 'fa-solid fa-star';
            $color = 'text-yellow-500';
        } elseif ($notifiable instanceof Teacher) {
            $url = route('teacher.index');
            $title = 'Hoàn thành ca dạy';
            $message = "Hoàn thành ca dạy lúc {$time} ngày {$date} với học viên {$this->booking->student->name}. Buổi dạy đã được ghi nhận!. Vui lòng hoàn thành đánh giá cho học viên";
            $icon = 'fa-solid fa-circle-check';
            $color = 'text-green-500';
        } else {
            // Fallback
            $url = route('home');
            $title = 'Hoàn thành ca học';
            $message = "Ca học lúc {$time} ngày {$date} đã hoàn thành.";
            $icon = 'fa-solid fa-check';
            $color = 'text-blue-500';
        }

        return [
            'type'       => 'booking_completed',
            'title'      => $title,
            'message'    => $message,
            'booking_id' => $this->booking->id,
            'url'        => $url . '?highlight=' . $this->booking->id,
            'icon'       => $icon,
            'color'      => $color
        ];
    }
}
