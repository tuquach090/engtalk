<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\StudentProfile;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        User::factory()
            ->count(20)
    
            ->state(function (array $attributes) {
                return [
                    'type' => 'student', 
                    'password' => Hash::make('password'),
                    'email_verified_at' => fake()->boolean(80) ? now() : null, 
                    'last_login_at' => fake()->dateTimeBetween('-1 month', 'now'), 
                ];
            })
          
            ->has(
                StudentProfile::factory()
                    ->state(function (array $attributes, User $user) {
                        return [
               
                            'avatar' => 'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&background=random&size=128',
                        ];
                    }),
                'studentProfile' 
            )
            ->create();

        echo "Đã tạo thành công 20 học viên giả lập!\n";
    }
}
