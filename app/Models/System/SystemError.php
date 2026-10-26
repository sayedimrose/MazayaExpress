<?php

namespace App\Models\System;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SystemError extends SystemModel
{
    protected $table = 'system_errors';

    public $timestamps = false;

    protected $fillable = [
        'company_id', 'user_id', 'level', 'message', 'stack_trace',
        'file', 'line', 'code', 'url', 'request_data',
    ];

    protected function casts(): array
    {
        return [
            'request_data' => 'json',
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
}
