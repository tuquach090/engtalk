<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Student;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class GoogleLoginController extends Controller
{
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        /** @var \Laravel\Socialite\Two\AbstractProvider $driver */
        $driver = Socialite::driver('google');
        $googleUser = $driver->stateless()->user();

        $user = User::where('google_id', $googleUser->id)->first();
        $msg = "Chào mừng bạn đến với Engtalk";
        if ($user) {
            $msg = "Chào mừng {$user->name} quay lại!";
        } else {
            [$user, $msg] = $this->handleStudentLogin($googleUser);
        }

        if (!$user) {
            return redirect()->route('home')->with("openLogin", true)->withErrors(['email' => $msg]);
        }

        $user->update(['last_login_at' => now()]);

        if ($user->type == 'teacher') {
            Auth::guard('teacher')->login($user);
        } else {
            Auth::guard('web')->login($user);
        }
        return redirect()->route("student.index")->with('success', $msg);
    }

    private function handleStudentLogin($googleUser)
    {
        $msg = '';
        $user = User::where('email', $googleUser->email)->withTrashed()->first();
        if ($user) {
            if ($user->type === 'admin') {
                return [null, "Tài khoản Admin không được phép đăng nhập tại đây. Vui lòng đăng nhập bằng mật khẩu và email đã được cấp"];
            }

            if ($user->trashed()) {
                $user->register_type = 'GOOGLE';
                $user->email_verified_at = now();
                $user->restore();
                $msg = "Chào mừng trở lại! Tài khoản cũ của bạn đã được khôi phục.";
            } else {
                $msg = "Chào mừng {$user->name} quay lại!";
            }

            $user->update([
                'google_id' => $googleUser->id,
                'avatar' => $googleUser->avatar,
            ]);
        } else {
            $user = Student::create([
                'name' => $googleUser->name,
                'email' => $googleUser->email,
                'google_id' => $googleUser->id,
                'register_type' => 'GOOGLE',
                'type' => 'student',
                'email_verified_at' => now(),
                'last_login_at' => now(),
            ]);

            $user->profile()->create([
                'avatar' => $googleUser->avatar,
            ]);

            Admin::assignStudentToBestManager($user);

            $msg = "Chào mừng {$user->name} đã tham gia vào Engtalk!";
        }


        return [$user, $msg];
    }
}
