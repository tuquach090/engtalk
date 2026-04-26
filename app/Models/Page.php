<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Validation\Rule;
use App\Traits\HasViews;

class Page extends Model
{
    use HasFactory, SoftDeletes, HasViews;

    protected $table = 'pages';

    // 1. Khai báo Fillable
    protected $fillable = [
        'name',
        'slug',
        'desc',
        'content',
        'status',
        'type',
        'template',
        'meta_title',
        'meta_desc',
        'created_by',
        'updated_by',
    ];

    const STATUS_DRAFT = 0;
    const STATUS_PUBLISH = 1;

    const TYPE_SYSTEM = 'System';
    const TYPE_MARKETING = 'Marketing';
    const TYPE_LEGAL = 'Legal';

    const TEMPLATE_DEFAULT = 'app';
    const TEMPLATE_LANDING = 'landing';
    const TEMPLATE_BLANK = 'blank';

    public static function validation($request, $id = null)
    {
        $validStatus = implode(',', self::status());
        $validType = implode(',', self::types());
        $validTemplate = implode(',', self::templates());
        return $request->validate(
            [
                // 1. Thông tin chung
                'name' => [ // Tên trang
                    'required',
                    'string',
                    'max:255',
                ],
                'slug' => [ // Đường dẫn
                    'required',
                    'string',
                    'max:255',
                    Rule::unique('pages', 'slug')->ignore($id)
                ],
                'desc' => [ // Mô tả ngắn
                    'nullable',
                    'string',
                    'max:500',
                ],
                'content' => [ // Nội dung HTML/Shortcode
                    'required',
                    'string',
                ],

                // 2. Phân loại & Cấu hình
                'status' => [
                    'required',
                    'integer',
                    'in:' . $validStatus,
                ],
                'type' => [
                    'required',
                    'string',
                    'in:' . $validType,
                ],
                'template' => [
                    'required',
                    'string',
                    'in:' . $validTemplate,
                ],

                // 3. SEO Meta
                'meta_title' => [
                    'nullable',
                    'string',
                    'max:255'
                ],
                'meta_desc' => [
                    'nullable',
                    'string',
                    'max:255'
                ],
            ],
            [
                // Custom Messages
                "required" => "Vui lòng nhập thông tin cho :attribute.",
                "max" => ":attribute không được vượt quá :max ký tự.",
                "unique" => ":attribute này đã tồn tại, vui lòng chọn cái khác.",
                "in" => ":attribute được chọn không hợp lệ.",
                "string" => ":attribute phải là một chuỗi ký tự.",
                "integer" => ":attribute phải là số nguyên.",
            ],
            [
                // Custom Attributes (Tên hiển thị tiếng Việt)
                'name' => "Tên trang",
                'slug' => "Đường dẫn (Slug)",
                'desc' => "Mô tả ngắn",
                'content' => "Nội dung trang",
                'status' => "Trạng thái",
                'type' => "Loại trang",
                'template' => "Giao diện (Template)",
                'meta_title' => "Tiêu đề SEO",
                'meta_desc' => "Mô tả SEO",
            ]
        );
    }

    public static function status($key = null)
    {
        $status = [
            'DRAFT' => self::STATUS_DRAFT,
            'PUBLISH' => self::STATUS_PUBLISH
        ];

        return $key ? $status[$key] : $status;
    }
    public static function types($key = null)
    {
        $type = [
            'TYPE_SYSTEM' => self::TYPE_SYSTEM,
            'TYPE_MARKETING' => self::TYPE_MARKETING,
            'TYPE_LEGAL' => self::TYPE_LEGAL,
        ];

        return $key ? $type[$key] : $type;
    }
    public static function templates($key = null)
    {
        $type = [
            'TEMPLATE_DEFAULT' => self::TEMPLATE_DEFAULT,
            'TEMPLATE_LANDING' => self::TEMPLATE_LANDING,
            'TEMPLATE_BLANK' => self::TEMPLATE_BLANK
        ];

        return $key ? $type[$key] : $type;
    }


    public function author()
    {
        return $this->belongsTo(Admin::class, 'created_by');
    }

    public function editor()
    {
        return $this->belongsTo(Admin::class, 'updated_by');
    }

    public function scopePublish($query)
    {
        return $query->where('status', self::STATUS_PUBLISH);
    }

    public function scopeDraft($query)
    {
        return $query->where('status', self::STATUS_DRAFT);
    }
}
