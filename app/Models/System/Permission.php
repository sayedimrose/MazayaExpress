<?php

namespace App\Models\System;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Permission extends SystemModel
{
    protected $fillable = [
        'company_id', 'name', 'slug', 'display_name', 'description',
        'module', 'guard_name', 'is_system', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_system' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'role_has_permissions')
            ->withTimestamps();
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'model_has_permissions')
            ->withPivot('model_type');
    }
}
