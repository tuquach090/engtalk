<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Helpers\Agora\RtcTokenBuilder2;

class VideoRoomController extends Controller
{
    public function show($meeting_link)
    {
        $booking = Booking::with(['student', 'teacher', 'schedule', 'enrollment'])
            ->where('meeting_link', $meeting_link)
            ->firstOrFail();

        $isTeacher = Auth::guard('teacher')->check();
        $isStudent = Auth::guard('web')->check();

        if (!$isTeacher && !$isStudent) {
            abort(403, 'Bạn cần đăng nhập để vào phòng.');
        }

        $userId = $isTeacher ? Auth::guard('teacher')->id() : Auth::id();

        if ($isTeacher && $booking->teacher_id !== $userId) abort(403, 'Bạn không phụ trách lớp này.');
        if ($isStudent && $booking->student_id !== $userId) abort(403, 'Bạn không thuộc lớp này.');

        if ($booking->status === Booking::STATUS_CANCELLED) {
            abort(403, 'Lớp học này đã bị hủy.');
        }

        // Logic thời gian: Chỉ cho vào trước 15p và sau khi kết thúc 30p
        $start = Carbon::parse($booking->schedule->date)->setTimeFromTimeString($booking->schedule->start_time);
        $end = Carbon::parse($booking->schedule->date)->setTimeFromTimeString($booking->schedule->end_time);

        // Nếu end_time nhỏ hơn start_time (vd: start 23:00, end 00:00), nghĩa là vắt qua ngày hôm sau
        if ($end->lessThan($start)) {
            $end->addDay();
        }

        // if (now()->lessThan($start->copy()->subMinutes(15))) {
        //     abort(403, 'Chưa đến giờ vào phòng. Bạn chỉ có thể vào trước 15 phút.');
        // }
        if (now()->greaterThan($end->copy()->addMinutes(30))) {
            abort(403, 'Lớp học đã kết thúc.');
        }

        $partner = $isStudent ? $booking->teacher : $booking->student;
        $me = $isStudent ? $booking->student : $booking->teacher;

        // Agora Setup
        $appId = '521681ba231e445aac4bfb0b058e7d8d';
        $appCertificate = '052c099e525641dbbdfa8e8d2218ec7a';
        $channelName = $booking->meeting_link;

        $role = RtcTokenBuilder2::ROLE_PUBLISHER;

        // *** Sử dụng UID = 0 (Wildcard) để token cho phép bất kỳ UID nào join.
        // Điều này tránh hoàn toàn lỗi mismatch giữa token UID và client UID.
        $tokenExpireSeconds     = 3600 * 24;
        $privilegeExpireSeconds = 3600 * 24;

        $token = RtcTokenBuilder2::buildTokenWithUid(
            $appId,
            $appCertificate,
            $channelName,
            0, // UID = 0: wildcard, cho phép mọi UID
            $role,
            $tokenExpireSeconds,
            $privilegeExpireSeconds
        );

        // UID cho client join: dùng trực tiếp user ID (Student + Teacher cùng bảng users, ID đã unique)
        $uid = $userId;

        return view('video-room.show', compact('booking', 'partner', 'me', 'appId', 'channelName', 'token', 'uid', 'isTeacher'));
    }
}
