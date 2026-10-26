<?php

namespace App\Notifications;

use App\Support\NotificationRecorder;
use Illuminate\Notifications\Notification;

class TwoFactorOtp extends Notification
{
    public string $otp;

    public function __construct($otp)
    {
        $this->otp = $otp;
    }

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable): \Illuminate\Notifications\Messages\MailMessage
    {
        $name = $notifiable->name ?? '';
        $appName = config('app.name');

        app(NotificationRecorder::class)->record(
            $notifiable->id,
            'two_factor_otp',
            NotificationRecorder::CHANNEL_EMAIL,
            'Two-factor authentication OTP sent to ' . ($notifiable->email ?? 'your email') . '.',
            'Two-Factor Authentication OTP',
            ['subject' => __('email.subject.otp', ['app' => $appName])]
        );

        return (new \Illuminate\Notifications\Messages\MailMessage)
            ->subject(__('email.subject.otp', ['app' => $appName]))
            ->view('emails.two-factor-otp', [
                'name' => $name,
                'otp' => $this->otp,
                'appName' => $appName,
            ]);
    }
}
