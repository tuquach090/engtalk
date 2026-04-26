<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdminProfile extends Model
{
    protected $fillable = [
        'user_id',
        'avatar',
        'phone',
        'address',
        'bio',
        'facebook_url',
        'twitter_url',
        'linkedin_url',
        'youtube_url',
        'instagram_url',
    ];

    public function user()
    {
        return $this->belongsTo(Admin::class);
    }
}
