<?php

namespace App\Application\Gateway\UseCases;

use App\Application\Gateway\Contracts\AuthServiceClientInterface;

final readonly class ValidateAccessTokenUseCase
{
    public function __construct(
        private AuthServiceClientInterface $authServiceClient,
    ) {
    }

    public function execute(string $token): array
    {
        return $this->authServiceClient->introspect($token);
    }
}
