<?php

namespace App\Notifications;

use App\Models\ReturnRequest;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ReturnRefundOtp extends Notification
{
    public string $otp;

    public ReturnRequest $returnRequest;

    public function __construct(string $otp, ReturnRequest $returnRequest)
    {
        $this->otp = $otp;
        $this->returnRequest = $returnRequest;
    }

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        $orderNumber = $this->returnRequest->order?->order_number ?? '';

        return (new MailMessage)
            ->subject('Refund Confirmation OTP — ' . $orderNumber)
            ->view('emails.return-refund-otp', [
                'name' => $notifiable->name ?? '',
                'otp' => $this->otp,
                'appName' => config('app.name'),
                'orderNumber' => $orderNumber,
                'refundAmount' => number_format((float) $this->returnRequest->refund_amount, 2),
            ]);
    }
}
