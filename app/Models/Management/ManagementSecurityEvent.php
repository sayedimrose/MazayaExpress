<?php

namespace App\Models\Management;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ManagementSecurityEvent extends Model
{
    protected $connection = 'mysql';

    protected $table = 'management_security_events';

    protected $fillable = ['user_id', 'event_type', 'severity', 'description', 'ip_address', 'user_agent', 'metadata', 'is_resolved', 'resolved_at'];

    protected function casts(): array
    {
        return [
            'metadata' => 'json',
            'is_resolved' => 'boolean',
            'resolved_at' => 'datetime',
            'created_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(ManagementUser::class, 'user_id');
    }
}
