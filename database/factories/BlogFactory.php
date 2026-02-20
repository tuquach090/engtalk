<?php

namespace Database\Factories;

use App\Models\Blog;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class BlogFactory extends Factory
{
    protected $model = Blog::class;

    public function definition(): array
    {
        // Random tiêu đề (6-10 từ)
        $name = $this->faker->sentence(rand(6, 10));

        // Tạo nội dung HTML giả (để test layout chi tiết)
        $content = '<h2>' . $this->faker->sentence() . '</h2>';
        $content .= '<p>' . $this->faker->paragraph(5) . '</p>';
        $content .= '<img src="https://picsum.photos/600/400?random=' . rand(1, 1000) . '" alt="demo">';
        $content .= '<h3>' . $this->faker->sentence() . '</h3>';
        $content .= '<p>' . $this->faker->paragraph(4) . '</p>';

        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'desc' => $this->faker->text(150), // Mô tả ngắn
            'content' => $content, // Nội dung HTML

            // Random ảnh từ picsum (ảnh online) hoặc để path ảnh mặc định local của mày
            'thumb' => 'https://picsum.photos/600/400?random=' . rand(1, 10000),

            // Random status: 0 (Normal), 1 (Hot), 2 (Highlight) - Tùy constant của mày
            'featured_level' => $this->faker->randomElement([0, 0, 0, 1, 2]), // Tỉ lệ ra Hot ít hơn Normal

            // Random view từ 100 đến 5000
            'views' => rand(100, 5000),

            // Lấy ID của 1 user bất kỳ làm tác giả (Nếu chưa có user nào thì tạo mới 1 ông)
            'created_by' => User::admin()->inRandomOrder()->first()->id
                ?? User::factory()->state(['type' => 'admin']),

            'created_at' => $this->faker->dateTimeBetween('-1 year', 'now'),
            'updated_at' => now(),
        ];
    }
}
