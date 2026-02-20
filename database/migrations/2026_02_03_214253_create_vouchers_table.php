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
        Schema::create('vouchers', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique()->comment('Mã giảm giá (VD: SALE50)');
            $table->string('name')->nullable()->comment('Tên chương trình khuyến mãi');
            $table->text('description')->nullable();

            $table->enum('discount_type', ['percent', 'fixed'])->default('fixed')->comment('Loại giảm: phần trăm hoặc số tiền cố định');
            $table->decimal('discount_value', 15, 2)->comment('Giá trị giảm (VD: 10% hoặc 50.000đ)');

            // Điều kiện áp dụng
            $table->decimal('min_order_value', 15, 2)->default(0)->comment('Giá trị đơn hàng tối thiểu để áp dụng');
            $table->decimal('max_discount_amount', 15, 2)->nullable()->comment('Số tiền giảm tối đa (chỉ dùng cho loại percent)');

            // Giới hạn lượt dùng
            $table->integer('usage_limit')->default(0)->comment('Tổng số lượt có thể dùng (0 = không giới hạn)');
            $table->integer('usage_count')->default(0)->comment('Số lượt đã dùng');
            $table->integer('user_limit')->default(1)->comment('Số lượt tối đa 1 user được dùng');

            // Thời gian & Trạng thái
            $table->timestamp('start_date')->nullable();
            $table->timestamp('end_date')->nullable();
            $table->boolean('is_active')->default(true);

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vouchers');
    }
};
