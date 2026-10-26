<?php

namespace App\Models;

use Laravel\Sanctum\PersonalAccessToken as SanctumPersonalAccessToken;

/**
 * `personal_access_tokens` lives in the default (e-commerce) database, but the
 * authenticatable User sits on the `system` connection. Eloquent would otherwise
 * inherit the parent's connection for this morphMany and query the wrong database,
 * so this model is pinned to the application default connection.
 */
class PersonalAccessToken extends SanctumPersonalAccessToken
{
    public function getConnectionName()
    {
        return config('database.default');
    }
}
