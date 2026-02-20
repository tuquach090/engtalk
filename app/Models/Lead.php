<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    protected $fillable = ['name', 'phone', 'slug', 'meta_data'];

    protected $casts = [
        'meta_data' => 'array',
    ];
}
