<?php

namespace App\Models\System;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Setting extends SystemModel
{
    protected $fillable = [
        'company_id', 'group', 'key', 'value', 'type',
        'description', 'is_encrypted', 'is_public',
    ];

    protected function casts(): array
    {
        return [
            'is_encrypted' => 'boolean',
            'is_public' => 'boolean',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }
}
