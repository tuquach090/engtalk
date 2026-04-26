<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use App\Observers\BookingReviewObserver;

#[ObservedBy(BookingReviewObserver::class)]
class BookingReview extends Model
{
    protected $fillable = [
        'booking_id',
        'student_id',
        'teacher_id',
        'rating',
        'content'
    ];

    // Đánh giá thuộc về 1 ca học
    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    // Đánh giá được viết bởi 1 học viên
    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    // Đánh giá dành cho 1 giáo viên
    public function teacher()
    {
        return $this->belongsTo(Teacher::class, 'teacher_id');
    }
}
