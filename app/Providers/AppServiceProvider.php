<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        RateLimiter::for('mutations', function (Request $request) {
            $key = $request->user()?->id ? 'user:' . $request->user()->id : 'ip:' . $request->ip();

            return Limit::perMinute(30)->by($key)->response(function () {
                return back()->with('error', 'Terlalu banyak permintaan. Coba lagi dalam 1 menit.');
            });
        });

        RateLimiter::for('cart', function (Request $request) {
            $key = $request->session()->getId() ?: $request->ip();

            return Limit::perMinute(60)->by($key)->response(function () {
                return back()->with('error', 'Aksi keranjang terlalu cepat. Tunggu sebentar.');
            });
        });
    }
}