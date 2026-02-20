<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VoucherRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Cho phép mọi user đã login (đã qua middleware) thực hiện
    }

    /**
     * Chuẩn bị dữ liệu trước khi validate
     * (Xử lý vụ checkbox is_active không gửi value nếu không tick)
     */
    protected function prepareForValidation()
    {
        $this->merge([
            'is_active' => $this->has('is_active'),
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        // Lấy ID của voucher từ route (dùng cho trường hợp Update)
        // Route là: /admin/vouchers/{voucher}
        $voucher = $this->route('voucher');
        $voucherId = $voucher ? $voucher->id : null;

        $rules = [
            'name'                => 'required|string|max:255',
            'description'         => 'nullable|string',
            'discount_type'       => 'required|in:percent,fixed',
            'discount_value'      => 'required|numeric|min:0',
            'min_order_value'     => 'nullable|numeric|min:0',
            'max_discount_amount' => 'nullable|numeric|min:0',
            'usage_limit'         => 'required|integer|min:0',
            'user_limit'          => 'required|integer|min:1',
            'start_date'          => 'nullable|date',
            'end_date'            => 'nullable|date|after_or_equal:start_date',
            'is_active'           => 'boolean',
        ];

        // Xử lý riêng trường CODE cho Create và Update
        if ($this->isMethod('put') || $this->isMethod('patch')) {
            // Trường hợp Update: Bỏ qua ID hiện tại
            $rules['code'] = [
                'required',
                'string',
                'max:50',
                Rule::unique('vouchers')->ignore($voucherId)
            ];
        } else {
            // Trường hợp Create: Bắt buộc unique
            $rules['code'] = 'required|string|max:50|unique:vouchers,code';
        }

        return $rules;
    }

    /**
     * Tùy chỉnh thông báo lỗi
     */
    public function messages(): array
    {
        return [
            'code.unique'             => 'Mã giảm giá này đã tồn tại.',
            'end_date.after_or_equal' => 'Ngày kết thúc phải sau hoặc bằng ngày bắt đầu.',
            'discount_value.required' => 'Vui lòng nhập giá trị giảm giá.',
            'discount_type.required'  => 'Vui lòng chọn loại giảm giá.',
        ];
    }
}
