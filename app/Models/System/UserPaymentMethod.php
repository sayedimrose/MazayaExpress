<?php

namespace App\Models\System;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class UserPaymentMethod extends SystemModel
{
    use SoftDeletes;

    protected $fillable = [
        'user_id', 'brand', 'masked_number', 'expiry', 'is_default',
    ];

    protected function casts(): array
    {
        return [
            'is_default' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
