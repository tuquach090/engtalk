<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Notifications\CustomVerifyEmail;
use App\Traits\HasProfile;

use Illuminate\Contracts\Auth\MustVerifyEmail;

class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, SoftDeletes, HasProfile;
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */

    public static $registerTypes = ['EMAIL', 'GOOGLE', 'FACEBOOK', 'GITHUB'];
    protected $fillable = [
        'name',
        'email',
        'password',
        'email_verified_at',
        'type',
        'google_id',
        'register_type',
        'last_login_at'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'last_login_at' => 'datetime'
        ];
    }

    public function sendEmailVerificationNotification()
    {
        $this->notify(new CustomVerifyEmail);
    }

    public function scopeActive($query)
    {
        return $query->whereNotNull('email_verified_at');
    }

    public function scopeInactive($query)
    {
        return $query->whereNull('email_verified_at');
    }

    public function scopeStudent($query)
    {
        return $query->where('type', 'student');
    }
    public function scopeTeacher($query)
    {
        return $query->where('type', 'teacher');
    }
    public function scopeAdmin($query)
    {
        return $query->where('type', 'admin');
    }

    public function hasRole(string $roleName): bool
    {
        $this->loadMissing('roles');
        return $this->roles->contains('name', $roleName);
    }

    public function hasPermission(string $permission): bool
    {
        $this->loadMissing('roles.permissions');
        return $this->roles->contains(function ($role) use ($permission) {
            return $role->permissions->contains('slug', $permission);
        });
    }

    public function roles()
    {
        return $this->belongsToMany(Role::class, 'user_role', 'user_id', 'role_id');
    }


    public function adminProfile()
    {
        return $this->hasOne(AdminProfile::class, 'user_id');
    }

    public function studentProfile()
    {
        return $this->hasOne(StudentProfile::class, 'user_id');
    }

    public function teacherProfile()
    {
        return $this->hasOne(TeacherProfile::class, 'user_id');
    }

    /**
     * Check if user is active (email verified)
     */
    protected function getIsActiveAttribute(): bool
    {
        return $this->email_verified_at !== null;
    }

    protected function getIsInactiveAttribute(): bool
    {
        return $this->email_verified_at === null;
    }

    /**
     * Lấy count thông báo chưa đọc — dùng chung cho Admin, Teacher, Student.
     * Gọi $user->unread_count trong View.
     */
    public function getUnreadCountAttribute(): int
    {
        return $this->unreadNotifications->count();
    }

    /**
     * Lấy danh sách thông báo rút gọn (tối đa $limit item) — dùng cho dropdown/sidebar.
     * Gọi $user->notification_preview trong View.
     * Vì unreadNotifications được Eloquent cache sau lần đầu load,
     * cả 2 accessor này chỉ trigger 1 query duy nhất.
     */
    public function getNotificationPreviewAttribute(): \Illuminate\Support\Collection
    {
        $limit = 5;
        return $this->unreadNotifications->take($limit);
    }



    public function sentMessages()
    {
        return $this->hasMany(ChatMessage::class, 'sender_id');
    }

    public function receivedMessages()
    {
        return $this->hasMany(ChatMessage::class, 'receiver_id');
    }
}
