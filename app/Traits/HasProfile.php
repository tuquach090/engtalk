<?php

namespace App\Traits;

use Illuminate\Support\Str;

trait HasProfile
{
    /**
     * Dynamically retrieve the profile model based on user type.
     * Convention: type = 'teacher' -> calls relation 'teacherProfile'
     *             type = 'admin'   -> calls relation 'adminProfile'
     */
    public function getProfileAttribute()
    {
        // Convert type to method name: teacher -> teacherProfile
        $method = Str::camel($this->type) . 'Profile';

        // Check if the relationship method exists in the Model
        if (method_exists($this, $method)) {
            return $this->$method;
        }

        return null;
    }

    /**
     * Unified Avatar Retrieval
     * Priority: Profile Avatar > Default UI Avatar
     */
    public function getAvatarUrlAttribute()
    {
        // If profile exists and has an avatar
        if ($this->profile && !empty($this->profile->avatar)) {
            return $this->profile->avatar;
        }

        // Default fallback
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&background=random';
    }

    /**
     * Check if user profile information is complete
     */
    public function getIsProfileCompletedAttribute(): bool
    {
        return $this->profile ? true : false;
    }
}
