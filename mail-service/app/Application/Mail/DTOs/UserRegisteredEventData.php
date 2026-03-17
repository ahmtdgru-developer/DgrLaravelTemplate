<?php

namespace App\Application\Mail\DTOs;

final readonly class UserRegisteredEventData
{
    public function __construct(
        public string $eventId,
        public int $version,
        public string $occurredAt,
        public int $userId,
        public string $name,
        public string $email,
        public string $verificationUrl,
    ) {
    }

    public static function fromArray(array $payload): self
    {
        return new self(
            eventId: $payload['event_id'],
            version: (int) $payload['version'],
            occurredAt: $payload['occurred_at'],
            userId: (int) $payload['payload']['user_id'],
            name: $payload['payload']['name'],
            email: $payload['payload']['email'],
            verificationUrl: $payload['payload']['verification_url'],
        );
    }
}
