<?php

namespace App\Observers;

use App\Models\BookingReview;
use App\Models\Admin;
use App\Notifications\StudentReviewedNotification;
use Illuminate\Support\Facades\Notification;

class BookingReviewObserver
{
    public function created(BookingReview $review)
    {
        // 1. Thông báo cho giáo viên
        if ($review->teacher) {
            $review->teacher->notify(new StudentReviewedNotification($review));
        }

        // 2. Thông báo cho Admins phụ trách học viên
        // $admins = $this->getAdminsToNotify($review);
        // Notification::send($admins, new StudentReviewedNotification($review));
    }
}
