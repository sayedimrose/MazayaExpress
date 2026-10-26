<?php

namespace App\Support;

use App\Models\System\ActivityLog;
use App\Models\System\AuditLog;
use App\Models\System\SecurityEvent;
use Illuminate\Http\Request;

class ActivityRecorder
{
    public function __construct(private Request $request)
    {
    }

    public function activity(
        ?int $userId,
        string $action,
        string $description,
        string $module = 'auth',
        string $logType = 'info',
        array $metadata = [],
        ?string $ip = null,
        ?string $ua = null,
        ?string $referenceType = null,
        ?string $referenceId = null,
    ): ActivityLog {
        return ActivityLog::create([
            'user_id' => $userId,
            'log_type' => $logType,
            'action' => $action,
            'description' => $description,
            'module' => $module,
            'reference_type' => $referenceType,
            'reference_id' => $referenceId,
            'ip_address' => $ip ?? $this->request->ip(),
            'user_agent' => $ua ?? $this->request->userAgent(),
            'metadata' => $metadata ?: null,
        ]);
    }

    public function security(
        int $userId,
        string $eventType,
        string $description,
        string $severity = 'medium',
        array $metadata = [],
        ?string $ip = null,
        ?string $ua = null,
    ): SecurityEvent {
        return SecurityEvent::create([
            'company_id' => 1,
            'user_id' => $userId,
            'event_type' => $eventType,
            'severity' => $severity,
            'description' => $description,
            'ip_address' => $ip ?? $this->request->ip(),
            'user_agent' => $ua ?? $this->request->userAgent(),
            'metadata' => $metadata ?: null,
        ]);
    }

    public function auditChange(
        int $userId,
        string $tableName,
        int|string $recordId,
        ?string $fieldName,
        mixed $oldValue,
        mixed $newValue,
        string $changeSummary = '',
        array $options = [],
    ): AuditLog {
        $normalize = fn ($value) => is_scalar($value) || is_null($value)
            ? $value
            : json_encode($value);

        return AuditLog::create([
            'company_id' => 1,
            'user_id' => $userId,
            'ip_address' => $this->request->ip(),
            'user_agent' => $this->request->userAgent(),
            'event_type' => $options['event_type'] ?? 'updated',
            'table_name' => $tableName,
            'record_id' => (string) $recordId,
            'field_name' => $fieldName,
            'old_value' => $normalize($oldValue),
            'new_value' => $normalize($newValue),
            'change_summary' => $changeSummary,
            'request_method' => $options['request_method'] ?? $this->request->method(),
            'request_url' => $this->request->fullUrl(),
            'is_anonymous' => false,
        ]);
    }
}
