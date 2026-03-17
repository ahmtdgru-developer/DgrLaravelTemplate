<?php

namespace App\Application\Auth\DTOs;

final readonly class UserRegisteredPayloadData
{
    public function __construct(
        public string $eventId,
        public string $eventName,
        public int $version,
        public string $occurredAt,
        public int $userId,
        public string $name,
        public string $email,
        public string $verificationUrl,
    ) {
    }

    public function toArray(): array
    {
        return [
            'event_id' => $this->eventId,
            'event_name' => $this->eventName,
            'version' => $this->version,
            'occurred_at' => $this->occurredAt,
            'payload' => [
                'user_id' => $this->userId,
                'name' => $this->name,
                'email' => $this->email,
                'verification_url' => $this->verificationUrl,
            ],
        ];
    }
}
