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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->nullable()->index(); // Có thể null nếu lỗi từ đầu

            $table->string('payment_method'); // momo, vnpay, bank_transfer

            // Loại sự kiện: 'create_request', 'callback_ipn', 'return_url', 'refund_request'
            $table->string('event_type');

            $table->json('payload_sent')->nullable();     // Dữ liệu gửi đi
            $table->json('payload_received')->nullable(); // Dữ liệu trả về từ API (JSON to)

            $table->string('status_code')->nullable(); // HTTP Code hoặc Error Code từ gateway
            $table->string('ip_address')->nullable();  // IP gọi tới (để chặn spam IPN giả)
            $table->text('message')->nullable()->comment("Thông báo text từ API");

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_logs');
    }
};
