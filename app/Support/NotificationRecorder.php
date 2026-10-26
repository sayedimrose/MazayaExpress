<?php

namespace App\Support;

use App\Models\System\CustomerNotification;

class NotificationRecorder
{
    public const CHANNEL_EMAIL = 'email';

    public const CHANNEL_SMS = 'sms';

    public const CHANNEL_WHATSAPP = 'whatsapp';

    public const CHANNEL_PUSH = 'push';

    public const CHANNEL_BROWSER = 'browser';

    public const CHANNEL_IN_APP = 'in_app';

    public function record(
        ?int $userId,
        string $type,
        string $channel,
        string $message,
        ?string $title = null,
        array $metadata = [],
        string $status = 'sent',
        ?\DateTimeInterface $sentAt = null,
    ): ?CustomerNotification {
        try {
            return CustomerNotification::create([
                'user_id' => $userId,
                'type' => $type,
                'channel' => $channel,
                'title' => $title,
                'message' => $message,
                'status' => $status,
                'metadata' => $metadata ?: null,
                'sent_at' => $sentAt ?? now(),
            ]);
        } catch (\Throwable) {
            return null;
        }
    }
}
