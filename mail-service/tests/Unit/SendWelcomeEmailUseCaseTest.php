<?php

namespace Tests\Unit;

use App\Application\Mail\DTOs\UserRegisteredEventData;
use App\Application\Mail\UseCases\SendWelcomeEmailUseCase;
use App\Infrastructure\Persistence\Eloquent\Models\OutboundEmailLog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

final class SendWelcomeEmailUseCaseTest extends TestCase
{
    use RefreshDatabase;

    public function test_send_welcome_email_use_case_sends_mail_and_logs_delivery(): void
    {
        Mail::fake();

        $event = new UserRegisteredEventData(
            eventId: '123e4567-e89b-12d3-a456-426614174000',
            version: 1,
            occurredAt: now()->toIso8601String(),
            userId: 9,
            name: 'Jane Doe',
            email: 'jane@example.com',
            verificationUrl: 'http://localhost:8080/api/auth/email/verify/9/hash',
        );

        $useCase = $this->app->make(SendWelcomeEmailUseCase::class);
        $useCase->execute($event);

        Mail::assertSentCount(1);
        $this->assertDatabaseHas('outbound_email_logs', [
            'event_id' => '123e4567-e89b-12d3-a456-426614174000',
            'recipient_email' => 'jane@example.com',
            'status' => 'sent',
        ]);
    }
}
