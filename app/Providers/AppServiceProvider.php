<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Blade;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Http\Request;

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
        Schema::defaultStringLength(191);

        Blade::if('admin', fn () => auth()->check() && auth()->user()->role === 'admin');
        Blade::if('user', fn () => auth()->check() && auth()->user()->role === 'user');

        RateLimiter::for('api-limit', function (Request $request) {
            return Limit::perMinute(3)->by(
                $request->input('api_id') ?: $request->ip()
            );
        });

    }
}
