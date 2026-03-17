<?php

namespace App\Infrastructure\Security;

use App\Application\Gateway\Contracts\InterServiceAuthProviderInterface;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

final readonly class CachedInterServiceAuthProvider implements InterServiceAuthProviderInterface
{
    public function getToken(): string
    {
        $cacheKey = (string) config('services.auth_service.token_cache_key');

        return Cache::remember($cacheKey, 90, function (): string {
            $token = Http::baseUrl((string) config('services.auth_service.base_url'))
                ->acceptJson()
                ->timeout((int) config('services.auth_service.timeout'))
                ->post('/api/internal/service-token', [
                    'client_id' => config('services.auth_service.client_id'),
                    'client_secret' => config('services.auth_service.client_secret'),
                    'subject' => 'api-gateway',
                ])
                ->throw()
                ->json();

            return $token['access_token'];
        });
    }
}
