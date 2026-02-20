<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTeacherRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        // Lấy model từ route parameter. 
        // Hỗ trợ cả trường hợp route tên là 'teacher' hoặc 'user'
        $model = $this->route('teacher') ?? $this->route('user');
        
        // Lấy ID:
        // 1. Từ route param (Admin update Teacher)
        // 2. Từ input (nếu có)
        // 3. Từ Auth User (nếu đang ở trang Teacher Profile Update)
        $id = $model ? $model->id : $this->input('id');

        if (!$id && $this->routeIs('teacher.profile.update')) {
            $id = $this->user()->id;
        }

        $passwordRule = $id ? 'nullable|string|min:6|confirmed' : 'required|string|min:6|confirmed';

        if ($this->hasFile('avatar')) {
            $avatarRule = 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048';
        } else {
            $avatarRule = 'nullable|string|max:255';
        }

        // is_active chỉ bắt buộc với Admin (route admin.*)
        // Với Teacher tự update, field này có thể không được gửi lên
        $isActiveRule = $this->routeIs('admin.*') ? 'required|boolean' : 'nullable|boolean';

        return [
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')
                    ->ignore($id)
                    ->withoutTrashed()
            ],
            'password' => $passwordRule,
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('teacher_profiles', 'slug')
                    ->ignore($id, 'user_id')
            ],
            'avatar' => $avatarRule,
            'job_titles' => 'nullable|array',
            'job_titles.*' => 'string|max:255',
            'experience_years' => 'nullable|integer|min:0',
            'country' => 'nullable|string|max:2',
            'category_ids' => 'nullable|array',
            'category_ids.*' => 'integer|exists:categories,id',
            'video_url' => 'nullable|url|max:255',
            'bio' => 'nullable|string',
            'is_active' => $isActiveRule,
            'socials' => 'nullable|array',
            'meta_title' => 'nullable|string|max:255',
            'meta_desc' => 'nullable|string|max:65535',
        ];
    }

    public function messages(): array
    {
        // Force English for Teacher Portal routes
        if ($this->routeIs('teacher.*')) {
            return $this->messagesEN();
        }
        
        // Default logic based on App Locale
        $locale = app()->getLocale();
        return ($locale === 'en') ? $this->messagesEN() : $this->messagesVN();
    }

    private function messagesVN(): array
    {
        return [
            'name.required' => 'Vui lòng nhập họ và tên giáo viên.',
            'email.required' => 'Vui lòng nhập email đăng nhập.',
            'email.email' => 'Định dạng email không hợp lệ.',
            'email.unique' => 'Email này đã được sử dụng cho tài khoản khác.',
            'password.required' => 'Vui lòng nhập mật khẩu.',
            'password.min' => 'Mật khẩu phải có ít nhất 6 ký tự.',
            'password.confirmed' => 'Xác nhận mật khẩu không khớp.',
            'slug.unique' => 'URL Profile (Slug) này đã được sử dụng.',
            'video_url.url' => 'Link video giới thiệu không hợp lệ.',
            'category_ids.*.exists' => 'Chuyên môn không hợp lệ.',
            'is_active.required' => 'Trạng thái kích hoạt là bắt buộc.',
        ];
    }

    private function messagesEN(): array
    {
        return [
            'name.required' => 'Please enter the teacher\'s full name.',
            'email.required' => 'Login email is required.',
            'email.email' => 'Invalid email format.',
            'email.unique' => 'This email is already taken.',
            'password.required' => 'Password is required.',
            'password.min' => 'Password must be at least 6 characters.',
            'password.confirmed' => 'Password confirmation does not match.',
            'slug.unique' => 'This Profile URL (Slug) is already taken.',
            'video_url.url' => 'Invalid video introduction URL.',
            'category_ids.*.exists' => 'Selected category is invalid.',
            'is_active.required' => 'Active status is required.',
        ];
    }
}

