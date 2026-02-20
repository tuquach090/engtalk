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
        Schema::create('order_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();

            // Trạng thái cũ và mới (để biết nó chuyển từ đâu sang đâu)
            $table->string('previous_status')->nullable();
            $table->string('current_status');

            // Ai làm hành động này? (User, Admin, hay System/Bot Payment)
            $table->string('actor_type')->default('system'); // nếu là user thì sẽ lấy type của tài khoản (ADmin, teacher, student), system
            $table->foreignId('actor_id')->nullable(); // ID của user/admin nếu có

            // Mô tả chi tiết cho người dùng đọc
            $table->string('title');       // Ví dụ: "Thanh toán thất bại"
            $table->text('description')->nullable(); // Ví dụ: "Lý do: Số dư không đủ (Mã lỗi 404)"
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_histories');
    }
};
