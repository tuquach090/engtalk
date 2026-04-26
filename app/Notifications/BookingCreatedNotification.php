<?php

namespace App\Notifications;

use App\Models\Admin;
use App\Models\Booking;
use App\Models\Teacher;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BookingCreatedNotification extends Notification implements ShouldQueue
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
        // Teacher receives Mail + Database, Admin only Database
        $channels = ['database'];

        if ($notifiable instanceof Teacher) {
            $channels[] = 'mail';
        }

        return $channels;
    }

    /**
     * Mail body (Only for Teacher by via logic).
     */
    public function toMail(object $notifiable): MailMessage
    {
        $time = Carbon::parse($this->booking->schedule->start_time)->format('H:i');
        $date = Carbon::parse($this->booking->schedule->date)->format('d-m-Y');

        return (new MailMessage)
            ->subject('🟢 Lịch Dạy Mới - Học viên: ' . $this->booking->student->name)
            ->view('emails.notifications.teacher.new-booking', [
                'booking' => $this->booking,
                'teacher' => $notifiable,
                'time'    => $time,
                'date'    => $date
            ]);
    }

    /**
     * Database body (For both Admin & Teacher).
     */
    public function toDatabase(object $notifiable): array
    {
        $time = Carbon::parse($this->booking->schedule->start_time)->format('H:i');
        $date = Carbon::parse($this->booking->schedule->date)->format('d-m-Y');

        // URL logic: Admin goes to admin panel, Teacher goes to teacher index
        $url = route('teacher.index');
        $title = 'Lịch dạy mới';
        $message = "Bạn có lịch dạy mới với học viên {$this->booking->student->name} vào lúc {$time} ngày {$date}.";

        $isAdmin = $notifiable instanceof Admin;

        if ($isAdmin) {
            $url = route('admin.bookings');
            $title = 'Đơn đặt lịch mới';
            $message = "Học viên {$this->booking->student->name} vừa đặt lịch học mới (Booking #{$this->booking->id}).";
        }

        return [
            'type'       => 'booking_created',
            'title'      => $title,
            'message'    => $message,
            'booking_id' => $this->booking->id,
            'url'        => $url . '?highlight=' . $this->booking->id,
            'icon'       => $isAdmin ? 'fa-solid fa-calendar-check' : 'fa-solid fa-chalkboard-user',
            'color'      => $isAdmin ? 'text-blue-500' : 'text-green-600'
        ];
    }
}
