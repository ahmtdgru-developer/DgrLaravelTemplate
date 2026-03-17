<?php

namespace Tests\Integration;

use App\Application\Mail\DTOs\UserRegisteredEventData;
use App\Application\Mail\UseCases\SendWelcomeEmailUseCase;
use App\Infrastructure\Messaging\UserRegisteredConsumer;
use App\Presentation\Console\Commands\ConsumeUserRegisteredMessagesCommand;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Mockery;
use Tests\TestCase;

final class MailConsumerIntegrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_mail_service_triggers_welcome_email_sending(): void
    {
        Mail::fake();

        $useCase = $this->app->make(SendWelcomeEmailUseCase::class);
        $useCase->execute(new UserRegisteredEventData(
            eventId: '123e4567-e89b-12d3-a456-426614174001',
            version: 1,
            occurredAt: now()->toIso8601String(),
            userId: 1,
            name: 'Jane Doe',
            email: 'jane@example.com',
            verificationUrl: 'http://localhost/verify',
        ));

        Mail::assertSentCount(1);
    }

    public function test_consume_command_invokes_consumer_flow(): void
    {
        $mock = Mockery::mock(UserRegisteredConsumer::class);
        $mock->shouldReceive('consumeOnce')->once();
        $this->app->instance(UserRegisteredConsumer::class, $mock);

        $this->artisan('app:consume-user-registered')->assertSuccessful();
    }
}
