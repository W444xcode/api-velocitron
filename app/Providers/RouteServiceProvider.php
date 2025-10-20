<?php

namespace App\Providers;

use Illuminate\{
    Cache\RateLimiting\Limit,
    Foundation\Support\Providers\RouteServiceProvider as ServiceProvider,
    Http\Request,
    Support\Facades\RateLimiter,
    Support\Facades\Route
};

class RouteServiceProvider extends ServiceProvider
{
    public const HOME = '/home';

    public function boot(): void
    {
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });
        
        $this->configureRateLimiting();
        $this->routes(function () {
            Route::middleware('api')
                ->prefix('api')
                ->group(base_path('routes/api.php'));
        });
    }

    protected function configureRateLimiting(): void
    {
        RateLimiter::for('register', function (Request $request) {
            return Limit::perHour(5)->by($request->ip()); 
        });
        RateLimiter::for('registerAgent', function (Request $request) {
            return Limit::perHour(5)->by($request->ip()); 
        });
    }
}
