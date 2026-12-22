<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AccountCreatedNotification extends Notification
{
    use Queueable;

    public function __construct(
        private string $token
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $url = route('password.reset', [
            'token' => $this->token,
            'email' => $notifiable->email,
        ]);

        return (new MailMessage)
            ->subject('Welcome to SAMTRACKING - Set Your Password')
            ->greeting('Hello ' . $notifiable->name . ',')
            ->line('An administrator has created a SAMTRACKING account for you.')
            ->line('Your account role is: ' . ucfirst($notifiable->role) . '.')
            ->line('To activate your account, please choose your own password using the secure link below.')
            ->action('Set My Password', $url)
            ->line('For security reasons, this link expires after the period configured for password reset tokens.')
            ->line('If you were not expecting this account, please contact your SAMTRACKING administrator.')
            ->salutation('Regards, SAM Enterprises');
    }
}
