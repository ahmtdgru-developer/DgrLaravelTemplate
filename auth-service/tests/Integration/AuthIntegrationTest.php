<?php

namespace Tests\Integration;

use App\Application\Auth\Contracts\IntegrationEventPublisherInterface;
use App\Application\Auth\Contracts\InterServiceTokenManagerInterface;
use App\Application\Auth\DTOs\UserRegisteredPayloadData;
use App\Infrastructure\Persistence\Eloquent\Models\UserRecord;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class AuthIntegrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_register_publishes_event_payload(): void
    {
        $publisher = new class implements IntegrationEventPublisherInterface
        {
            public ?UserRegisteredPayloadData $payload = null;

            public function publishUserRegistered(UserRegisteredPayloadData $payload): void
            {
                $this->payload = $payload;
            }
        };

        $this->app->instance(IntegrationEventPublisherInterface::class, $publisher);

        $this->postJson('/api/auth/register', [
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'password' => 'secret123',
        ])->assertCreated();

        $this->assertSame('user.registered', $publisher->payload?->eventName);
        $this->assertSame('jane@example.com', $publisher->payload?->email);
    }

    public function test_inter_service_token_validation_works(): void
    {
        $manager = $this->app->make(InterServiceTokenManagerInterface::class);
        $token = $manager->issue('api-gateway', 'api-gateway');

        $this->postJson('/api/internal/auth/introspect', [
            'access_token' => 'missing',
        ], [
            'X-Service-Token' => $token,
        ])->assertOk()->assertJson(['active' => false]);
    }

    public function test_introspection_works_for_sanctum_token(): void
    {
        $user = UserRecord::factory()->create();
        $token = $user->createToken('phpunit')->plainTextToken;
        $serviceToken = $this->app->make(InterServiceTokenManagerInterface::class)->issue('api-gateway', 'api-gateway');

        $this->postJson('/api/internal/auth/introspect', [
            'access_token' => $token,
        ], [
            'X-Service-Token' => $serviceToken,
        ])->assertOk()->assertJsonPath('active', true);
    }
}
