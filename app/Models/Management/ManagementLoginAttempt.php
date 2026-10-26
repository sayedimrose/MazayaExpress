<?php

namespace App\Models\Management;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ManagementLoginAttempt extends Model
{
    protected $connection = 'mysql';

    protected $table = 'management_login_attempts';

    protected $fillable = ['user_id', 'username', 'status', 'failure_reason', 'ip_address', 'user_agent'];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(ManagementUser::class, 'user_id');
    }
}
