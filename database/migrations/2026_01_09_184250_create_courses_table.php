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
        Schema::dropIfExists('courses');
        Schema::create('courses', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->string('slug')->unique();
            $table->text('desc')->nullable();

            // Học phí (Pricing)
            $table->decimal('price', 12, 2)->default(0); // Giá gốc
            $table->decimal('sale_price', 12, 2)->default(0); // Giá bán cuối cùng
            $table->string('discount_type')->nullable(); // 'amount' hoặc 'percent'
            $table->decimal('discount_value', 12, 2)->nullable(); // Giá trị giảm

            // Cấu hình & Trạng thái
            $table->integer('duration_months')->default(3); // (Thời hạn gói - tháng)
            $table->tinyInteger('status')->default(0);

            // Thời gian gói học (ngày)
            $table->smallInteger('duration_days');
            // Tổng số buổi học
            $table->smallInteger('total_sessions');
            // Giới hạn thời gian (phút) / buổi học (mặc định 60p)
            $table->tinyInteger('each_time')->default(60);

            // Hình ảnh
            $table->string('thumb')->nullable(); // thumb

            // Mục tiêu đạt được (Benefits)
            $table->json('benefits')->nullable(); // Input: benefits[]

            // SEO
            $table->string('meta_title')->nullable();
            $table->string('meta_description')->nullable();

            // Quan hệ
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade'); // Người tạo
            $table->foreignId('updated_by')->nullable()->constrained('users')->onDelete('set null'); // Người cập nhật
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
