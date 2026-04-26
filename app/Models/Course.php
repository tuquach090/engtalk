<?php

namespace App\Models;

use Illuminate\Validation\Rule;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Course extends Model
{
    use SoftDeletes;

    const LEVEL_NORMAL = 0;
    const LEVEL_NEW = 1;
    const LEVEL_HOT = 2;


    protected $fillable = [
        'name',
        'slug',
        'desc',             // Mô tả ngắn
        'price',
        'sale_price',
        'discount_type',
        'discount_value',
        'duration_days',    // Thời hạn gói (ngày)
        'each_time',        // Thời lượng 1 buổi (phút)
        'status',
        'total_sessions',
        'thumb',
        'benefits',         // Cột JSON
        'meta_title',
        'meta_desc',
        'created_by',
        'updated_by',
        'featured_level'
    ];

    protected $casts = [
        'benefits' => 'array', // Tự động chuyển JSON trong DB thành Mảng PHP
        'status' => 'integer',
    ];

    public static function levels($key = null)
    {
        $levels = [
            'LEVEL_NORMAL' => self::LEVEL_NORMAL,
            'LEVEL_NEW'    => self::LEVEL_NEW,
            'LEVEL_HOT'    => self::LEVEL_HOT,
        ];

        return $key ? ($levels[$key] ?? null) : $levels;
    }

    public static function validation($request, $id = null)
    {
        $validLevels =  implode(',', self::levels());

        return $request->validate(
            [
                // 1. Thông tin chung
                'name' => [
                    'required',
                    'string',
                    'max:255',
                ],
                'slug' => [
                    'required',
                    'string',
                    'max:255',
                    Rule::unique('courses', 'slug')->ignore($id)
                ],
                'desc' => [
                    'nullable',
                    'string',
                    'max:1000',
                ],

                'total_sessions' => [
                    'required',
                    'integer',
                    'min:1'
                ],

                'thumb' => [
                    'required',
                    'string',
                    'max:255',
                ],

                // 2. Cấu hình & Trạng thái
                'category_id' => [
                    'required',
                    'integer',
                    'exists:categories,id'
                ],
                'status' => [
                    'required',
                    'in:0,1',
                ],
                'duration_days' => [
                    'required',
                    'integer',
                    'min:1'
                ],
                'each_time' => [
                    'required',
                    'integer',
                    'min:0'
                ],

                // 3. Học phí (Pricing Logic)
                'price' => [
                    'required',
                    'numeric',
                    'min:0'
                ],
                'sale_price' => [
                    'nullable',
                    'numeric',
                    'min:0',
                    'lte:price' // Giá bán phải nhỏ hơn hoặc bằng giá gốc
                ],
                'featured_level' => 'required|integer|in:' . $validLevels,
                'discount_type' => ['nullable', 'in:amount,percent'],
                'discount_value' => ['nullable', 'numeric', 'min:0'],

                // 4. Mảng Benefits (Lợi ích)
                'benefits' => ['required', 'array'],
                'benefits.*' => ['required', 'string', 'distinct'],

                // 5. Mảng Stages (Lộ trình)
                'stages' => ['nullable', 'array'],
                'stages.*.name' => ['required_with:stages', 'nullable', 'string', 'max:255'],
                'stages.*.sessions' => ['required_with:stages', 'nullable', 'string', 'max:255'],
                'stages.*.description' => ['nullable', 'string'],
                'stages.*.checklist' => ['nullable', 'string'],

                // 6. SEO Meta
                'meta_title' => ['nullable', 'string', 'max:60'],
                'meta_desc' => ['nullable', 'string', 'max:160'],
            ],
            [
                // Custom Messages
                "required" => "Vui lòng nhập thông tin cho :attribute.",
                "max" => ":attribute không được vượt quá :max ký tự.",
                "min" => ":attribute không được nhỏ hơn :min.",
                "unique" => ":attribute này đã tồn tại, vui lòng chọn cái khác.",
                "in" => ":attribute không hợp lệ.",
                "string" => ":attribute phải là một chuỗi ký tự.",
                "integer" => ":attribute phải là số nguyên.",
                "numeric" => ":attribute phải là số.",
                "exists" => ":attribute không tồn tại trong hệ thống.",
                "lte" => ":attribute không được lớn hơn Giá gốc.",
                "stages.*.name.required_with" => "Vui lòng nhập tên cho tất cả các giai đoạn.",
                "stages.*.sessions.required_with" => "Vui lòng nhập thời lượng cho tất cả các giai đoạn.",
            ],
            [
                // Custom Attributes
                'name' => "Tên khóa học",
                'slug' => "Đường dẫn (Slug)",
                'desc' => "Mô tả ngắn",
                'thumb' => "Ảnh bìa",
                'category_id' => "Danh mục khóa học",
                'total_sessions' => "Tổng số buổi học",
                'status' => "Trạng thái",
                'duration_days' => "Thời hạn gói",
                'each_time' => "Thời lượng buổi học",
                'price' => "Giá gốc",
                'sale_price' => "Giá bán",
                'discount_value' => "Giá trị giảm",
                'benefits' => "Mục tiêu đạt được",
                'benefits.*' => "Mục tiêu này",
                'stages' => "Lộ trình đào tạo",
                'meta_title' => "Thẻ tiêu đề (SEO)",
                'meta_desc' => "Thẻ mô tả (SEO)",
            ]
        );
    }


    public function stages()
    {
        return $this->hasMany(CourseStage::class)->orderBy('order', 'asc');
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    public function categories()
    {
        return $this->morphToMany(Category::class, 'categorizable');
    }

    public function scopePublish($query)
    {
        return $query->where('courses.status', 1);
    }
    public function scopeDraft($query)
    {
        return $query->where('courses.status', 0);
    }

    public function scopeFeatured($query)
    {
        return $query->where('featured_level', '>', self::LEVEL_NORMAL)
            ->orderBy('featured_level', 'desc') // Cấp cao nhất lên đầu
            ->orderBy('created_at', 'desc');    // Cùng cấp thì tin mới lên đầu
    }

    public function author()
    {
        return $this->belongsTo(Admin::class, 'created_by');
    }

    public function editor()
    {
        return $this->belongsTo(Admin::class, 'updated_by');
    }



    protected function discountBadge(): Attribute
    {
        return Attribute::make(
            get: function () {
                // Nếu là miễn phí
                if ($this->sale_price == 0 && $this->price > 0) {
                    return 'Miễn phí 100%';
                }

                // Nếu không có giảm giá
                if ($this->sale_price >= $this->price) {
                    return null;
                }

                // Xử lý theo loại giảm giá
                if ($this->discount_type === 'percent') {
                    $percent = round((($this->price - $this->sale_price) / $this->price) * 100);
                    return "-{$percent}%";
                }

                if ($this->discount_type === 'amount') {
                    $diff = $this->price - $this->sale_price;
                    // Format ra k (500k) hoặc giữ nguyên
                    $formattedDiff = $diff >= 1000
                        ? number_format($diff / 1000, 0, ',', '.') . 'k'
                        : number_format($diff, 0, ',', '.') . 'đ';
                    return "-{$formattedDiff}";
                }

                return 'Ưu đãi'; // Fallback
            }
        );
    }

    protected function durationMonth(): Attribute
    {
        return Attribute::make(
            get: function () {
                if (!$this->duration_days) return 0;

                $months = $this->duration_days / 30;
                // Nếu tròn (3.0) lấy int, nếu lẻ (1.5) lấy float 1 số lẻ
                return (float)$months == (int)$months ? (int)$months : round($months, 1);
            }
        );
    }

    protected function isDiscounted(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->sale_price < $this->price && $this->sale_price > 0
        );
    }


    protected function isFree(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->sale_price == 0
        );
    }
}
