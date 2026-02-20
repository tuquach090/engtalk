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
        Schema::create('blogs', function (Blueprint $table) {
            $table->id();
            $table->string('name', 255); // Tiêu đề bài viết
            $table->string('slug', 255)->unique(); // Slug nên unique
            $table->string('desc', 500)->nullable();
            $table->longText('content');

            // (0: Draft, 1: Published)
            $table->tinyInteger('status')->default(0);

            $table->string('thumb', 255)->nullable();
            $table->string('meta_title', 255)->nullable();
            $table->string('meta_desc', 255)->nullable();

            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('blogs');
    }
};
