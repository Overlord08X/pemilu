<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Laravel 12 memakai default config UTC; ikuti APP_TIMEZONE dari .env.
        config(['app.timezone' => env('APP_TIMEZONE', 'UTC')]);
    }

    public function boot(): void
    {
        date_default_timezone_set(config('app.timezone'));
        Carbon::setLocale(config('app.locale'));

        // Pemilih di kantor/venue sering berbagi satu IP NAT; batasi per kombinasi IP+token
        // sekaligus tetap pasang batas tinggi per IP agar tidak memblokir ratusan pemilih sah.
        RateLimiter::for('voter-login', function (Request $request) {
            $token = strtoupper(trim((string) $request->input('token')));
            $key = $request->ip().'|'.($token !== '' ? $token : 'empty');

            return [
                Limit::perMinute(10)->by($key),
                Limit::perMinute(1000)->by((string) $request->ip()),
            ];
        });
    }
}
