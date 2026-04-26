<?php

namespace App\Observers;

use App\Models\Order;
use App\Models\OrderHistory;
use App\Models\Admin;
use App\Notifications\OrderCreatedNotification;
use App\Notifications\OrderPaidNotification;
use App\Notifications\OrderFailedNotification;
use App\Notifications\OrderRefundedNotification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;

class OrderObserver
{
    /**
     * Handle the Order "created" event.
     */
    public function created(Order $order)
    {
        $actor = $this->getActorInfo();
        OrderHistory::create([
            'order_id'       => $order->id,
            'current_status' => $order->status,
            'actor_type'      => $actor['type'],
            'actor_id'        => $actor['id'],
            'title'          => "Đơn hàng được tạo mới",
            'description'    => "Khởi tạo đơn hàng",
        ]);

        // Gửi thông báo đơn hàng mới
        $admins = $this->getAdminsToNotify($order);
        Notification::send($admins, new OrderCreatedNotification($order));
        if ($order->user) {
            $order->user->notify(new OrderCreatedNotification($order));
        }
    }

    /**
     * Dò tìm Admin phụ trách học viên (nếu có), nếu không có gửi cho toàn bộ Admin
     */
    private function getAdminsToNotify(Order $order)
    {
        if ($order->user && $order->user->managers()->count() > 0) {
            return $order->user->managers;
        }
        return Admin::all();
    }

    /**
     * Handle the Order "updated" event.
     */
    public function updated(Order $order)
    {
        // Kiểm tra xem cột 'status' có bị thay đổi không?
        if ($order->wasChanged('status')) {
            $actor = $this->getActorInfo();
            // Lấy giá trị cũ và mới
            $oldStatus = $order->getOriginal('status');
            $oldStatusLabel = Order::getLabelByStatus($oldStatus);

            $newStatus = $order->status;
            $newStatusLabel = $order->status_label;

            // Tự động ghi vào bảng history
            OrderHistory::create([
                'order_id'        => $order->id,
                'previous_status' => $oldStatus,
                'current_status'  => $newStatus,
                'actor_type'      => $actor['type'],
                'actor_id'        => $actor['id'],
                'title'           => "Trạng thái thay đổi: " . Str::upper($newStatusLabel),
                'description'     => "Chuyển từ $oldStatusLabel sang $newStatusLabel",
            ]);

            // Trích xuất list admin để gửi thông báo
            $admins = $this->getAdminsToNotify($order);

            switch ($newStatus) {
                case Order::STATUS_PAID:
                    Notification::send($admins, new OrderPaidNotification($order));
                    if ($order->user) {
                        $order->user->notify(new OrderPaidNotification($order));
                    }
                    break;
                case Order::STATUS_FAILED:
                case Order::STATUS_CANCELLED:
                    Notification::send($admins, new OrderFailedNotification($order));
                    if ($order->user) {
                        $order->user->notify(new OrderFailedNotification($order));
                    }
                    break;
                case Order::STATUS_REFUNDED:
                    Notification::send($admins, new OrderRefundedNotification($order));
                    if ($order->user) {
                        $order->user->notify(new OrderRefundedNotification($order));
                    }
                    break;
            }
        }
    }

    /**
     * Handle the Order "deleted" event.
     */
    private function getActorInfo()
    {
        if (Auth::check()) {
            return [
                'type' => Auth::user()->type ?? 'user',
                'id'   => Auth::id(),
                'name' => Auth::user()->name
            ];
        }
        return [
            'type' => 'system',
            'id'   => null,
            'name' => 'Hệ thống/Cronjob'
        ];
    }

    /**
     * Handle the Order "deleted" event.
     * (Xóa mềm - Vào thùng rác)
     */
    public function deleted(Order $order): void
    {
        $actor = $this->getActorInfo();

        OrderHistory::create([
            'order_id'        => $order->id,
            'previous_status' => $order->status,
            'current_status'  => 'DELETED', // Đánh dấu trạng thái đặc biệt

            'actor_type'      => $actor['type'],
            'actor_id'        => $actor['id'],

            'title'           => "Đơn hàng ĐÃ XÓA (Thùng rác)",
            'description'     => "Đơn hàng được chuyển vào thùng rác bởi: " . $actor['name'],
            'created_at'      => now(),
        ]);
    }

    /**
     * Handle the Order "restored" event.
     * (Khôi phục từ thùng rác)
     */
    public function restored(Order $order): void
    {
        $actor = $this->getActorInfo();

        OrderHistory::create([
            'order_id'        => $order->id,
            'previous_status' => 'DELETED',
            'current_status'  => $order->status, // Trở về trạng thái cũ

            'actor_type'      => $actor['type'],
            'actor_id'        => $actor['id'],

            'title'           => "Đơn hàng ĐÃ KHÔI PHỤC",
            'description'     => "Đơn hàng được khôi phục lại bởi: " . $actor['name'],
            'created_at'      => now(),
        ]);
    }

    /**
     * Handle the Order "force deleted" event.
     * (Xóa vĩnh viễn)
     */
    public function forceDeleted(Order $order): void
    {
        $actor = $this->getActorInfo();

        OrderHistory::create([
            'order_id'        => $order->id,
            'previous_status' => $order->status,
            'current_status'  => 'DESTROYED', // Trạng thái hủy diệt

            'actor_type'      => $actor['type'],
            'actor_id'        => $actor['id'],

            'title'           => "Đơn hàng XÓA VĨNH VIỄN",
            'description'     => "CẢNH BÁO: Đơn hàng bị xóa hoàn toàn khỏi cơ sở dữ liệu bởi: " . $actor['name'],
            'created_at'      => now(),
        ]);
    }
}
