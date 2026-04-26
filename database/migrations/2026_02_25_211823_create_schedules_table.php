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
        Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            // Liên kết với bảng users (Giáo viên)
            $table->foreignId('teacher_id')->constrained('users')->cascadeOnDelete();
            // Khung thời gian
            $table->date('date');
            $table->time('start_time');
            $table->time('end_time');

            // Trạng thái ca dạy
            $table->string('status', 20)->default('available'); // available, booked, disabled
            // Thông tin người tạo/sửa
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['teacher_id', 'date', 'start_time'], 'unique_teacher_slot');
            $table->index(['teacher_id', 'date', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('schedules');
    }
};
