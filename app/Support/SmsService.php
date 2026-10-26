<?php

namespace App\Support;

use Illuminate\Support\Facades\Http;

class SmsService
{
    public static function normalizeForGateway(string $number): string
    {
        $cleaned = preg_replace('/[^0-9]/', '', $number);
        if (str_starts_with($cleaned, '966')) {
            return $cleaned;
        }
        return '966' . ltrim($cleaned, '0');
    }

    public function send(string $number, string $message): array
    {
        $payload = [
            'userName' => (string) config('services.msgat.username'),
            'userSender' => (string) config('services.msgat.sender'),
            'apiKey' => (string) config('services.msgat.api_key'),
            'numbers' => static::normalizeForGateway($number),
            'lang' => 'En',
            'msg' => $message,
            'msgEncoding' => 'UTF8',
            'reqBulkId' => false,
            'reqFilter' => false,
        ];

        try {
            $response = Http::timeout(15)->asJson()->post((string) config('services.msgat.base_url'), $payload);
            $body = $response->json() ?? [];

            return [
                'success' => (string) ($body['code'] ?? '0') === '1',
                'code' => $body['code'] ?? null,
                'message' => $body['message'] ?? ($response->ok() ? 'Sent' : 'HTTP ' . $response->status()),
            ];
        } catch (\Throwable $e) {
            return [
                'success' => false,
                'code' => null,
                'message' => $e->getMessage(),
            ];
        }
    }
}