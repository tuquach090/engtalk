<?php

namespace App\Observers;

use App\Models\Evaluation;
use App\Models\Admin;
use App\Notifications\TeacherEvaluatedNotification;
use Illuminate\Support\Facades\Notification;

class EvaluationObserver
{
    public function saved(Evaluation $evaluation)
    {
        // 1. Thông báo cho học viên
        if ($evaluation->student) {
            $evaluation->student->notify(new TeacherEvaluatedNotification($evaluation));
        }

        // 2. Thông báo cho Admins phụ trách học viên
        $admins = $this->getAdminsToNotify($evaluation);
        Notification::send($admins, new TeacherEvaluatedNotification($evaluation));
    }

    private function getAdminsToNotify(Evaluation $evaluation)
    {
        $student = $evaluation->student;
        if ($student && $student->managers()->count() > 0) {
            return $student->managers;
        }
        return Admin::all();
    }
}
