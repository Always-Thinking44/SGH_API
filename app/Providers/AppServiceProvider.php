<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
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
        RateLimiter::for('login', function (Request $request) {
            $utilizador = strtolower((string) $request->input('nomeUtilizador', ''));

            return Limit::perMinute(5)
                ->by($utilizador.'|'.$request->ip())
                ->response(function () {
                    return response()->json([
                        'message' => 'Demasiadas tentativas de início de sessão. Tenta novamente dentro de 1 minuto.',
                    ], 429);
                });
        });
    }
}
