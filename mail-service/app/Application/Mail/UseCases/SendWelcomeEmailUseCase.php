<?php

namespace App\Application\Mail\UseCases;

use App\Application\Mail\Contracts\OutboundEmailLogRepositoryInterface;
use App\Application\Mail\DTOs\UserRegisteredEventData;
use App\Infrastructure\Mail\Mailables\WelcomeEmail;
use Illuminate\Support\Facades\Mail;

final readonly class SendWelcomeEmailUseCase
{
    public function __construct(
        private OutboundEmailLogRepositoryInterface $outboundEmailLogRepository,
    ) {
    }

    public function execute(UserRegisteredEventData $event): void
    {
        Mail::to($event->email)->send(new WelcomeEmail(
            recipientName: $event->name,
            verificationUrl: $event->verificationUrl,
        ));

        $this->outboundEmailLogRepository->create([
            'event_id' => $event->eventId,
            'template' => 'welcome-email',
            'recipient_email' => $event->email,
            'status' => 'sent',
            'meta' => [
                'user_id' => $event->userId,
                'version' => $event->version,
                'verification_url' => $event->verificationUrl,
            ],
        ]);
    }
}
