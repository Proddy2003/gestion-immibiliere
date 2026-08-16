<?php

namespace App\Providers;

use Illuminate\Auth\Events\Login;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Event;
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
        // L'app utilise Bootstrap 5 (CDN), pas Tailwind : les classes
        // Tailwind par défaut de la pagination ne sont pas stylées.
        Paginator::useBootstrapFive();

        Event::listen(function (Login $event) {
            $event->user->forceFill(['last_login_at' => now()])->save();
        });
    }
}
