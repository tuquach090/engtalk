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
        Schema::create('teacher_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade')->unique(); // Mỗi user chỉ có 1 profile
            
            $table->string('slug')->unique()->nullable();
            $table->string('avatar')->nullable();
            $table->json('job_titles')->nullable();
            $table->integer('experience_years')->default(0);
            $table->string('country', 2)->nullable(); // Mã quốc gia 2 ký tự (VN, US...)
            $table->string('video_url')->nullable();
            $table->text('bio')->nullable();
            $table->json('socials')->nullable();
            
            // SEO fields
            $table->string('meta_title')->nullable();
            $table->text('meta_desc')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('teacher_profiles');
    }
};
