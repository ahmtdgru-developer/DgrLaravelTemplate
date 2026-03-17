<?php

namespace App\Application\Auth\UseCases;

use App\Application\Auth\Contracts\InterServiceTokenManagerInterface;
use App\Application\Auth\DTOs\ServiceTokenData;
use Illuminate\Auth\AuthenticationException;

final readonly class IssueInterServiceTokenUseCase
{
    public function __construct(
        private InterServiceTokenManagerInterface $tokenManager,
    ) {
    }

    public function execute(string $clientId, string $clientSecret, string $subject): ServiceTokenData
    {
        if (
            $clientId !== config('services.gateway.client_id')
            || $clientSecret !== config('services.gateway.client_secret')
        ) {
            throw new AuthenticationException('Invalid service credentials.');
        }

        return new ServiceTokenData(
            accessToken: $this->tokenManager->issue($clientId, $subject),
            tokenType: 'Bearer',
            expiresIn: (int) config('services.inter_service.token_ttl_seconds'),
        );
    }
}
