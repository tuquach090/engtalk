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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete(); // Khách hàng

            // Snapshot thông tin khách (đề phòng user đổi tên/email sau này)
            $table->string('user_name');
            $table->string('user_email');
            $table->string('user_phone')->nullable();

            $table->string('order_code')->unique(); // Mã đơn (ORD-...)

            // Tổng tiền hàng (Sum của order_items)
            $table->decimal('subtotal', 15, 0);

            // Voucher
            $table->string('voucher_code')->nullable();
            $table->string('voucher_type')->nullable()->comment('Giảm giá theo % hoặc fixed');
            $table->string('voucher_value')->nullable()->comment('Giá trị % hoặc số tiền được giảm của voucher');
            $table->decimal('voucher_discount_amount', 15, 0)->default(0)->comment("Giá trị cuối cùng sẽ được trừ vào tổng tiền cần thanh toán");

            $table->decimal('total_amount', 15, 0)->comment('Số tiền cuối cùng cần phải thanh toán');

            $table->string('payment_method')->comment('phương thức thanh toán: momo, vnpay, bank_transfer, ...');
            $table->string('status')->default('pending'); // pending, paid, failed, cancelled, refunded

            $table->text('note')->nullable();         // Ghi chú khách
            $table->text('cancel_reason')->nullable(); // Lý do hủy/hoàn tiền

            // Các mốc thời gian quan trọng
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamp('refunded_at')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
