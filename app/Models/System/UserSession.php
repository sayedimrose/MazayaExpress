<?php

namespace App\Models\System;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserSession extends SystemModel
{
    protected $fillable = [
        'user_id', 'company_id', 'device_id', 'session_token_hash',
        'ip_address', 'user_agent', 'location_city', 'is_active',
        'login_at', 'last_activity_at', 'expires_at', 'logout_at',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'login_at' => 'datetime',
            'last_activity_at' => 'datetime',
            'expires_at' => 'datetime',
            'logout_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function device(): BelongsTo
    {
        return $this->belongsTo(UserDevice::class, 'device_id');
    }
}
