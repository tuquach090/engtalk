<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentProfile extends Model
{
    use HasFactory;
    protected $table = 'student_profiles';

    protected $casts = [
        'social_links' => 'array',
        'date_of_birth' => 'date',
    ];

    protected $fillable = [
        'avatar',
        'address',
        'gender', // enum: 'male', 'female', 'other'
        'phone',
        'date_of_birth',
        'admin_note'
    ];


    public function student()
    {
        return $this->belongsTo(Student::class, 'user_id');
    }

    public function getGenderTextAttribute()
    {
        return match ($this->gender) {
            'male' => 'Nam',
            'female' => 'Nữ',
            'other' => 'Khác',
            default => 'Chưa cập nhật',
        };
    }
}
