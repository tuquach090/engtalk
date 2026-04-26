<?php

namespace App\Notifications;

use App\Models\Admin;
use App\Models\Order;
use App\Models\Student;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

use Illuminate\Queue\SerializesModels;

class OrderCreatedNotification extends Notification implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $order;

    public function __construct(Order $order)
    {
        $this->order = $order;
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        $isAdmin = $notifiable instanceof Admin;

        if ($isAdmin) {
            $url = route('admin.orders.detail', ['order' => $this->order->id]);
            $title = 'Đơn hàng mới';
            $message = "Đơn hàng #{$this->order->order_code} vừa được tạo bởi học viên {$this->order->user_name}. Trạng thái: {$this->order->status_label}.";
            $icon = 'fa-solid fa-cart-shopping';
            $color = 'text-blue-500';
        } else {
            $url = route('orders.detail', ['order_code' => $this->order->order_code]);
            $title = 'Tạo đơn hàng thành công';
            $message = "Đơn hàng #{$this->order->order_code} đã được tạo. Vui lòng hoàn tất thanh toán để bắt đầu nội dung khóa học.";
            $icon = 'fa-solid fa-file-invoice-dollar';
            $color = 'text-amber-500';
        }

        return [
            'type'       => 'order_created',
            'title'      => $title,
            'message'    => $message,
            'order_id'   => $this->order->id,
            'url'        => $url,
            'icon'       => $icon,
            'color'      => $color
        ];
    }
}
