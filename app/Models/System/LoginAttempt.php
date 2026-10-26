<?php

namespace App\Models\System;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LoginAttempt extends SystemModel
{
    protected $table = 'login_attempts';

    protected $fillable = [
        'company_id', 'user_id', 'email', 'ip_address', 'user_agent',
        'device_fingerprint', 'attempt_type', 'status', 'failure_reason',
        'location_city',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];

    }
    public const UPDATED_AT = null;

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
