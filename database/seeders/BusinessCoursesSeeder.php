<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Course;
use App\Models\CourseStage;

class BusinessCoursesSeeder extends Seeder
{
    public function run()
    {
        // 1. Cấu hình cơ bản
        $categoryId = 19; // ID danh mục Doanh Nghiệp
        $createdBy = 2;   // ID Admin/Giáo viên

        // 2. Cleanup dữ liệu cũ
        $oldCourses = Course::where('created_by', $createdBy)
            ->whereHas('categories', function ($q) use ($categoryId) {
                $q->where('categories.id', $categoryId);
            })->get();

        foreach ($oldCourses as $c) {
            $c->stages()->delete();
            $c->categories()->detach();
        }

        // 3. Bộ dữ liệu CHUYÊN TIẾNG ANH DOANH NGHIỆP
        // Các khoá học tập trung vào kỹ năng ngôn ngữ trong môi trường công sở
        $coursesData = [
            [
                'name' => 'Tiếng Anh Giao Tiếp Công Sở (Office Communication)',
                'desc' => 'Tự tin giao tiếp với đồng nghiệp và sếp nước ngoài: Chào hỏi, xin nghỉ phép, small talk.',
                'price' => 3500000,
                'sale_price' => 2900000,
                'duration_days' => 60,
                'level_name' => 'Elementary'
            ],
            [
                'name' => 'Viết Email & Báo Cáo Thương Mại Chuyên Nghiệp',
                'desc' => 'Chuẩn hóa văn phong viết Email (Formal/Informal), viết Memo và báo cáo tuần đúng chuẩn quốc tế.',
                'price' => 2800000,
                'sale_price' => 2500000,
                'duration_days' => 45,
                'level_name' => 'Writing'
            ],
            [
                'name' => 'Tiếng Anh Thuyết Trình & Điều Hành Cuộc Họp',
                'desc' => 'Kỹ năng trình bày ý tưởng, dẫn dắt cuộc họp (Chairing a meeting) và xử lý câu hỏi Q&A.',
                'price' => 4200000,
                'sale_price' => 3800000,
                'duration_days' => 90,
                'level_name' => 'Speaking'
            ],
            [
                'name' => 'Tiếng Anh Chuyên Ngành IT & Công Nghệ',
                'desc' => 'Dành cho Dev/Tester: Đọc hiểu tài liệu kỹ thuật, giao tiếp trong quy trình Scrum/Agile.',
                'price' => 5000000,
                'sale_price' => null, // Không giảm giá
                'duration_days' => 120,
                'level_name' => 'ESP - IT'
            ],
            [
                'name' => 'Tiếng Anh Chuyên Ngành Logistics & Xuất Nhập Khẩu',
                'desc' => 'Từ vựng và mẫu câu về vận tải biển, Incoterms, thanh toán quốc tế và thủ tục hải quan.',
                'price' => 4500000,
                'sale_price' => 3990000,
                'duration_days' => 100,
                'level_name' => 'ESP - Logs'
            ],
            [
                'name' => 'Luyện thi TOEIC 4 Kỹ Năng (Mục tiêu 800+)',
                'desc' => 'Khóa luyện đề cấp tốc dành cho nhân viên cần chứng chỉ để thăng chức hoặc chuyển việc.',
                'price' => 3900000,
                'sale_price' => 3500000,
                'duration_days' => 90,
                'level_name' => 'Certificate'
            ],
        ];

        // 4. Vòng lặp tạo dữ liệu
        foreach ($coursesData as $data) {
            $courseName = $data['name'];
            $slug = Str::slug($courseName);

            // Tạo ảnh với text là Level/Chuyên ngành
            // Màu xanh đậm (Corporate Blue) cho cảm giác chuyên nghiệp
            $thumbText = urlencode($data['level_name']);
            $thumbUrl = "https://placehold.co/600x400/1e3a8a/ffffff/png?text={$thumbText}";

            $course = Course::withTrashed()->updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $courseName,
                    'desc' => $data['desc'],
                    'price' => $data['price'],
                    'sale_price' => $data['sale_price'] ?? 0,
                    'discount_type' => $data['sale_price'] ? 'fixed' : null,
                    'discount_value' => $data['sale_price'] ? ($data['price'] - $data['sale_price']) : 0,
                    'duration_days' => $data['duration_days'],
                    'each_time' => 90, // Người lớn học lâu hơn trẻ em
                    'status' => 1,
                    'total_sessions' => 0,
                    'thumb' => $thumbUrl,
                    'benefits' => [
                        'Mẫu câu áp dụng ngay vào công việc',
                        'Sửa lỗi phát âm & ngữ điệu',
                        'Mở rộng vốn từ chuyên ngành',
                        'Tự tin làm việc với sếp Tây'
                    ],
                    'meta_title' => $courseName . ' - Tiếng Anh cho người đi làm',
                    'meta_description' => $data['desc'],
                    'created_by' => $createdBy,
                    'updated_by' => $createdBy,
                    'deleted_at' => null
                ]
            );

            $course->categories()->sync([$categoryId]);

            // 5. Tạo Stages (Curriculum) theo phong cách Tiếng Anh Doanh Nghiệp
            $numberOfStages = rand(3, 4);
            $totalSessionsCounter = 0;

            for ($i = 1; $i <= $numberOfStages; $i++) {
                $sessionsInStage = rand(3, 5);
                $totalSessionsCounter += $sessionsInStage;

                CourseStage::create([
                    'course_id' => $course->id,
                    'name' => "Unit $i: " . $this->getBusinessEnglishStageName($i, $data['level_name']),
                    'sessions' => $sessionsInStage,
                    'description' => "Unit $i tập trung vào từ vựng và tình huống thực tế.",
                    'checklist' => implode("\n", [
                        "Xem $sessionsInStage video bài giảng",
                        "Hoàn thành bài Quiz từ vựng",
                        "Nộp bài tập Role-play (đóng vai)"
                    ]),
                ]);
            }

            $course->update(['total_sessions' => $totalSessionsCounter]);
        }
    }

    // Helper sinh tên chương trình học tiếng Anh
    private function getBusinessEnglishStageName($index, $level)
    {
        // Các Unit thường thấy trong giáo trình Business English (Market Leader, Business Result...)
        $titles = [
            1 => 'Introduction & Networking (Làm quen)',
            2 => 'Meetings & Discussions (Họp hành)',
            3 => 'Negotiations & Deals (Đàm phán)',
            4 => 'Problems & Solutions (Giải quyết vấn đề)',
            5 => 'Future Plans & Trends (Kế hoạch tương lai)'
        ];

        // Nếu là chuyên ngành IT/Logs thì có thể custom thêm logic ở đây nếu muốn kỹ hơn
        return $titles[$index] ?? "Advanced Topics $index";
    }
}
