<?php

namespace App\Models\System;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityLog extends SystemModel
{
    protected $table = 'activity_logs';

    protected $fillable = [
        'user_id', 'log_type', 'action', 'description', 'module',
        'reference_type', 'reference_id', 'ip_address', 'user_agent',
        'metadata',
    ];

    protected function casts(): array
    {
        return [
            'metadata' => 'json',
            'created_at' => 'datetime',
        ];
    }

    public const UPDATED_AT = null;

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
