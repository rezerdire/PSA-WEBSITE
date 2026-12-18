<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class MemberVerificationCodeNotification extends Notification
{
    public function __construct(public readonly string $code) {}

    /** @return list<string> */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('PSA member verification code')
            ->greeting('Verify your PSA member account')
            ->line('Enter this verification code on the PSA member portal:')
            ->line($this->code)
            ->line('This code expires in 10 minutes. If you did not request this, you can ignore this email.');
    }
}
