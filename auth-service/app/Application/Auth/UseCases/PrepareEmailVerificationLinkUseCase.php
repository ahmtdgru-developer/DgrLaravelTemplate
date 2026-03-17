<?php

namespace App\Application\Auth\UseCases;

use App\Application\Auth\Contracts\VerificationLinkGeneratorInterface;

final readonly class PrepareEmailVerificationLinkUseCase
{
    public function __construct(
        private VerificationLinkGeneratorInterface $verificationLinkGenerator,
    ) {
    }

    public function execute(int $userId, string $email): string
    {
        return $this->verificationLinkGenerator->generate($userId, $email);
    }
}
