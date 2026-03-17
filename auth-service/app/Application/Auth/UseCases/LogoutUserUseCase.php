<?php

namespace App\Application\Auth\UseCases;

use App\Application\Auth\Contracts\AccessTokenManagerInterface;

final readonly class LogoutUserUseCase
{
    public function __construct(
        private AccessTokenManagerInterface $accessTokens,
    ) {
    }

    public function execute(string $plainTextToken): void
    {
        $this->accessTokens->revokeCurrentToken($plainTextToken);
    }
}
