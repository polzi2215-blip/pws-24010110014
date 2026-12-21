<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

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
        // Hanya Admin yang boleh mengelola Province
        Gate::define(
            'manage-provinces',
            fn (User $user) => $user->isAdmin()
        );

        // Admin dan Operator boleh mengelola City dan District
        Gate::define(
            'manage-regions',
            fn (User $user) => $user->isAdmin() || $user->isOperator()
        );

        // Hanya Admin yang boleh melakukan Restore
        Gate::define(
            'restore-regions',
            fn (User $user) => $user->isAdmin()
        );
    }
}