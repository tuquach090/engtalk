<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseStage extends Model
{
    protected $fillable = [
        'name',
        'course_id',
        'sessions',
        'description',
        'checklist',
        'order'
    ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}
