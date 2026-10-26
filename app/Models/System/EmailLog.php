<?php

namespace App\Models\System;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmailLog extends SystemModel
{
    protected $table = 'email_logs';

    protected $fillable = [
        'company_id', 'from_email', 'to_email', 'subject', 'body_preview',
        'template_key', 'status', 'error_message', 'opens_count', 'sent_at',
    ];

    protected function casts(): array
    {
        return [
            'opens_count' => 'integer',
            'sent_at' => 'datetime',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }
}
