<?php

namespace App\Models\System;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class UserAddress extends SystemModel
{
    use SoftDeletes;

    protected $fillable = [
        'user_id', 'type', 'label', 'address_line1', 'address_line2',
        'city', 'state', 'postal_code', 'country', 'latitude',
        'longitude', 'is_default', 'house_apt', 'room_office', 'landmark',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'is_default' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
