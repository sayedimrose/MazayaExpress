<?php

namespace App\Models\System;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuditLog extends SystemModel
{
    protected $fillable = [
        'company_id', 'user_id', 'session_id', 'ip_address', 'user_agent',
        'device_id', 'event_type', 'table_name', 'record_id', 'field_name',
        'old_value', 'new_value', 'change_summary', 'request_method',
        'request_url', 'request_payload', 'response_status_code',
        'duration_ms', 'location_city', 'location_country', 'is_anonymous',
    ];

    protected function casts(): array
    {
        return [
            'is_anonymous' => 'boolean',
            'created_at' => 'datetime',
        ];
    }

    public const UPDATED_AT = null;

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }
}
