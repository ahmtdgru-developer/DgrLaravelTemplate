<?php

namespace Tests\Integration;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

final class GatewayIntegrationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Cache::flush();
    }

    public function test_gateway_forwards_register_requests_to_auth_service(): void
    {
        Http::fake([
            'http://auth-service:8000/api/internal/service-token' => Http::response(['access_token' => 'service-token']),
            'http://auth-service:8000/api/auth/register' => Http::response(['data' => ['id' => 42]], 201),
        ]);

        $this->postJson('/api/auth/register', [
            'name' => 'Jane',
            'email' => 'jane@example.com',
            'password' => 'secret123',
        ])->assertCreated();

        Http::assertSent(fn ($request) => $request->url() === 'http://auth-service:8000/api/auth/register');
    }

    public function test_gateway_validates_user_token_before_forwarding_protected_requests(): void
    {
        Http::fake([
            'http://auth-service:8000/api/internal/service-token' => Http::response(['access_token' => 'service-token']),
            'http://auth-service:8000/api/internal/auth/introspect' => Http::response([
                'active' => true,
                'user' => ['id' => 99, 'email' => 'jane@example.com'],
            ]),
            'http://auth-service:8000/api/auth/me' => Http::response([
                'data' => ['id' => 99, 'email' => 'jane@example.com'],
            ]),
        ]);

        $this->withToken('user-token')
            ->getJson('/api/auth/me')
            ->assertOk()
            ->assertJsonPath('data.id', 99);

        Http::assertSent(fn ($request) => $request->url() === 'http://auth-service:8000/api/internal/auth/introspect');
    }
}
