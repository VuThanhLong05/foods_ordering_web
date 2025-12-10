<?php

namespace App\Notifications;

use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Config;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class VerifyEmailQueued extends Notification
{
    use Queueable;

    protected function verificationUrl($notifiable)
    {
        return URL::temporarySignedRoute(
            'verification.verify',
            Carbon::now()->addMinutes(Config::get('auth.verification.expire', 60)),
            [
                'id' => $notifiable->getKey(),
                'hash' => sha1($notifiable->getEmailForVerification()),
            ]
        );
    }
    public function __construct()
    {
        //
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        $verificationUrl = $this->verificationUrl($notifiable);

        // 2. Định nghĩa Text cho nút CTA
        $actionText = 'Xác Minh Email Của Tôi';

        // 3. Trả về MailMessage sử dụng view tùy chỉnh
        return (new MailMessage)
            ->subject('🎉 Vui lòng Xác minh địa chỉ Email của bạn')
            // Sử dụng view() và truyền trực tiếp các biến bạn cần
            ->view('emails.user.verify', [
                'actionUrl' => $verificationUrl, // Biến cho nút và link dự phòng
                'actionText' => $actionText,     // Biến cho văn bản nút
                'user' => $notifiable,           // Truyền cả đối tượng User nếu cần
            ]);
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
