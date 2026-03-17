<?php

namespace App\Domain\Auth\Events;

final readonly class UserRegisteredDomainEvent
{
    public function __construct(
        public int $userId,
        public string $name,
        public string $email,
    ) {
    }
}
