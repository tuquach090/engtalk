<?php

namespace App\Notifications;

use App\Models\Admin;
use App\Models\BookingReview;
use App\Models\Teacher;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Illuminate\Queue\SerializesModels;

class StudentReviewedNotification extends Notification implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $review;

    public function __construct(BookingReview $review)
    {
        $this->review = $review;
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        $isAdmin = $notifiable instanceof Admin;
        $studentName = $this->review->student->name;
        $booking = $this->review->booking;

        if ($isAdmin) {
            $url = route('admin.bookings') . '?highlight=' . $booking->id;
            $title = 'Đánh giá buổi học mới';
            $message = "Học viên {$studentName} vừa đánh giá {$this->review->rating} sao cho GV {$this->review->teacher->name}.";
            $icon = 'fa-solid fa-star';
            $color = 'text-amber-500';
        } else {
            // Đối với Teacher
            $url = route('teacher.index') . '#reviews';
            $title = 'Học viên vừa gửi đánh giá';
            $message = "Học viên {$studentName} vừa gửi đánh giá {$this->review->rating} sao cho buổi học của bạn. Cảm ơn sự tận tâm của bạn!";
            $icon = 'fa-solid fa-comment-dots';
            $color = 'text-blue-600';
        }

        return [
            'type'       => 'review_submitted',
            'title'      => $title,
            'message'    => $message,
            'review_id'  => $this->review->id,
            'booking_id' => $booking->id,
            'url'        => $url,
            'icon'       => $icon,
            'color'      => $color
        ];
    }
}
