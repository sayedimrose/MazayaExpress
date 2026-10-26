<?php

namespace App\Models\System;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmailTemplate extends SystemModel
{
    protected $table = 'email_templates';

    protected $fillable = [
        'company_id', 'template_key', 'name', 'subject', 'body_html',
        'body_text', 'variables', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'variables' => 'json',
            'is_active' => 'boolean',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }
}
