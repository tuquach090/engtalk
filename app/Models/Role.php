<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class Role extends Model
{
    use SoftDeletes, HasFactory;

    protected $fillable = ["name", "desc"];

    public static function validation($request, $id = null)
    {
        $request->validate(
            [
                'name' => [
                    'required',
                    Rule::unique('roles', 'name')
                        ->ignore($id)
                        ->withoutTrashed()
                ],
                'desc' => 'required',
                'permission_ids' => 'required | array',
                'permission_ids.*' => 'exists:permissions,id'
            ],
            [
                'permission_ids.required' => 'Vui lòng chọn ít nhất 1 trong số các quyền bên dưới cho role sắp được khởi tạo',
                "required" => "Vui lòng không để trống thông tin :attribute",
                'unique' => ":attribute đã tồn tại trên hệ thống"
            ],
            [
                'name' => "Tiêu đề",
                'desc' => "Mô tả",
            ]
        );
    }


    public function permissions()
    {
        return $this->belongsToMany(Permission::class, 'role_permission');
    }
    public function users()
    {
        return $this->belongsToMany(User::class, 'user_role', 'role_id', 'user_id');
    }
}
