<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use App\Services\UploadService;

class ProfileController extends Controller
{
    protected $uploadService;

    public function __construct(UploadService $uploadService)
    {
        $this->uploadService = $uploadService;
    }

    public function edit()
    {
        $admin = auth()->guard('admin')->user();
        return view('admin.profile.edit', compact('admin'));
    }

    public function update(Request $request)
    {
        $admin = auth()->guard('admin')->user();

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($admin->id)],
            'avatar' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:255'],
            'bio' => ['nullable', 'string'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required' => 'Vui lòng nhập họ tên.',
            'avatar.image'  => 'File tải lên phải là hình ảnh.',
            'avatar.max'    => 'Ảnh đại diện không được quá 2MB.',
        ]);

        // 1. Update User info (name, email, password)
        $admin->fill(['name' => $request->name, 'email' => $request->email]);
        if ($request->filled('password')) {
            $admin->password = Hash::make($request->password);
        }
        $admin->save();

        // 2. Update Admin Profile (avatar, phone, address, bio)
        $profileData = $request->only(['phone', 'address', 'bio']);

        // Xử lý upload Avatar giống Student/Teacher
        if ($request->hasFile('avatar')) {
            $avatarPath = $this->uploadService->uploadAvatar($request->file('avatar'), 'photos/shares/avatar/admins');
            if ($avatarPath) {
                $profileData['avatar'] = $avatarPath;
            }
        }

        $admin->adminProfile()->updateOrCreate(
            ['user_id' => $admin->id],
            $profileData
        );

        return redirect()->route('admin.profile')->with('success', 'Đã cập nhật thông tin cá nhân thành công.');
    }
}
