<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderHistory extends Model
{
    protected $fillable = [
        'order_id',
        'previous_status',
        'current_status',
        'actor_type',
        'actor_id',
        'title',
        'description'
    ];


    public function user()
    {
        return $this->belongsTo(User::class, 'actor_id', 'id');
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function getActorLabelAttribute()
    {
        if ($this->actor_type === 'system' || !$this->user) {
            return 'Hệ thống';
        }
        return $this->user->name;
    }

    public function getActorRoleLabelAttribute()
    {
        return match ($this->actor_type) {
            'system' => 'Hệ thống',
            'admin' => 'Nhân viên',
            'teacher' => 'Giáo viên',
            'student' => 'Học viên',
            default => 'Không xác định',
        };
    }
}
