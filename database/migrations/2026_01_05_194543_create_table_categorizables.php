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
        Schema::create('categorizables', function (Blueprint $table) {
            $table->id();

            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->unsignedBigInteger('categorizable_id');
            $table->string('categorizable_type');
        
            // Tạo index để query cho nhanh
            $table->index(['categorizable_id', 'categorizable_type']);

            // CHỐNG TRÙNG LẶP: 1 bài post chỉ thuộc về category A một lần duy nhất
            $table->unique(['category_id', 'categorizable_id', 'categorizable_type'], 'cat_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categorizables');
    }
};
