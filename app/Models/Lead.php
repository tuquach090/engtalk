<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Lead extends Model
{
    use SoftDeletes;
    protected $fillable = ['name', 'phone', 'slug', 'meta_data'];

    protected $casts = [
        'meta_data' => 'array',
    ];
}
