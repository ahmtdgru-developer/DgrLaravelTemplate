<?php

namespace App\Application\Gateway\UseCases;

use App\Application\Gateway\Contracts\AuthServiceClientInterface;
use App\Application\Gateway\DTOs\ForwardedRequestData;

final readonly class ForwardAuthRequestUseCase
{
    public function __construct(
        private AuthServiceClientInterface $authServiceClient,
    ) {
    }

    public function execute(ForwardedRequestData $request): array
    {
        return $this->authServiceClient->forward(
            method: $request->method,
            path: $request->path,
            payload: $request->payload,
            query: $request->query,
            userToken: $request->userToken,
        );
    }
}
