<?php

namespace App\Models\System;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IpWhitelist extends SystemModel
{
    protected $table = 'ip_whitelist';

    protected $fillable = [
        'company_id', 'ip_address', 'cidr_range', 'description',
        'purpose', 'is_active',
    ];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }
}
