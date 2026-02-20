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
        Schema::table('pages', function (Blueprint $table) {
            // Thông tin cơ bản
            $table->string('name', 255)->after('id'); // Tên trang (Admin dùng)
            $table->string('slug', 255)->unique()->after('name'); // URL
            $table->string('desc', 500)->nullable()->after('slug'); // Mô tả ngắn (Admin xem)
            // Cấu hình & Phân loại
            $table->tinyInteger('status')->default(0)->comment('0: Draft, 1: Published')->after('content');
            $table->string('type', 50)->default('marketing')->comment('system, marketing, legal')->after('status');
            $table->string('template', 50)->default('default')->comment('default, landing_v1, blank')->after('type');

            // SEO (Google)
            $table->string('seo_title', 255)->nullable()->after('template');
            $table->string('seo_desc', 255)->nullable()->after('seo_title');

            // Audit Log (Ai tạo/Ai sửa) - Dùng set null như đã bàn
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null')->after('seo_desc');
            $table->foreignId('updated_by')->nullable()->constrained('users')->onDelete('set null')->after('created_by');

            // Chỉ mục để tìm kiếm nhanh hơn
            $table->index(['type', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            // 1. Xóa khóa ngoại trước (Bắt buộc)
            $table->dropForeign(['created_by']);
            $table->dropForeign(['updated_by']);

            // 2. Xóa các cột đã thêm
            $table->dropColumn([
                'name',
                'slug',
                'desc',
                'content',
                'status',
                'type',
                'template',
                'seo_title',
                'seo_desc',
                'created_by',
                'updated_by'
            ]);
        });
    }
};
