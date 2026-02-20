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
    ];

    protected $fillable = [
        'avatar',
        'address',
        'gender', // enum: 'male', 'female', 'other'
        'phone',
        'date_of_birth',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class, 'user_id');
    }
}
