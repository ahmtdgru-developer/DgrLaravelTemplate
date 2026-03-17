<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

final class GatewayAuthEndpointsTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Cache::flush();
    }

    public function test_successful_registration(): void
    {
        Http::fake([
            'http://auth-service:8000/api/internal/service-token' => Http::response([
                'access_token' => 'service-token',
            ]),
            'http://auth-service:8000/api/auth/register' => Http::response([
                'data' => ['id' => 1, 'email' => 'jane@example.com'],
                'message' => 'User registered successfully.',
            ], 201),
        ]);

        $this->postJson('/api/auth/register', [
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'password' => 'secret123',
        ])->assertCreated()->assertJsonPath('data.email', 'jane@example.com');
    }

    public function test_successful_login(): void
    {
        Http::fake([
            'http://auth-service:8000/api/internal/service-token' => Http::response(['access_token' => 'service-token']),
            'http://auth-service:8000/api/auth/login' => Http::response([
                'access_token' => 'user-token',
                'token_type' => 'Bearer',
                'user' => ['id' => 1, 'email' => 'john@example.com'],
            ]),
        ]);

        $this->postJson('/api/auth/login', [
            'email' => 'john@example.com',
            'password' => 'secret123',
        ])->assertOk()->assertJsonPath('access_token', 'user-token');
    }

    public function test_successful_logout_and_me_access(): void
    {
        Http::fake([
            'http://auth-service:8000/api/internal/service-token' => Http::response(['access_token' => 'service-token']),
            'http://auth-service:8000/api/internal/auth/introspect' => Http::sequence()
                ->push(['active' => true, 'user' => ['id' => 1, 'email' => 'john@example.com']])
                ->push(['active' => true, 'user' => ['id' => 1, 'email' => 'john@example.com']]),
            'http://auth-service:8000/api/auth/me' => Http::response([
                'data' => ['id' => 1, 'email' => 'john@example.com'],
            ]),
            'http://auth-service:8000/api/auth/logout' => Http::response([
                'message' => 'Current token revoked successfully.',
            ]),
        ]);

        $this->withToken('user-token')
            ->getJson('/api/auth/me')
            ->assertOk()
            ->assertJsonPath('data.email', 'john@example.com');

        $this->withToken('user-token')
            ->postJson('/api/auth/logout')
            ->assertOk();
    }

    public function test_rate_limiting_behavior(): void
    {
        Http::fake([
            'http://auth-service:8000/api/internal/service-token' => Http::response(['access_token' => 'service-token']),
            'http://auth-service:8000/api/auth/login' => Http::response(['message' => 'ok']),
        ]);

        for ($i = 0; $i < 20; $i++) {
            $this->postJson('/api/auth/login', [
                'email' => 'john@example.com',
                'password' => 'secret123',
            ])->assertOk();
        }

        $this->postJson('/api/auth/login', [
            'email' => 'john@example.com',
            'password' => 'secret123',
        ])->assertStatus(429);
    }
}
