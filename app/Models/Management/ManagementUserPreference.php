<?php

namespace App\Models\Management;

use Illuminate\Database\Eloquent\Model;

class ManagementUserPreference extends Model
{
    protected $connection = 'mysql';

    protected $fillable = ['user_id', 'preferences'];

    protected function casts(): array
    {
        return [
            'preferences' => 'array',
        ];
    }

    public function user()
    {
        return $this->belongsTo(ManagementUser::class, 'user_id');
    }
}
