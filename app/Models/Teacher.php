<?php

namespace App\Models;

use App\Helpers\CountryHelper;
use App\Models\User;
use App\Models\Category;
use Illuminate\Database\Eloquent\Builder;

class Teacher extends User
{
    protected $table = 'users';

    protected static function booted(): void
    {
        static::addGlobalScope('teacher', function (Builder $builder) {
            $builder->where('type', 'teacher');
        });
    }

    // Quan hệ cụ thể (hỗ trợ Eager Loading: Teacher::with('profile'))
    public function profile()
    {
        return $this->hasOne(TeacherProfile::class, 'user_id');
    }

    public function evaluations()
    {
        return $this->hasMany(Evaluation::class, 'teacher_id');
    }

    public function students()
    {
        return $this->belongsToMany(User::class, 'bookings', 'teacher_id', 'student_id')
            ->distinct();
    }

    public function categories()
    {
        return $this->morphToMany(Category::class, 'categorizable');
    }

    public function schedules()
    {
        return $this->hasMany(Schedule::class, 'teacher_id');
    }


    public function reviews()
    {
        return $this->hasMany(BookingReview::class, 'teacher_id');
    }

    public function getCountry($fillable = 'name')
    {
        // Check if profile exists and has country field
        if (!$this->profile || empty($this->profile->country)) {
            return "";
        }

        $country = CountryHelper::findByCode($this->profile->country);

        if ($country) {
            return $country->$fillable;
        }

        return "";
    }

    public function getVideoIdAttribute()
    {
        // Check if profile exists and has video_url
        if (!$this->profile || empty($this->profile->video_url)) {
            return null;
        }

        $url = $this->profile->video_url;

        if (str_contains($url, 'youtube.com') || str_contains($url, 'youtu.be')) {
            $pattern = '%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i';
            if (preg_match($pattern, $url, $match)) {
                return $match[1];
            }
        }

        return null;
    }
}
