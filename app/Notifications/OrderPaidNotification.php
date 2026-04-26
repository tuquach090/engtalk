<?php

namespace App\Notifications;

use App\Models\Admin;
use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Queue\SerializesModels;

class OrderPaidNotification extends Notification implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $order;

    public function __construct(Order $order)
    {
        $this->order = $order;
    }

    public function via(object $notifiable): array
    {
        $channels = ['database'];
        
        // Chỉ gửi mail cho học viên (không gửi cho admin để tránh spam)
        if (!($notifiable instanceof Admin)) {
            $channels[] = 'mail';
        }
        
        return $channels;
    }

    public function toDatabase(object $notifiable): array
    {
        $isAdmin = $notifiable instanceof Admin;

        if ($isAdmin) {
            $url = route('admin.orders.detail', ['order' => $this->order->id]);
            $title = 'Thanh toán thành công';
            $message = "Đơn hàng #{$this->order->order_code} của học viên {$this->order->user_name} đã thanh toán thành công.";
            $icon = 'fa-solid fa-money-bill-trend-up';
            $color = 'text-emerald-500';
        } else {
            $url = route('orders.detail', ['order_code' => $this->order->order_code]);
            $title = 'Giao dịch thành công';
            $message = "Tuyệt vời! Đơn hàng #{$this->order->order_code} đã thanh toán thành công. Khóa học đã được kích hoạt.";
            $icon = 'fa-solid fa-circle-check';
            $color = 'text-emerald-600';
        }

        return [
            'type'       => 'order_paid',
            'title'      => $title,
            'message'    => $message,
            'order_id'   => $this->order->id,
            'url'        => $url,
            'icon'       => $icon,
            'color'      => $color
        ];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Biên lai đơn hàng #' . $this->order->order_code . ' - One2Eng')
            ->view('emails.orders.receipt', ['order' => $this->order]);
    }
}
