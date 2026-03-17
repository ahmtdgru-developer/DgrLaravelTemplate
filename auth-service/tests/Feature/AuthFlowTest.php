<?php

namespace Tests\Feature;

use App\Application\Auth\Contracts\IntegrationEventPublisherInterface;
use App\Application\Auth\DTOs\UserRegisteredPayloadData;
use App\Infrastructure\Persistence\Eloquent\Models\UserRecord;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class AuthFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->app->instance(IntegrationEventPublisherInterface::class, new class implements IntegrationEventPublisherInterface
        {
            public function publishUserRegistered(UserRegisteredPayloadData $payload): void
            {
            }
        });
    }

    public function test_successful_registration(): void
    {
        $response = $this->postJson('/api/auth/register', [
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'password' => 'secret123',
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.email', 'jane@example.com');
    }

    public function test_successful_login_logout_and_me_access(): void
    {
        $user = UserRecord::factory()->create([
            'email' => 'john@example.com',
            'password' => bcrypt('secret123'),
        ]);

        $loginResponse = $this->postJson('/api/auth/login', [
            'email' => 'john@example.com',
            'password' => 'secret123',
            'device_name' => 'phpunit',
        ]);

        $token = $loginResponse->json('access_token');

        $loginResponse->assertOk()
            ->assertJsonPath('user.email', 'john@example.com');

        $this->withToken($token)
            ->getJson('/api/auth/me')
            ->assertOk()
            ->assertJsonPath('id', $user->id);

        $this->withToken($token)
            ->postJson('/api/auth/logout')
            ->assertOk();
    }
}
