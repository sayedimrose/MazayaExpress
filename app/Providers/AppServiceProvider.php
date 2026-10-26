<?php

namespace App\Providers;

use App\Models\PersonalAccessToken;
use Illuminate\Support\ServiceProvider;
use Laravel\Sanctum\Sanctum;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Keep API tokens in the default (e-commerce) database, even though the
        // User model itself lives on the `system` connection.
        Sanctum::usePersonalAccessTokenModel(PersonalAccessToken::class);
    }
}
