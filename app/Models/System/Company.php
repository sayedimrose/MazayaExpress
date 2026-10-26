<?php

namespace App\Models\System;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Company extends SystemModel
{
    use SoftDeletes;

    protected $fillable = [
        'name', 'code', 'slug', 'logo', 'domain', 'email', 'phone',
        'address', 'city', 'state', 'country', 'currency_code',
        'timezone', 'locale', 'is_active', 'is_sandbox', 'parent_company_id',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'is_sandbox' => 'boolean',
        ];
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Company::class, 'parent_company_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(Company::class, 'parent_company_id');
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}
