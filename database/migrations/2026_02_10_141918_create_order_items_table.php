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
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('course_id')->nullable()->constrained()->nullOnDelete()->comment('Sẽ null nếu khóa học gốc bị xóa');

            // Snapshot thông tin khóa học (đề phòng khóa học bị sửa tên/xóa) -> Chuẩn bị dữ liệu để Snapshort cho Enrollment
            $table->string('course_name');
            $table->string('discount_type')->nullable()->comment('Loại giảm giá được lấy từ bảng courses');
            $table->decimal('discount_value', 15, 0)->nullable()->comment('Giá trị giảm giá là amount,percent');
            $table->decimal('price', 15, 0); // Giá gốc
            $table->decimal('sale_price', 15, 0); // Giá bán thực tế

            $table->integer('duration_days')->nullable();
            $table->integer('total_sessions')->nullable();
            $table->integer('each_time')->nullable();

            // Json toàn bộ khóa học vào cột này để hỗ trợ việc đối soát dữ liệu
            $table->json('course_data')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
