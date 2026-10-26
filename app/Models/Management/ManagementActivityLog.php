<?php

namespace App\Models\Management;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ManagementActivityLog extends Model
{
    protected $connection = 'mysql';

    protected $table = 'management_activity_log';

    protected $fillable = ['user_id', 'action', 'module', 'log_type', 'description', 'ip_address', 'user_agent', 'metadata'];

    protected function casts(): array
    {
        return [
            'metadata' => 'json',
            'created_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(ManagementUser::class, 'user_id');
    }
}
