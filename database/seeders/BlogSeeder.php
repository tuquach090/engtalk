<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Blog;
use App\Models\Category;

class BlogSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Lấy tất cả category hiện có
        $categories = Category::all();

        // Nếu chưa có category nào thì tạo tạm vài cái để test
        if ($categories->count() == 0) {
            $categories = Category::factory(5)->create(); 
            // Hoặc tạo tay nếu ko có factory cho category
        }

        // 2. Tạo 50 bài viết
        Blog::factory(50)->create()->each(function ($blog) use ($categories) {
            
            // 3. Với mỗi bài viết vừa tạo xong, random gắn cho nó 1 đến 3 category
            $blog->categories()->attach(
                $categories->random(rand(1, 3))->pluck('id')->toArray()
            );
        });
    }
}