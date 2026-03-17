<?php

namespace App\Providers;

use App\Application\Gateway\Contracts\AuthServiceClientInterface;
use App\Application\Gateway\Contracts\InterServiceAuthProviderInterface;
use App\Infrastructure\Clients\AuthServiceHttpClient;
use App\Infrastructure\Security\CachedInterServiceAuthProvider;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(AuthServiceClientInterface::class, AuthServiceHttpClient::class);
        $this->app->bind(InterServiceAuthProviderInterface::class, CachedInterServiceAuthProvider::class);
    }

    public function boot(): void
    {
        RateLimiter::for('auth-public', function (Request $request): Limit {
            return Limit::perMinute(20)->by($request->ip());
        });

        RateLimiter::for('auth-protected', function (Request $request): Limit {
            $token = $request->bearerToken() ?: $request->ip();

            return Limit::perMinute(60)->by($token);
        });
    }
}
