<?php

namespace App\Providers;

use Illuminate\Routing\Route;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public const HOME = '/sandbox';
    
    public function boot(): void
    {
        $this->routes(function(){
            Route::middleware('web')->group(base_path('route/web.php'));
        });
    }
}
