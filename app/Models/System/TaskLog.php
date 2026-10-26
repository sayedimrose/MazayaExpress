<?php

namespace App\Models\System;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TaskLog extends SystemModel
{
    protected $table = 'task_logs';

    protected $fillable = [
        'scheduled_task_id', 'status', 'started_at', 'finished_at',
        'duration_ms', 'memory_peak', 'output', 'error_message',
    ];

    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'finished_at' => 'datetime',
            'duration_ms' => 'integer',
            'memory_peak' => 'integer',
        ];
    }

    public function task(): BelongsTo
    {
        return $this->belongsTo(ScheduledTask::class, 'scheduled_task_id');
    }
}
