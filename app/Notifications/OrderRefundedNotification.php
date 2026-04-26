<?php

namespace App\Notifications;

use App\Models\Admin;
use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

use Illuminate\Queue\SerializesModels;

class OrderRefundedNotification extends Notification implements ShouldQueue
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
        $url = $isAdmin
            ? route('admin.orders.detail', ['order' => $this->order->id])
            : route('orders.detail', ['order_code' => $this->order->order_code]);

        if ($isAdmin) {
            $title = 'Đã hoàn tiền đơn hàng';
            $message = "Đơn hàng #{$this->order->order_code} của {$this->order->user_name} đã hoàn tiền.";
        } else {
            $title = 'Hoàn tiền thành công';
            $message = "Hệ thống đã hoàn tiền cho đơn hàng #{$this->order->order_code} của bạn.";
        }

        return [
            'type'       => 'order_refunded',
            'title'      => $title,
            'message'    => $message,
            'order_id'   => $this->order->id,
            'url'        => $url,
            'icon'       => 'fa-solid fa-money-bill-transfer',
            'color'      => 'text-indigo-500'
        ];
    }
}
