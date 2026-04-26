<?php

namespace App\Notifications;

use App\Models\Student;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Illuminate\Queue\SerializesModels;

class AdminNewStudentNotification extends Notification implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $student;

    public function __construct(Student $student)
    {
        $this->student = $student;
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'type'       => 'new_student_assigned',
            'title'      => 'Học viên mới được gán',
            'message'    => "Bạn vừa được gán quản lý học viên mới: {$this->student->name}.",
            'student_id' => $this->student->id,
            'url'        => route('admin.students.detail', ['student' => $this->student->id]),
            'icon'       => 'fa-solid fa-user-plus',
            'color'      => 'text-green-500'
        ];
    }
}
