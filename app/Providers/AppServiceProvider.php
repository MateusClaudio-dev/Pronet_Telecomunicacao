<?php

namespace App\Providers;


use Illuminate\pagination\Paginator;
use Illuminate\Support\facades\Schema;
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
        //
        Schema::defaultStringLength('191');

        // Indic
        Paginator::useBootstrapFive();
    }
}
