<?php

namespace App\Models\System;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BackupLog extends SystemModel
{
    protected $table = 'backup_logs';

    protected $fillable = [
        'company_id', 'database_name', 'file_name', 'file_size',
        'file_path', 'checksum', 'status', 'type',
        'started_at', 'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'file_size' => 'integer',
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }
}
