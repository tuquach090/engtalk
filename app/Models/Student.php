<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use App\Models\StudentProfile;
use App\Models\User;
use App\Models\Cart;
use App\Models\Course;
use App\Models\Order;

class Student extends User
{
    protected $table = 'users';

    protected static function booted(): void
    {
        static::addGlobalScope('student', function (Builder $builder) {
            $builder->where('type', 'student');
        });
    }

    public function evaluations()
    {
        return $this->hasMany(Evaluation::class, 'student_id');
    }

    public function profile()
    {
        return $this->hasOne(StudentProfile::class, 'user_id');
    }

    public function managers()
    {
        return $this->belongsToMany(Admin::class, 'admin_student', 'student_id', 'admin_id')->with('roles')->withTimestamps();
    }

    public function teachers()
    {
        return $this->belongsToMany(User::class, 'bookings', 'student_id', 'teacher_id')
            ->distinct();
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class, 'user_id');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'student_id');
    }

    public function cartItems()
    {
        return $this->hasMany(Cart::class, 'user_id');
    }

    public function cartCourses()
    {
        return $this->belongsToMany(Course::class, 'carts', 'user_id', 'course_id')
            ->withTimestamps();
    }

    public function hasInCart($courseId)
    {
        return $this->cartItems()->where('course_id', $courseId)->exists();
    }

    public function orders()
    {
        return $this->hasMany(Order::class, 'user_id');
    }
}
