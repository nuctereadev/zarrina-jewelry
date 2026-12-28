<?php

namespace App\Providers;

use App\Support\VercelRuntime;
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
        if (VercelRuntime::isVercel()) {
            $proto = $_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '';
            if ($proto === 'https' || str_starts_with((string) config('app.url'), 'https://')) {
                URL::forceScheme('https');
            }
        }
    }
}
