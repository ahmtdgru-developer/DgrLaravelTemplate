<?php

namespace App\Application\Auth\DTOs;

final readonly class ServiceTokenData
{
    public function __construct(
        public string $accessToken,
        public string $tokenType,
        public int $expiresIn,
    ) {
    }
}
