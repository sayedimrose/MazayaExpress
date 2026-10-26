<?php

namespace App\Models\System;

use Illuminate\Database\Eloquent\Relations\HasMany;

class ScheduledTask extends SystemModel
{
    protected $table = 'scheduled_tasks';

    protected $fillable = [
        'name', 'command', 'description', 'frequency', 'cron_expression',
        'is_active', 'last_run_at', 'last_status',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'last_run_at' => 'datetime',
        ];
    }

    public function logs(): HasMany
    {
        return $this->hasMany(TaskLog::class, 'scheduled_task_id');
    }
}
