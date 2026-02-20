<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Course;
use App\Models\CourseStage;
use App\Models\Category;

class KidsCourseSeeder extends Seeder
{
    public function run()
    {
        // ID danh mục Trẻ Em
        $categoryId = 18;
        $createdBy = 2;


        $oldCourses = Course::where('created_by', 2)
            ->whereHas('categories', function ($q) use ($categoryId) {
                $q->where('categories.id', $categoryId);
            })->get();

        foreach ($oldCourses as $c) {
            $c->stages()->delete();
            $c->categories()->detach();
        }




        // Danh sách 6 khóa học cấp độ tăng dần
        $coursesData = [
            [
                'name' => 'Tiếng Anh Mầm Non: Khởi động (3-4 tuổi)',
                'desc' => 'Giúp bé làm quen với âm điệu tiếng Anh qua bài hát và trò chơi.',
                'price' => 1500000,
                'sale_price' => 1200000,
                'duration_days' => 90,
                'level_name' => 'Starter'
            ],
            [
                'name' => 'Tiếng Anh Mẫu Giáo: Tự tin nói từ đơn (4-5 tuổi)',
                'desc' => 'Mở rộng vốn từ vựng về gia đình, màu sắc và động vật.',
                'price' => 2000000,
                'sale_price' => 1800000,
                'duration_days' => 120,
                'level_name' => 'Basic'
            ],
            [
                'name' => 'Tiếng Anh Tiểu Học Level 1: Phonics & Đánh vần',
                'desc' => 'Nắm vững quy tắc phát âm và bắt đầu tập đọc các câu đơn giản.',
                'price' => 2500000,
                'sale_price' => 2200000,
                'duration_days' => 150,
                'level_name' => 'Level 1'
            ],
            [
                'name' => 'Tiếng Anh Tiểu Học Level 2: Giao tiếp phản xạ',
                'desc' => 'Tăng cường khả năng nghe nói và phản xạ trong các tình huống đời thường.',
                'price' => 3000000,
                'sale_price' => 2700000,
                'duration_days' => 180,
                'level_name' => 'Level 2'
            ],
            [
                'name' => 'Tiếng Anh Thiếu Nhi: Ngữ pháp nền tảng',
                'desc' => 'Hệ thống hóa ngữ pháp giúp trẻ viết câu đúng và đoạn văn ngắn.',
                'price' => 3500000,
                'sale_price' => null, // Không giảm giá
                'duration_days' => 200,
                'level_name' => 'Intermediate'
            ],
            [
                'name' => 'Luyện thi chứng chỉ Cambridge (Starters/Movers)',
                'desc' => 'Khóa học chuyên sâu luyện đề và kỹ năng làm bài thi quốc tế.',
                'price' => 4500000,
                'sale_price' => 3990000,
                'duration_days' => 240,
                'level_name' => 'Advanced'
            ],
        ];

        foreach ($coursesData as $data) {
            // 1. Tạo dữ liệu Course cơ bản trước
            $courseName = $data['name'];
            $slug = Str::slug($courseName);
            // Tạo link ảnh có chứa text tiêu đề (URL Encode để xử lý tiếng Việt/Khoảng trắng)
            $thumbText = urlencode($data['level_name'] . " - Course");
            $thumbUrl = "https://placehold.co/600x400/007bff/ffffff/png?text={$thumbText}";

            $course = Course::withTrashed()->updateOrCreate(
                ['slug' => $slug],
                [

                    'name' => $courseName,
                    'slug' => Str::slug($courseName),
                    'desc' => $data['desc'],
                    'price' => $data['price'],
                    'sale_price' => $data['sale_price'] ?? 0,
                    'discount_type' => $data['sale_price'] ? 'fixed' : null,
                    'discount_value' => $data['sale_price'] ? ($data['price'] - $data['sale_price']) : 0,
                    'duration_days' => $data['duration_days'],
                    'each_time' => 60, // Luôn là 60 phút
                    'status' => 1, // Giả sử status là active
                    'total_sessions' => 0, // Sẽ update lại sau khi tạo stages
                    'thumb' => $thumbUrl,
                    // JSON benefits giả lập
                    'benefits' => [
                        'Tăng khả năng phản xạ',
                        'Phát âm chuẩn bản xứ',
                        'Vừa học vừa chơi'
                    ],
                    'meta_title' => $courseName . ' - Khóa học tiếng Anh trẻ em',
                    'meta_description' => $data['desc'],
                    'created_by' => $createdBy,
                    'updated_by' => $createdBy,
                    'deleted_at' => null
                ]
            );

            // 2. Attach vào Category (Sử dụng MorphToMany)
            // Phương thức sync hoặc attach đều được, ở đây dùng sync để đảm bảo không trùng
            $course->categories()->sync([$categoryId]);

            // 3. Tạo Stages (3 đến 5 stages)
            $numberOfStages = rand(3, 5);
            $totalSessionsCounter = 0;

            for ($i = 1; $i <= $numberOfStages; $i++) {
                $sessionsInStage = rand(4, 8); // Mỗi stage có từ 4-8 buổi học
                $totalSessionsCounter += $sessionsInStage;

                CourseStage::create([
                    'name' => "Chương $i: " . $this->getStageName($i, $data['level_name']),
                    'course_id' => $course->id,
                    'sessions' => $sessionsInStage,
                    'description' => "Nội dung chi tiết cho chương $i tập trung vào kỹ năng cốt lõi.",
                    // Checklist dạng JSON
                    'checklist' => implode("\n", [
                        "Hoàn thành $sessionsInStage bài học video",
                        "Làm bài tập cuối chương",
                        "Quay video bài nói chủ đề $i"
                    ]),
                ]);
            }

            // 4. Cập nhật lại total_sessions cho Course
            $course->update(['total_sessions' => $totalSessionsCounter]);
        }
    }

    // Hàm helper để sinh tên Stage cho phong phú
    private function getStageName($index, $level)
    {
        $titles = [
            1 => 'Khởi động & Làm quen',
            2 => 'Từ vựng chủ đề Gia đình & Trường học',
            3 => 'Cấu trúc câu & Ngữ pháp căn bản',
            4 => 'Luyện nghe & Phản xạ',
            5 => 'Tổng ôn & Kiểm tra cuối khóa'
        ];

        return $titles[$index] ?? "Nội dung nâng cao $index";
    }
}
