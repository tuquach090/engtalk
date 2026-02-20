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
        Schema::create('course_stages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained('courses')->onDelete('cascade');

            $table->string('name'); // Tên giai đoạn
            $table->string('sessions'); // Thời lượng
            $table->text('description')->nullable(); // Mô tả ngắn giai đoạn
            $table->text('checklist')->nullable(); // Checklist đầu ra (textarea)

            $table->integer('order')->default(0); // Sắp xếp thứ tự giai đoạn
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('course_stages');
    }
};
