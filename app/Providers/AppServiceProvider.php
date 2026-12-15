<?php

namespace App\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {

    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Blade::component('public.components.header', 'public-header');
        Blade::component('public.components.body', 'public-body');
        Blade::component('public.components.footer', 'public-footer');
        Blade::component('public.components.konsultasi', 'public-konsultasi');
        Blade::component('public.components.hasil', 'public-hasil');
        Blade::component('auth.components.header', 'auth-header');
        Blade::component('auth.components.login', 'auth-body');
        Blade::component('auth.components.footer', 'auth-footer');
        Blade::component('private.components.header', 'private-header');
        Blade::component('private.components.sidebar', 'private-sidebar');
        Blade::component('private.components.dashboard', 'private-dashboard');
        Blade::component('private.components.footer', 'private-footer');
    }
}
