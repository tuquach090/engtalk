<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use App\Traits\HasViews;

class Blog extends Model
{
    use HasFactory, SoftDeletes, HasViews;
    const LEVEL_NORMAL = 0;
    const LEVEL_HIGHLIGHT = 1;
    const LEVEL_HOT = 2;


    protected $fillable = ['name', 'slug', 'desc', 'content', 'status', 'thumb', 'meta_title', 'meta_desc', 'created_by', 'updated_by', 'featured_level'];

    public static function levels($key = null)
    {
        $levels = [
            'LEVEL_NORMAL' => self::LEVEL_NORMAL,
            'LEVEL_HIGHLIGHT'    => self::LEVEL_HIGHLIGHT,
            'LEVEL_HOT'    => self::LEVEL_HOT,
        ];

        return $key ? ($levels[$key] ?? null) : $levels;
    }


    public static function validation($request, $id = null)
    {
        $validLevels = implode(',', self::levels());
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
                    Rule::unique('blogs', 'slug')->ignore($id)
                ],
                'desc' => [
                    'nullable',
                    'string',
                    'max:500',
                ],
                'content' => [
                    'required',
                    'string',
                ],
                'thumb' => [
                    'nullable',
                    'string',
                    'max:255',
                ],
                'status' => [
                    'required',
                    'in:0,1', // 0: Draft, 1: Published
                ],
                // SEO Meta
                'meta_title' => ['nullable', 'string', 'max:255'],
                'meta_desc' => ['nullable', 'string', 'max:255'],

                // Validate danh mục (Nếu có gửi mảng ID danh mục lên)
                'category_ids' => ['nullable', 'array'],
                'category_ids.*' => ['exists:categories,id'],
                'featured_level' => 'required|integer|in:' . $validLevels,
            ],
            [
                // Custom Messages
                "required" => "Vui lòng nhập thông tin cho :attribute.",
                "max" => ":attribute không được vượt quá :max ký tự.",
                "unique" => ":attribute này đã tồn tại, vui lòng chọn cái khác.",
                "in" => ":attribute không hợp lệ.",
                "string" => ":attribute phải là một chuỗi ký tự.",
                "exists" => ":attribute không tồn tại trong hệ thống.",

                // Message riêng
                'category_ids.array' => 'Danh sách danh mục không đúng định dạng.',
            ],
            [
                // Custom Attributes
                'name' => "Tiêu đề bài viết",
                'slug' => "Đường dẫn (Slug)",
                'desc' => "Mô tả ngắn",
                'content' => "Nội dung bài viết",
                'thumb' => "Ảnh đại diện",
                'status' => "Trạng thái",
                'meta_title' => "Thẻ tiêu đề (SEO)",
                'meta_desc' => "Thẻ mô tả (SEO)",
                'category_ids' => "Danh mục",
            ]
        );
    }

    public function scopePublish($query)
    {
        return $query->where('blogs.status', 1);
    }
    public function scopeDraft($query)
    {
        return $query->where('blogs.status', 0);
    }

    public function scopeFeatured($query)
    {
        return $query->where('featured_level', '>', self::LEVEL_NORMAL)
            ->orderBy('featured_level', 'desc') // Cấp cao nhất lên đầu
            ->orderBy('created_at', 'desc');    // Cùng cấp thì tin mới lên đầu
    }

    // Danh mục
    public function categories()
    {
        return $this->morphToMany(Category::class, 'categorizable');
    }

    // Người tạo bài viết (Tác giả)
    public function author()
    {
        return $this->belongsTo(Admin::class, 'created_by');
    }
    // Người sửa bài viết
    public function editor()
    {
        return $this->belongsTo(Admin::class, 'updated_by');
    }

    public function getParsedContentAttribute()
    {
        // Tìm thẻ h2, h3 và thêm id slug vào
        return preg_replace_callback('/<h([2-3])(.*?)>(.*?)<\/h[2-3]>/i', function ($matches) {
            $tag = $matches[1]; // 2 hoặc 3
            $attrs = $matches[2];
            $text = $matches[3];
            $slug = Str::slug(strip_tags($text)); // Tạo id: "tieu-de-bai-viet"

            return "<h{$tag} id=\"{$slug}\"{$attrs}>{$text}</h{$tag}>";
        }, $this->content);
    }
}
