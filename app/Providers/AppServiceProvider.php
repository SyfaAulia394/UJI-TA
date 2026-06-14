<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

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
     * Di sini kita atur konfigurasi login lab agar bebas dari pembatasan lokal.
     */
    public function boot(): void
    {
        // Membuat Rate Limiter bernama 'login' menjadi tidak terbatas (Unlimited)
        // Ini memastikan Laravel lokal tidak akan memblokir simulasi serangan HTTP Flood / DDoS kamu
        RateLimiter::for('login', function (Request $request) {
            return Limit::none(); // Limit::none() artinya TIDAK ADA BATASAN REQUEST
        });
    }
}