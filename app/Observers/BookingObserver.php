<?php

namespace App\Observers;

use App\Models\Admin;
use App\Models\Booking;
use App\Notifications\BookingCreatedNotification;
use App\Notifications\BookingCancelledNotification;
use App\Notifications\BookingCompletedNotification;
use App\Notifications\BookingNoShowNotification;
use Illuminate\Support\Facades\Notification;

class BookingObserver
{
    /**
     * Handle the Booking "created" event.
     */
    public function created(Booking $booking): void
    {
        $recipients = collect();

        // 1. Giáo viên phụ trách
        if ($booking->teacher) {
            $recipients->push($booking->teacher);
        }

        // 3. Gửi thông báo một lần duy nhất cho toàn bộ danh sách (unique để tránh gửi trùng)
        if ($recipients->isNotEmpty()) {
            Notification::send($recipients->unique('id'), new BookingCreatedNotification($booking));
        }
    }

    /**
     * Handle the Booking "updated" event.
     */
    public function updated(Booking $booking): void
    {
        // Kiểm tra xem thao tác này có xuất phát từ Controller của Admin hay không.
        // Hữu ích hơn auth('admin')->check() vì tránh trùng lặp session nếu 1 trình duyệt vừa đăng nhập Admin và Học viên.
        $isAdminAction = request()->is('admin/*') || request()->routeIs('admin.*');

        // 1. Kiểm tra nếu trạng thái chuyển sang CANCELLED
        if ($booking->wasChanged('status') && $booking->status === Booking::STATUS_CANCELLED) {

            // 2. Logic xử lý theo lý do hủy
            if ($booking->cancel_reason === Booking::REASON_STUDENT_CANCELLED) {
                $recipients = collect();

                // Báo cho Giáo viên
                if ($booking->teacher) {
                    $recipients->push($booking->teacher);
                }

                // Báo cho các Admins quản lý
                $managers = $booking->student->managers;
                if ($managers && $managers->count() > 0) {
                    $recipients = $recipients->concat($managers);
                }

                // Gửi thông báo
                if ($recipients->isNotEmpty()) {
                    Notification::send($recipients->unique('id'), new BookingCancelledNotification($booking, $isAdminAction));
                }
            }

            // 3. Nếu là GIÁO VIÊN HỦY (Notify Học viên + Admin)
            if ($booking->cancel_reason === Booking::REASON_TEACHER_CANCELLED) {
                $recipients = collect();

                // Báo cho Học viên
                if ($booking->student) {
                    $recipients->push($booking->student);
                }

                // Báo cho các Admins quản lý
                $managers = $booking->student->managers;
                if ($managers && $managers->count() > 0) {
                    $recipients = $recipients->concat($managers);
                }

                // Gửi thông báo
                if ($recipients->isNotEmpty()) {
                    Notification::send($recipients->unique('id'), new BookingCancelledNotification($booking, $isAdminAction));
                }
            }
            // 4. Nếu HỌC VIÊN HOẶC GIÁO VIÊN VẮNG MẶT
            if (in_array($booking->cancel_reason, [Booking::REASON_STUDENT_NO_SHOW, Booking::REASON_TEACHER_NO_SHOW])) {
                $recipients = collect();

                if ($booking->student) {
                    $recipients->push($booking->student);
                }

                if ($booking->teacher) {
                    $recipients->push($booking->teacher);
                }

                if ($recipients->isNotEmpty()) {
                    Notification::send($recipients->unique('id'), new BookingNoShowNotification($booking, $isAdminAction));
                }
            }

            // Sau này có thể thêm thông báo cho các lý do khác (hệ thống lỗi...) tại đây
        }

        // 5. Kiểm tra nếu trạng thái chuyển sang COMPLETED
        if ($booking->wasChanged('status') && $booking->status === Booking::STATUS_COMPLETED) {
            $recipients = collect();

            if ($booking->student) {
                $recipients->push($booking->student);
            }

            if ($booking->teacher) {
                $recipients->push($booking->teacher);
            }

            if ($recipients->isNotEmpty()) {
                Notification::send($recipients->unique('id'), new BookingCompletedNotification($booking));
            }
        }
    }

    /**
     * Handle the Booking "deleted" event.
     */
    public function deleted(Booking $booking): void
    {
        //
    }

    /**
     * Handle the Booking "restored" event.
     */
    public function restored(Booking $booking): void
    {
        //
    }

    /**
     * Handle the Booking "force deleted" event.
     */
    public function forceDeleted(Booking $booking): void
    {
        //
    }
}
