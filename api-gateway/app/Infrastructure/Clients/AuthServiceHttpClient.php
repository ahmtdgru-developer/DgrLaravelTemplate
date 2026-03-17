<?php

namespace App\Infrastructure\Clients;

use App\Application\Gateway\Contracts\AuthServiceClientInterface;
use App\Application\Gateway\Contracts\InterServiceAuthProviderInterface;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;

final class AuthServiceHttpClient implements AuthServiceClientInterface
{
    public function __construct(
        private readonly InterServiceAuthProviderInterface $interServiceAuthProvider,
    ) {
    }

    public function forward(string $method, string $path, array $payload = [], array $query = [], ?string $userToken = null): array
    {
        $request = $this->baseRequest()
            ->withHeaders([
                'X-Service-Token' => $this->interServiceAuthProvider->getToken(),
                'Accept' => 'application/json',
            ]);

        if ($userToken !== null) {
            $request = $request->withToken($userToken);
        }

        $response = $request->send($method, $path, [
            'json' => $payload,
            'query' => $query,
        ]);

        return [
            'status' => $response->status(),
            'body' => $response->json() ?? [],
        ];
    }

    public function introspect(string $userToken): array
    {
        $response = $this->baseRequest()
            ->withHeaders([
                'X-Service-Token' => $this->interServiceAuthProvider->getToken(),
                'Accept' => 'application/json',
            ])
            ->post('/api/internal/auth/introspect', [
                'access_token' => $userToken,
            ]);

        return $response->json() ?? ['active' => false, 'user' => null];
    }

    public function requestInterServiceToken(): array
    {
        $response = $this->baseRequest()->post('/api/internal/service-token', [
            'client_id' => config('services.auth_service.client_id'),
            'client_secret' => config('services.auth_service.client_secret'),
            'subject' => 'api-gateway',
        ]);

        return $response->throw()->json();
    }

    private function baseRequest(): PendingRequest
    {
        return Http::baseUrl((string) config('services.auth_service.base_url'))
            ->timeout((int) config('services.auth_service.timeout'))
            ->acceptJson();
    }
}
