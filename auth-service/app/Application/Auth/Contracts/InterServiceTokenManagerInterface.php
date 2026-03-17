<?php

namespace App\Application\Auth\Contracts;

interface InterServiceTokenManagerInterface
{
    public function issue(string $clientId, string $subject): string;

    public function validate(string $token): ?array;
}
