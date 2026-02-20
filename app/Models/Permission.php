<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;


class Permission extends Model
{
    use HasFactory;

    protected $fillable = ["name", "desc", "slug", 'group_name'];

    public static function validation($request, $id = null)
    {
        $request->validate(
            [
                'name' => [
                    'required',
                    Rule::unique((new self)->getTable())->ignore($id),
                ],
                'slug' => [
                    'required',
                    Rule::unique((new self)->getTable())->ignore($id),
                ],
                'group_name' => 'required',
            ],
            [
                "required" => "không để trống thông tin :attribute",
                'unique' => ":attribute đã tồn tại trên hệ thống"
            ],
            [
                'name' => "Tiêu đề",
                'desc' => "Mô tả",
                'slug' => "Slug",
                'group_name' => "Tên nhóm quyền",
            ]
        );
    }

    public function roles()
    {
        return $this->belongsToMany(Role::class, 'role_permission', 'permission_id', 'role_id');
    }
}
