<?php

namespace App\Models\System;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SecurityEvent extends SystemModel
{
    protected $table = 'security_events';

    protected $fillable = [
        'company_id', 'user_id', 'event_type', 'severity', 'description',
        'ip_address', 'user_agent', 'location', 'metadata',
        'is_resolved', 'resolved_by', 'resolved_at',
    ];

    protected function casts(): array
    {
        return [
            'metadata' => 'json',
            'is_resolved' => 'boolean',
            'resolved_at' => 'datetime',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function resolver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'resolved_by');
    }
}
