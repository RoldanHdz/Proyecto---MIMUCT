<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use App\Models\User;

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
        //Define un Gate (regla de autorización) global llamado 'isAdmin'.
        // Uso de directivas @can('isAdmin') en las vistas Blade para panel Administrativo.
        Gate::define('isAdmin', function (User $user) {
            return $user->rol === 'Director';
        });

        // 2. Configura el paginador de Laravel para que utilice
        // las clases de CSS de Tailwind por defecto.
        Paginator::useTailwind();
    }
}