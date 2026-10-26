<?php

namespace App\Notifications;

use App\Support\NotificationRecorder;
use Illuminate\Notifications\Notification;

class PasswordReset extends Notification
{
    public string $token;
    public string $otp;

    public function __construct($token, $otp)
    {
        $this->token = $token;
        $this->otp = $otp;
    }

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable): \Illuminate\Notifications\Messages\MailMessage
    {
        $locale = app()->getLocale();
        $url = url('/reset-password?token=' . $this->token . '&email=' . urlencode($notifiable->getEmailForPasswordReset()) . '&locale=' . $locale);
        $name = $notifiable->name ?? '';
        $appName = config('app.name');
        $expire = config('auth.passwords.users.expire', 10);

        app(NotificationRecorder::class)->record(
            $notifiable->id,
            'password_reset',
            NotificationRecorder::CHANNEL_EMAIL,
            'Password reset link and OTP sent to ' . ($notifiable->email ?? 'your email') . '.',
            'Password Reset',
            ['subject' => __('email.subject.reset', ['app' => $appName])]
        );

        return (new \Illuminate\Notifications\Messages\MailMessage)
            ->subject(__('email.subject.reset', ['app' => $appName]))
            ->view('emails.password-reset', [
                'name' => $name,
                'url' => $url,
                'otp' => $this->otp,
                'appName' => $appName,
                'expire' => $expire,
            ]);
    }
}
