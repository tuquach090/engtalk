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
        Schema::create('enrollments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('course_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('order_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('order_item_id')->nullable()->constrained('order_items')->nullOnDelete();
            $table->string('status')->default('active'); // active, expired, suspended,exhausted, refunded

            $table->string('course_name');
            $table->decimal('price_paid', 15, 0)->comment('Giá thực tế user đã trả cho gói này');


            $table->integer('duration_days')->nullable();
            $table->integer('each_time')->default(60);
            $table->integer('total_sessions')->default(0);
            $table->integer('remaining_sessions')->default(0);

            $table->timestamp('activated_at')->nullable()->comment('Thời điểm bắt đầu tính hạn sử dụng');
            $table->timestamp('expired_at')->nullable()->comment('được tính ra từ duration_days và activated_at');
            $table->timestamp('last_booking_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['user_id', 'status', 'expired_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('enrollments');
    }
};
