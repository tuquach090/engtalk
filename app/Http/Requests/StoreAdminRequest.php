<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAdminRequest extends FormRequest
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
        // Hỗ trợ cả trường hợp route tên là 'admin' hoặc 'user'
        $model = $this->route('admin') ?? $this->route('user');
        
        // Lấy ID nếu model tồn tại
        $id = $model ? $model->id : $this->input('id');

        $passwordRule = $id ? 'nullable|string|min:6' : 'required|string|min:6';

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
            'status' => 'nullable|boolean',
            'role_ids' => 'required|array|min:1',
            'role_ids.*' => 'integer|exists:roles,id',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Vui lòng nhập họ tên.',
            'email.required' => 'Vui lòng nhập email.',
            'email.email' => 'Định dạng email không hợp lệ.',
            'email.unique' => 'Email này đã được sử dụng.',
            'password.required' => 'Vui lòng nhập mật khẩu.',
            'password.min' => 'Mật khẩu phải có ít nhất 6 ký tự.',
            'role_ids.required' => 'Vui lòng chọn ít nhất một vai trò.',
            'role_ids.array' => 'Dữ liệu vai trò không hợp lệ.',
            'role_ids.min' => 'Bạn phải chọn ít nhất một vai trò.',
            'role_ids.*.exists' => 'Một trong các vai trò đã chọn không tồn tại trong hệ thống.',
        ];
    }
}
