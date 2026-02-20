<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\RedirectResponse;

class VerifyEmailController extends Controller
{
    /**
     * Mark the authenticated user's email address as verified.
     */
    public function __invoke(EmailVerificationRequest $request): RedirectResponse
    {
        $user = $request->user();

        // 1. Xác định route đích dựa trên loại tài khoản
        $destination = $user->type === 'teacher' ? route('teacher.index') : route('student.index');
        $redirectUrl = $destination . '?verified=1';

        // 2. Nếu đã kích hoạt rồi thì chuyển hướng luôn
        if ($user->hasVerifiedEmail()) {
            return redirect()->intended($redirectUrl);
        }

        // 3. Thực hiện đánh dấu đã kích hoạt
        if ($user->markEmailAsVerified()) {
            event(new Verified($user));
        }

        // 4. Chuyển hướng về trang tương ứng kèm tham số verified=1
        return redirect()->intended($redirectUrl);
    }
}
