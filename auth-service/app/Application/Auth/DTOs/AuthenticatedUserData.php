<?php

namespace App\Application\Auth\DTOs;

final readonly class AuthenticatedUserData
{
    public function __construct(
        public int $id,
        public string $name,
        public string $email,
        public ?string $emailVerifiedAt,
        public string $token,
        public string $tokenType = 'Bearer',
    ) {
    }
}
