<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChatMessage extends Model
{
    protected $fillable = [
        'sender_id',
        'receiver_id',
        'message',
        'readed_at',
    ];

    protected $casts = [
        'readed_at' => 'datetime',
    ];

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function receiver()
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }

    public function getDisplayDateAttribute(): string
    {
        if ($this->created_at->isToday()) {
            return 'Hôm nay';
        }

        if ($this->created_at->isYesterday()) {
            return 'Hôm qua';
        }

        return $this->created_at->format('d/m/Y');
    }
}
