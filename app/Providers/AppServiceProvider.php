<?php

namespace App\Providers;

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
        \Illuminate\Support\Facades\Gate::define('admin', fn ($u) => $u->role === 'admin');
        \Illuminate\Support\Facades\Gate::define('kelola', fn ($u) => in_array($u->role, ['admin', 'petugas']));
    }
}
