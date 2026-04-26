<?php

namespace App\Models;

use App\Models\User;
use App\Notifications\AdminNewStudentNotification;

class Admin extends User
{
    protected $table = 'users';

    /**
     * The "booted" method of the model.
     */
    protected static function booted(): void
    {
        static::addGlobalScope('admin', function ($builder) {
            $builder->where('type', 'admin');
        });
    }

    public function adminProfile()
    {
        return $this->hasOne(AdminProfile::class, 'user_id');
    }

    public function managedStudents()
    {
        return $this->belongsToMany(Student::class, 'admin_student', 'admin_id', 'student_id');
    }

    public static function assignStudentToBestManager($student)
    {
        $targetAdmin = self::active()
            ->whereHas('roles.permissions', function ($query) {
                $query->where('slug', 'students.submit');
            })
            ->withCount('managedStudents')
            ->orderBy('managed_students_count', 'asc')
            ->inRandomOrder()
            ->first();

        if ($targetAdmin) {
            $student->managers()->attach($targetAdmin->id);

            // Gửi thông báo cho Admin mới được gán
            $targetAdmin->notify(new AdminNewStudentNotification($student));

            return $targetAdmin;
        }

        return null;
    }
}
