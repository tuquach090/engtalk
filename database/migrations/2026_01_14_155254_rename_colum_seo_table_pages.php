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
            $table->renameColumn('seo_title', 'meta_title');
            $table->renameColumn('seo_desc', 'meta_desc');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            // Trả lại tên cũ nếu rollback
            $table->renameColumn('meta_title', 'seo_title');
            $table->renameColumn('meta_desc', 'seo_desc');
        });
    }
};
