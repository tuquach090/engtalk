<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{

    /**
     * Đánh dấu TẤT CẢ thông báo là đã đọc cho Guard đang thao tác
     */
    public function readAll(Request $request)
    {
        // Duyệt qua tất cả các Guard hợp lệ, nếu Guard nào đang đăng nhập thì đánh dấu đã đọc
        foreach (['admin', 'teacher', 'web'] as $guard) {
            if ($user = Auth::guard($guard)->user()) {
                $user->unreadNotifications->markAsRead();
            }
        }

        return back()->with('success', 'Đã đánh dấu tất cả thông báo là đã đọc.');
    }

    /**
     * Đánh dấu 1 thông báo cụ thể là đã đọc và redirect tới URL của thông báo
     */
    public function read(string $id)
    {
        // 1. Tìm thông báo trước để biết nó thuộc về ai
        /** @var DatabaseNotification|null $notification */
        $notification = DatabaseNotification::findOrFail($id);

        // 2. Xác định Guard phù hợp dựa trên notifiable_type
        $guard = 'web'; // Mặc định là web (Student)
        $type = $notification->notifiable_type;

        if ($type === Admin::class || $type === 'admins') {
            $guard = 'admin';
        } elseif ($type === Teacher::class || $type === 'teachers') {
            $guard = 'teacher';
        }

        $user = Auth::guard($guard)->user();

        // 3. Kiểm tra quyền sở hữu
        if (!$user || $notification->notifiable_id != $user->id) {
            abort(403, 'Bạn không có quyền xem thông báo này hoặc chưa đăng nhập đúng tài khoản.');
        }

        // 4. Đánh dấu đã đọc
        if (!$notification->read_at) {
            $notification->markAsRead();
        }

        // 5. Redirect tới URL trong data
        $url = $notification->data['url'] ?? null;

        return $url ? redirect($url) : back();
    }
}
