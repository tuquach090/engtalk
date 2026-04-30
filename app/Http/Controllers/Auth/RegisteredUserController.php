<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Student;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule; // Import để dùng Rule::unique
use Illuminate\Validation\Rules\Password; // Import để dùng Password::defaults
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Illuminate\Support\Facades\Validator;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): RedirectResponse
    {
        return redirect('/')->with('openRegister', true);
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users')->whereNull('deleted_at'),
            ],
            'password' => ['required', 'confirmed', Password::defaults()],
            'g-recaptcha-response' => ['required', 'captcha'],
        ], [
            'g-recaptcha-response.required' => 'Vui lòng xác nhận bạn không phải là robot.',
            'g-recaptcha-response.captcha' => 'Xác nhận mã Captcha thất bại, vui lòng thử lại.',
        ]);

        // 2. Kiểm tra nếu có lỗi
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('openRegister', true);
        }

        // 3. Nếu không có lỗi, lấy dữ liệu đã validate và xử lý tiếp
        $validator->validated();

        // 2. Tìm user kể cả đã xóa mềm
        $existingUser = User::withTrashed()->where('email', $request->email)->first();

        // 3. Xử lý logic
        if ($existingUser && $existingUser->trashed()) {

            // ĐIỀU KIỆN: CHỈ HỌC VIÊN MỚI ĐƯỢC KHÔI PHỤC
            if ($existingUser->type !== 'student') {
                throw ValidationException::withMessages([
                    'email' => 'Email này thuộc tài khoản Giáo viên/Admin đã bị vô hiệu hóa. Vui lòng liên hệ BQT.',
                ]);
            }

            // KHÔI PHỤC TÀI KHOẢN
            $existingUser->restore();

            $existingUser->update([
                'name' => $request->name,
                'password' => Hash::make($request->password),
                'type' => 'student',
                'register_type' => "EMAIL",
                'email_verified_at' => null, // Yêu cầu xác thực lại
            ]);

            $user = $existingUser;
        } else {
            // TẠO MỚI HOÀN TOÀN
            $user = Student::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'type' => 'student',

            ]);
            $user->profile()->create();

            Admin::assignStudentToBestManager($user);
        }

        event(new Registered($user));

        Auth::guard('web')->login($user);

        return redirect()->route("student.profile.edit")->with('success', 'Chào mừng bạn đến với One2Eng!');
    }
}
