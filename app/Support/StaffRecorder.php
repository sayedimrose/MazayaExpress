<?php

namespace App\Support;

use App\Models\Management\ManagementActivityLog;
use App\Models\Management\ManagementLoginAttempt;
use App\Models\Management\ManagementSecurityEvent;
use Illuminate\Http\Request;

class StaffRecorder
{
    public const TYPE_MANAGEMENT = 'management';

    public function __construct(private Request $request)
    {
    }

    public function activity(
        string $userType,
        ?int $userId,
        string $action,
        string $description,
        string $module = 'auth',
        string $logType = 'info',
        array $metadata = [],
        ?string $subjectType = null,
        ?int $subjectId = null,
        ?string $ip = null,
        ?string $ua = null,
    ): void {
        try {
            $payload = [
                'user_id' => $userId,
                'action' => $action,
                'description' => $description,
                'module' => $module,
                'log_type' => $logType,
                'ip_address' => $ip ?? $this->request->ip(),
                'user_agent' => $ua ?? $this->request->userAgent(),
                'metadata' => $metadata ?: null,
            ];

            if ($userType === self::TYPE_MANAGEMENT) {
                ManagementActivityLog::create($payload);
            }
        } catch (\Throwable) {
        }
    }

    public function loginAttempt(
        string $userType,
        ?int $userId,
        string $identifier,
        string $status,
        ?string $failureReason = null,
        ?string $ip = null,
        ?string $ua = null,
    ): void {
        try {
            $payload = [
                'user_id' => $userId,
                'status' => $status,
                'failure_reason' => $failureReason,
                'ip_address' => $ip ?? $this->request->ip(),
                'user_agent' => $ua ?? $this->request->userAgent(),
            ];

            ManagementLoginAttempt::create(['username' => $identifier] + $payload);
        } catch (\Throwable) {
        }
    }

    public function security(
        string $userType,
        ?int $userId,
        string $eventType,
        string $description,
        string $severity = 'medium',
        array $metadata = [],
        ?string $ip = null,
        ?string $ua = null,
    ): void {
        try {
            $payload = [
                'user_id' => $userId,
                'event_type' => $eventType,
                'severity' => $severity,
                'description' => $description,
                'ip_address' => $ip ?? $this->request->ip(),
                'user_agent' => $ua ?? $this->request->userAgent(),
                'metadata' => $metadata ?: null,
            ];

            ManagementSecurityEvent::create($payload);
        } catch (\Throwable) {
        }
    }
}
