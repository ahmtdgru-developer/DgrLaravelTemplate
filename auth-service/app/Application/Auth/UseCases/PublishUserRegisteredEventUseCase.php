<?php

namespace App\Application\Auth\UseCases;

use App\Application\Auth\Contracts\IntegrationEventPublisherInterface;
use App\Application\Auth\DTOs\UserRegisteredPayloadData;
use App\Domain\Auth\Events\UserRegisteredDomainEvent;
use Illuminate\Support\Str;

final readonly class PublishUserRegisteredEventUseCase
{
    public function __construct(
        private IntegrationEventPublisherInterface $integrationEventPublisher,
    ) {
    }

    public function execute(UserRegisteredDomainEvent $event, string $verificationUrl): UserRegisteredPayloadData
    {
        $payload = new UserRegisteredPayloadData(
            eventId: (string) Str::uuid(),
            eventName: 'user.registered',
            version: 1,
            occurredAt: now()->toIso8601String(),
            userId: $event->userId,
            name: $event->name,
            email: $event->email,
            verificationUrl: $verificationUrl,
        );

        $this->integrationEventPublisher->publishUserRegistered($payload);

        return $payload;
    }
}
