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
        // Mengatur locale Carbon ke Bahasa Indonesia
        \Carbon\Carbon::setLocale('id');
        config(['app.locale' => 'id']);
        date_default_timezone_set('Asia/Jakarta');
    }
}
