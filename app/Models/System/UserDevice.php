<?php

namespace App\Models\System;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class UserDevice extends SystemModel
{
    protected $fillable = [
        'user_id', 'device_name', 'device_type', 'device_os', 'os_version',
        'browser', 'browser_version', 'ip_address', 'mac_address',
        'fingerprint', 'is_trusted', 'last_used_at',
    ];

    protected function casts(): array
    {
        return [
            'is_trusted' => 'boolean',
            'last_used_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function sessions(): HasMany
    {
        return $this->hasMany(UserSession::class, 'device_id');
    }
}
