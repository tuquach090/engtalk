<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Teacher;
use App\Models\TeacherProfile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Faker\Factory as Faker;

class TeacherSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();

        // 1. Ensure we have some categories for teachers
        if (Category::teacher()->count() == 0) {
            $categories = ['IELTS General', 'IELTS Academic', 'TOEIC', 'Communication', 'Kids English', 'Business English'];
            foreach ($categories as $catName) {
                Category::create([
                    'name' => $catName,
                    'slug' => Str::slug($catName),
                    'type' => 'teacher',
                ]);
            }
        }

        $categories = Category::teacher()->get();

        // 2. Create 10 Teachers
        for ($i = 0; $i < 10; $i++) {
            $name = $faker->name;
            $email = $faker->unique()->safeEmail;
            
            // Create User (Teacher)
            // We use User model to bypass Teacher's global scope during creation if needed, 
            // but creating via Teacher model is also fine as it writes to 'users' table.
            // Let's use User::create for simplicity and explicit type setting.
            $user = User::create([
                'name' => $name,
                'email' => $email,
                'password' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', // password
                'email_verified_at' => now(),
                'type' => 'teacher',
            ]);

            // Create Profile
            $jobTitles = $faker->randomElements(['IELTS Expert', 'TESOL Certified', 'Native Speaker', 'Band 9.0', 'Kids Friendly'], rand(1, 3));
            $socials = [
                'facebook' => 'https://facebook.com/' . Str::slug($name),
                'linkedin' => 'https://linkedin.com/in/' . Str::slug($name),
            ];

            TeacherProfile::create([
                'user_id' => $user->id,
                'slug' => Str::slug($name) . '-' . Str::random(4),
                'avatar' => 'https://ui-avatars.com/api/?name=' . urlencode($name) . '&background=random&size=200',
                'job_titles' => $jobTitles,
                'experience_years' => rand(1, 15),
                'country' => $faker->randomElement(['VN', 'US', 'UK', 'AU', 'CA', 'PH']),
                'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ', // Dummy video
                'bio' => $faker->paragraph(3),
                'socials' => $socials,
                'meta_title' => $name . ' - Teacher at EngTalk',
                'meta_desc' => 'Learn English with ' . $name,
            ]);

            // Attach random categories (1 to 3 categories)
            if ($categories->count() > 0) {
                // We need to use the Teacher model to access the 'categories' relationship method 
                // because User model might not have it defined or defined differently.
                $teacher = Teacher::find($user->id);
                $teacher->categories()->attach(
                    $categories->random(rand(1, min(3, $categories->count())))->pluck('id')->toArray()
                );
            }
        }
    }
}
