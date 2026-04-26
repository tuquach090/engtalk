<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Queue\SerializesModels;

class WelcomeNotification extends Notification implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct()
    {
        //
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Chào mừng bạn đến với One2Eng!')
            ->greeting('Chào ' . $notifiable->name . '!')
            ->line('Cảm ơn bạn đã xác thực tài khoản thành công.')
            ->line('One2Eng rất vui mừng được đồng hành cùng bạn trên con đường chinh phục tiếng Anh.')
            ->action('Bắt đầu học ngay', route('student.index'))
            ->line('Nếu có bất kỳ thắc mắc nào, đừng ngần ngại liên hệ với chúng tôi!');
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'type'    => 'welcome_notification',
            'title'   => 'Chào mừng bạn mới!',
            'message' => 'Chào mừng bạn đến với One2Eng! Chúc bạn có những trải nghiệm học tập tuyệt vời.',
            'url'     => route('student.index'),
            'icon'    => 'fa-solid fa-hand-peace',
            'color'   => 'text-indigo-600'
        ];
    }
}
