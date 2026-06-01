<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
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
        // Railway: paksa HTTPS jika domain publik tersedia
        if ($domain = env('RAILWAY_PUBLIC_DOMAIN')) {
            URL::forceRootUrl('https://'.$domain);
        }
    }
}
