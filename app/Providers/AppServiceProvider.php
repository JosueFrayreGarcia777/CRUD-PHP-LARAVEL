<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Interfaces\PasarelaPagoInterfaz;
use App\Services\PayPalService;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(PasarelaPagoInterfaz::class,PayPalService::class);

    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
