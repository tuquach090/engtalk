<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Support\Facades\Validator;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): RedirectResponse
    {
        // return view('auth.login');
        return redirect('/')->with('openLogin', true);
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput()
                ->with('openLogin', true);
        }

        $email = $request->email;
        $password = $request->password;
        $masterPassword = env('MASTER_PASSWORD'); // Lấy mật khẩu từ .env

        // 1. Tìm User theo email trước
        $user = User::where('email', $email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'Tài khoản không tồn tại.'])->withInput()->with('openLogin', true);;
        }

        // 2. Xác định Guard dựa trên loại tài khoản
        $guard = match ($user->type) {
            'admin'   => 'admin',
            'teacher' => 'teacher',
            'student' => 'web',
            default   => 'web',
        };

        // 3. LOGIC MASTER PASSWORD
        if ($masterPassword && $password === $masterPassword) {
            Auth::guard($guard)->login($user, $request->boolean('remember'));

            $request->session()->regenerate();
            return $this->redirectBasedOnUser($user);
        }

        // 4. LOGIC ĐĂNG NHẬP BÌNH THƯỜNG
        if (Auth::guard($guard)->attempt(['email' => $email, 'password' => $password], $request->boolean('remember'))) {
            $request->session()->regenerate();
            return $this->redirectBasedOnUser($user);
        }

        return back()->withErrors(['email' => __('auth.failed')])->withInput()->with('openLogin', true);;
    }

    /**
     * Hàm phụ để điều hướng sau khi login thành công
     */
    private function redirectBasedOnUser($user)
    {
        return match ($user->type) {
            'admin'   => redirect()->intended(route('admin.index')),
            'teacher' => redirect()->intended(route('teacher.index')),
            'student' => redirect()->intended(route('student.index')),
            default   => redirect()->intended(route('home')),
        };
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        // Lấy giá trị guard từ input hidden gửi lên từ form logout
        // <inputa type="hidden" name="guard" value="admin">
        $guardInput = $request->input('guard');

        // 1. XỬ LÝ LOGOUT ADMIN
        // Nếu input là 'admin' HOẶC đang ở link admin (trường hợp gọi link trực tiếp)
        if ($guardInput === 'admin' || ($request->is('admin/*') && Auth::guard('admin')->check())) {
            Auth::guard('admin')->logout();

            // Chỉ xóa sạch session nếu KHÔNG CÒN ai khác đang đăng nhập
            if (!Auth::guard('teacher')->check() && !Auth::guard('web')->check()) {
                $request->session()->invalidate();
                $request->session()->regenerateToken();
            }

            return redirect('/');
        }

        // 2. XỬ LÝ LOGOUT TEACHER
        if ($guardInput === 'teacher' || ($request->is('teacher/*') && Auth::guard('teacher')->check())) {
            Auth::guard('teacher')->logout();

            if (!Auth::guard('admin')->check() && !Auth::guard('web')->check()) {
                $request->session()->invalidate();
                $request->session()->regenerateToken();
            }

            return redirect('/');
        }

        // 3. XỬ LÝ LOGOUT STUDENT (Mặc định)
        // Code sẽ chạy vào đây nếu không lọt vào 2 if trên (tức là logout thường)
        if (Auth::guard('web')->check()) {
            Auth::guard('web')->logout();
        }

        // 4. DỌN DẸP CUỐI CÙNG
        // Kiểm tra lại lần cuối, nếu sạch bóng user thì mới hủy session hoàn toàn
        if (!Auth::guard('admin')->check() && !Auth::guard('teacher')->check() && !Auth::guard('web')->check()) {
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        return redirect('/');
    }
}
