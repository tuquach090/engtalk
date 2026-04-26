<?php

namespace App\Notifications;

use App\Models\Admin;
use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

use Illuminate\Queue\SerializesModels;

class OrderFailedNotification extends Notification implements ShouldQueue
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

        $title = $this->order->status === Order::STATUS_CANCELLED ? 'Đơn hàng bị hủy' : 'Giao dịch thất bại';

        if ($isAdmin) {
            $message = "Đơn hàng #{$this->order->order_code} của {$this->order->user_name} chuyển trạng thái {$this->order->status_label}.";
        } else {
            $message = "Rất tiếc! Đơn hàng #{$this->order->order_code} của bạn " .
                ($this->order->status === Order::STATUS_CANCELLED ? 'đã bị hủy.' : 'giao dịch thất bại.');
        }

        return [
            'type'       => 'order_failed',
            'title'      => $title,
            'message'    => $message,
            'order_id'   => $this->order->id,
            'url'        => $url,
            'icon'       => 'fa-solid fa-circle-xmark',
            'color'      => 'text-red-500'
        ];
    }
}
