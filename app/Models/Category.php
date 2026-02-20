<?php

namespace App\Models;

use App\Models\Blog;
use App\Models\Course;
use App\Models\Teacher;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Validation\Rule;
use Exception;

class Category extends Model
{
    use SoftDeletes;
    const CAT_TYPE = ['blog', 'course', 'teacher'];
    protected $fillable = ['name', 'slug', 'type'];

    public static function validation($request, $id = null)
    {
        return $request->validate(
            [
                'name' => [
                    'required',
                    'string',
                    'max:255',
                ],
                'slug' => [
                    'required',
                    'string',
                    'max:255',
                    Rule::unique('categories', 'slug')
                        ->ignore($id)
                ],
                'type' => [
                    'required',
                    Rule::in(self::CAT_TYPE),
                ]
            ],
            [
                // Custom Messages
                "required" => "Vui lòng không để trống thông tin :attribute.",
                "max" => ":attribute không được vượt quá :max ký tự.",
                "unique" => ":attribute đã tồn tại trên hệ thống.",
                "in" => ":attribute không hợp lệ (chỉ chấp nhận Blog, Course hoặc Teacher).",

                // Message riêng cho type
                'type.required' => "Vui lòng chọn loại danh mục.",
            ],
            [
                // Custom Attributes
                'name' => "Tên danh mục",
                'slug' => "Đường dẫn (Slug)",
                'type' => "Loại danh mục",
            ]
        );
    }


    public function blogs()
    {
        return $this->morphedByMany(Blog::class, 'categorizable');
    }

    public function courses()
    {
        return $this->morphedByMany(Course::class, 'categorizable');
    }

    public function teachers()
    {
        return $this->morphedByMany(Teacher::class, 'categorizable');
    }


    // Lấy danh mục dành cho Blog
    public function scopeBlog($query)
    {
        return $query->where('type', 'blog');
    }

    // Lấy danh mục dành cho Course
    public function scopeCourse($query)
    {
        return $query->where('type', 'course');
    }

    // Lấy danh mục dành cho Teacher
    public function scopeTeacher($query)
    {
        return $query->where('type', 'teacher');
    }

    public function getTotalItemsAttribute()
    {
        return match ($this->type) {
            'blog'    => $this->blogs_count ?? 0,
            'course'  => $this->courses_count ?? 0,
            'teacher' => $this->teachers_count ?? 0, // Nếu có giáo viên
            default   => 0,
        };
    }
}
