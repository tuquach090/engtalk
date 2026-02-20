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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained();

            $table->string('transaction_code')->unique(); // Mã tham chiếu (TRX-... hoặc REF-...)

            // Phân loại: 'payment' (thu) hoặc 'refund' (chi)
            $table->string('type')->index();

            // Số tiền: Có thể lưu số âm cho refund để SUM ra doanh thu luôn
            $table->decimal('amount', 15, 0);

            $table->string('payment_method'); // momo, vnpay, bank_transfer
            $table->string('status'); // success, pending

            // Mã giao dịch từ phía Gateway (Momo TransId, VNPAY Ref, hoặc Mã GD Ngân hàng)
            $table->string('payment_gateway_code')->nullable()->index();

            $table->string('description')->nullable(); // Nội dung hiển thị
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
