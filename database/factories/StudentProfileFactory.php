<?php


namespace Database\Factories;

use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class StudentProfileFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     */
    protected $model = StudentProfile::class;

    public function definition(): array
    {
        $gender = $this->faker->randomElement(['male', 'female']);

        return [
            'user_id' => User::factory(),

            'avatar' => 'https://ui-avatars.com/api/?name=' . urlencode($this->faker->name) . '&background=random',

            'address' => $this->faker->address(),
            'gender' => $gender,
            'phone' => $this->faker->phoneNumber(),
            'date_of_birth' => $this->faker->dateTimeBetween('-30 years', '-18 years')->format('Y-m-d'),
        ];
    }
}
