<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMenuRequest extends FormRequest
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
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:500'],
            'menu_items' => ['required', 'array'],
            'menu_items.name' => ['required', 'array', 'min:1'],
            'menu_items.name.*' => ['required', 'string', 'max:255'],
            'menu_items.type.*' => ['required', Rule::in(['custom', 'system'])],
            'menu_items.route_name.*' => ['nullable', 'string', 'max:255'],
            'menu_items.params.*' => ['nullable'],
            'menu_items.order.*' => ['nullable', 'integer'],
        ];
    }

    /**
     * Đổi tên các trường (attributes) sang tiếng Việt cho dễ đọc
     */
    public function attributes(): array
    {
        return [
            'name' => 'Tên menu',
            'description' => 'Mô tả',
            'menu_items' => 'Danh sách liên kết',
            'menu_items.name' => 'Danh sách liên kết',
            'menu_items.name.*' => 'Tên hiển thị',
        ];
    }

    /**
     * Tùy chỉnh thông báo lỗi
     */
    public function messages(): array
    {
        return [
            // Lỗi chung của Menu
            'name.required' => 'Vui lòng nhập tên cho Menu.',
            'menu_items.required' => 'Vui lòng chọn liên kết cho Menu.',

            // Lỗi khi không có item nào
            'menu_items.name.required' => 'Menu phải có ít nhất một liên kết.',
            'menu_items.name.min' => 'Menu phải có ít nhất một liên kết.',

            'menu_items.name.*.required' => 'Tên hiển thị tại vị trí #:position không được để trống.',
            'menu_items.type.*.in' => 'Loại liên kết không hợp lệ.',
        ];
    }
}
