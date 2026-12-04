<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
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
        Paginator::defaultView('components.simas.pagination');
        Paginator::defaultSimpleView('components.simas.pagination');
        RateLimiter::for('login', function (Request $request): Limit {
            $identity = strtolower(trim((string) $request->input('identity', '')));

            return Limit::perMinute(5)
                ->by($identity.'|'.$request->ip())
                ->response(function () {
                    return back()
                        ->withInput()
                        ->withErrors(['identity' => 'Terlalu banyak percobaan login. Silakan tunggu 1 menit.']);
                });
        });

        RateLimiter::for('password-reset', function (Request $request): Limit {
            return Limit::perMinute(5)->by((string) $request->ip());
        });

        RateLimiter::for('public-report', function (Request $request): Limit {
            return Limit::perMinute(10)
                ->by((string) ($request->user()?->id ?: $request->ip()))
                ->response(function () {
                    return back()
                        ->withInput()
                        ->withErrors(['title' => 'Pengiriman laporan terlalu cepat. Tunggu 1 menit lalu coba lagi.']);
                });
        });

        RateLimiter::for('scan-lookup', function (Request $request): Limit {
            $key = $request->user()?->id
                ? 'user:'.$request->user()->id
                : 'ip:'.$request->ip();

            return Limit::perMinute(60)
                ->by($key)
                ->response(function () {
                    return response()->json([
                        'found' => false,
                        'message' => 'Terlalu sering memindai QR. Mohon tunggu beberapa detik sebelum memindai QR berikutnya.',
                    ], 429);
                });
        });

        RateLimiter::for('heavy-export', function (Request $request): Limit {
            return Limit::perMinute(15)->by((string) ($request->user()?->id ?: $request->ip()));
        });
    }
}
