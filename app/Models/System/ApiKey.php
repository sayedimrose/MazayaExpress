<?php

namespace App\Models\System;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ApiKey extends SystemModel
{
    protected $table = 'api_keys';

    protected $fillable = [
        'company_id', 'name', 'key_hash', 'last_five', 'service',
        'permissions', 'rate_limit', 'allowed_ips', 'is_active',
        'expires_at', 'last_used_at',
    ];

    protected function casts(): array
    {
        return [
            'permissions' => 'json',
            'allowed_ips' => 'json',
            'is_active' => 'boolean',
            'expires_at' => 'datetime',
            'last_used_at' => 'datetime',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }
}
