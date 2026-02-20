<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use App\Models\StudentProfile;
use App\Models\User;

class Student extends User
{
    protected $table = 'users';

    protected static function booted(): void
    {
        static::addGlobalScope('student', function (Builder $builder) {
            $builder->where('type', 'student');
        });
    }

    public function profile()
    {
        return $this->hasOne(StudentProfile::class, 'user_id');
    }

    public function managers()
    {
        return $this->belongsToMany(User::class, 'admin_student', 'student_id', 'admin_id')->with('roles')->withTimestamps();
    }

   
}
