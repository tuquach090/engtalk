<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeacherProfile extends Model
{
    protected $fillable = [
        'user_id',
        'desc',
        'slug',
        'avatar',
        'job_titles',
        'experience_years',
        'country',
        'video_url',
        'bio',
        'socials',
        'meta_title',
        'meta_desc',
        'is_hot'
    ];

    protected $casts = [
        'job_titles' => 'array',
        'socials' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(Teacher::class);
    }
}
