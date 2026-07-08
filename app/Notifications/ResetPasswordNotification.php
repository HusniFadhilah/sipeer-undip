<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ResetPasswordNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public string $token;

    public function __construct(string $token)
    {
        $this->token = $token;
    }

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        $url = url(route('password.reset', [
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ], false));

        $data = [
            'url'   => $url,
            'email' => $notifiable->getEmailForPasswordReset(),
            'name'  => $notifiable->name ?? null,
        ];

        return (new MailMessage)
            ->subject('Reset Password - SIPEER UNDIP')
            ->replyTo(config('mail.from.address'), config('mail.from.name'))
            ->view('emails.password-reset', $data)
            ->text('emails.password-reset-text', $data)
            ->withSymfonyMessage(function ($message) {
                $message->getHeaders()->addTextHeader('X-Mailer', 'SIPEER UNDIP Mailer');
            });
    }
}
