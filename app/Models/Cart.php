<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    protected $fillable = ['user_id', 'course_id'];


    public function user()
    {
        return $this->belongsTo(Student::class, 'user_id');
    }

    public function course()
    {
        return $this->belongsTo(Course::class, 'course_id');
    }


    public function getSubtotalAttribute()
    {
        return $this->course->sum('sale_price');
    }
}
