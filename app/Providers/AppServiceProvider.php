<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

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
        View::composer('partials.patient-topbar', function ($view) {
            $user = auth()->user();
            $view->with([
                'notifications' => $user ? $user->appNotifications()->latest()->limit(10)->get() : collect(),
                'unreadNotifications' => $user ? $user->appNotifications()->whereNull('read_at')->count() : 0,
            ]);
        });
    }
}
