<?php

namespace App\Support;

use App\Models\PushToken;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Firebase Cloud Messaging (HTTP v1) sender for the mobile app.
 *
 * Drop the Firebase service-account JSON at
 *   storage/app/firebase/service-account.json
 * (or point services.fcm.credentials at it) and every order-status change is
 * pushed to the customer's devices. Until then it silently no-ops, so the
 * website never breaks because push is not configured yet.
 */
class PushNotifier
{
    public const SCOPE = 'https://www.googleapis.com/auth/firebase.messaging';

    public static function credentialsPath(): string
    {
        $configured = (string) config('services.fcm.credentials', '');

        return $configured !== '' ? $configured : storage_path('app/firebase/service-account.json');
    }

    public static function credentials(): ?array
    {
        $path = static::credentialsPath();
        if (!is_file($path)) {
            return null;
        }

        $data = json_decode((string) @file_get_contents($path), true);

        if (!is_array($data) || empty($data['client_email']) || empty($data['private_key'])) {
            return null;
        }

        return $data;
    }

    public static function configured(): bool
    {
        return static::credentials() !== null;
    }

    protected static function projectId(array $credentials): ?string
    {
        $configured = (string) config('services.fcm.project_id', '');
        if ($configured !== '') {
            return $configured;
        }

        return $credentials['project_id'] ?? null;
    }

    protected static function b64(array|string $value): string
    {
        $json = is_array($value) ? json_encode($value) : $value;

        return rtrim(strtr(base64_encode((string) $json), '+/', '-_'), '=');
    }

    protected static function accessToken(array $credentials): ?string
    {
        $now = time();

        $payload = static::b64(['alg' => 'RS256', 'typ' => 'JWT']) . '.' . static::b64([
            'iss' => $credentials['client_email'],
            'scope' => self::SCOPE,
            'aud' => 'https://oauth2.googleapis.com/token',
            'iat' => $now,
            'exp' => $now + 3600,
        ]);

        $signature = '';
        if (!openssl_sign($payload, $signature, (string) $credentials['private_key'], 'sha256WithRSAEncryption')) {
            return null;
        }

        try {
            $response = Http::asForm()->timeout(15)->post('https://oauth2.googleapis.com/token', [
                'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
                'assertion' => $payload . '.' . static::b64($signature),
            ]);

            return $response->json('access_token');
        } catch (\Throwable $e) {
            Log::warning('[push] could not obtain FCM access token: ' . $e->getMessage());

            return null;
        }
    }

    /**
     * Send one notification to every device the given customer registered.
     */
    public static function sendToUser(?int $userId, string $title, string $body, array $data = []): bool
    {
        if (!$userId) {
            return false;
        }

        $credentials = static::credentials();
        if (!$credentials) {
            Log::info('[push] skipped — FCM credentials not configured', ['user_id' => $userId]);

            return false;
        }

        $projectId = static::projectId($credentials);
        $accessToken = $projectId ? static::accessToken($credentials) : null;

        if (!$projectId || !$accessToken) {
            return false;
        }

        $endpoint = "https://fcm.googleapis.com/v1/projects/{$projectId}/messages:send";
        $devices = PushToken::where('user_id', $userId)->get();
        $sent = false;

        foreach ($devices as $device) {
            $message = [
                'message' => [
                    'token' => $device->token,
                    'notification' => ['title' => $title, 'body' => $body],
                    'data' => array_map('strval', $data + ['click_action' => 'FLUTTER_NOTIFICATION_CLICK']),
                    'android' => [
                        'priority' => 'high',
                        'notification' => [
                            'sound' => 'default',
                            // Channel created natively by the app (MainActivity.kt)
                            // so notifications carry the Mazaya branding.
                            'channel_id' => 'mazaya_orders',
                        ],
                    ],
                ],
            ];

            try {
                $response = Http::withToken($accessToken)
                    ->timeout(15)
                    ->acceptJson()
                    ->post($endpoint, $message);

                if ($response->successful()) {
                    $sent = true;
                    continue;
                }

                // Stale / uninstalled device — stop pushing to it.
                if ($response->status() === 404 || str_contains($response->body(), 'UNREGISTERED')) {
                    $device->delete();
                    continue;
                }

                Log::warning('[push] FCM send failed', [
                    'user_id' => $userId,
                    'status' => $response->status(),
                    'body' => mb_substr($response->body(), 0, 300),
                ]);
            } catch (\Throwable $e) {
                Log::warning('[push] FCM send error: ' . $e->getMessage());
            }
        }

        return $sent;
    }

    /**
     * Convenience wrapper used when an order moves to a new status.
     */
    public static function sendOrderStatus(?int $userId, string $orderNumber, string $statusLabel, string $extra = '', ?string $statusCode = null, ?int $orderId = null): void
    {
        $title = 'Order ' . $orderNumber . ' • ' . $statusLabel;
        $body = $extra !== '' ? $extra : 'Your order is now ' . $statusLabel . '.';

        static::sendToUser($userId, $title, $body, [
            'type' => 'order_status',
            'order_number' => $orderNumber,
            'status' => $statusLabel,
            'status_code' => (string) $statusCode,
            // Lets the app open that order's tracking screen when tapped.
            'order_id' => (string) $orderId,
        ]);

        app(NotificationRecorder::class)->record(
            $userId,
            'order_status',
            NotificationRecorder::CHANNEL_PUSH,
            $body,
            $title,
            ['order_number' => $orderNumber, 'status' => $statusLabel],
            static::configured() ? 'sent' : 'skipped'
        );
        // The app's in-app notification feed (top-bar bell). This does not
        // depend on FCM, so order updates still reach the customer even while
        // push credentials are not configured yet.
        app(NotificationRecorder::class)->record(
            $userId,
            'order_update',
            NotificationRecorder::CHANNEL_IN_APP,
            $body,
            $title,
            ['order_number' => $orderNumber, 'status' => $statusLabel, 'status_code' => $statusCode, 'order_id' => $orderId],
            'sent'
        );
    }
}
