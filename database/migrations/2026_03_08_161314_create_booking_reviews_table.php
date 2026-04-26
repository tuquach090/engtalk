<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('booking_reviews', function (Blueprint $table) {
            $table->id();

            // Khóa ngoại liên kết
            $table->foreignId('booking_id')->constrained('bookings')->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('teacher_id')->constrained('users')->cascadeOnDelete();

            // Dữ liệu đánh giá
            $table->tinyInteger('rating')->comment('Số sao từ 1 đến 5');
            $table->text('content')->nullable()->comment('Nhận xét chi tiết của học viên');

            $table->timestamps();

            // Đảm bảo mỗi ca học (booking) chỉ được đánh giá 1 lần duy nhất
            $table->unique('booking_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('booking_reviews');
    }
};
