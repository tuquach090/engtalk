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
        Schema::table('admin_profiles', function (Blueprint $table) {
            $table->string('avatar')->nullable();
            
            // Drop existing about if it exists to replace with bio (based on tinker output)
            if (Schema::hasColumn('admin_profiles', 'about')) {
                $table->dropColumn('about');
            }
            $table->text('bio')->nullable();
            
            $table->string('facebook_url')->nullable();
            $table->string('twitter_url')->nullable();
            $table->string('linkedin_url')->nullable();
            $table->string('youtube_url')->nullable();
            $table->string('instagram_url')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('admin_profiles', function (Blueprint $table) {
            $table->dropColumn([
                'avatar',
                'bio',
                'facebook_url',
                'twitter_url',
                'linkedin_url',
                'youtube_url',
                'instagram_url'
            ]);
            $table->text('about')->nullable();
        });
    }
};
