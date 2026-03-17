<?php

namespace App\Application\Auth\Contracts;

interface VerificationLinkGeneratorInterface
{
    public function generate(int $userId, string $email): string;
}
