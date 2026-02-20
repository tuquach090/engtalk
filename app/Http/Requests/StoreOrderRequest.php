<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Models\Payment;

class StoreOrderRequest extends FormRequest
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
        $validPaymentMethods = Payment::methods()->keys()->toArray();

        return [
            'user_name'      => ['required', 'string', 'max:255'],
            'user_email'     => ['required', 'email', 'max:255'],
            'user_phone'     => ['required', 'regex:/^0[0-9]{9}$/', 'max:12'],
            'note'           => ['nullable', 'string', 'max:255'],
            'payment_method' => [
                'required',
                Rule::in($validPaymentMethods),
            ],
            'voucher_code'   => [
                'nullable',
                'string',
                'max:50',
                // 'exists:vouchers,code', // TODO: Bật lại sau khi làm bảng vouchers
            ],
        ];
    }

    /**
     * Custom thông báo lỗi tiếng Việt
     */
    public function messages(): array
    {
        return [
            'user_name.required'      => 'Vui lòng nhập họ tên người nhận.',
            'user_email.required'     => 'Vui lòng nhập địa chỉ email.',
            'user_email.email'        => 'Email không đúng định dạng.',
            'user_phone.required'     => 'Vui lòng nhập số điện thoại.',
            'user_phone.regex'        => 'Số điện thoại không hợp lệ (cần 10 số, bắt đầu bằng số 0).',
            'payment_method.required' => 'Vui lòng chọn phương thức thanh toán.',
            'payment_method.in'       => 'Phương thức thanh toán không hợp lệ.',
            'note.max'                => 'Ghi chú không được vượt quá 255 ký tự.',
            'voucher_code.exists'     => 'Mã giảm giá không tồn tại.',
        ];
    }
}
