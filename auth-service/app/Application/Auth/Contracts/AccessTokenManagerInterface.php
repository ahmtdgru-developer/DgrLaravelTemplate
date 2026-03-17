<?php

namespace App\Application\Auth\Contracts;

interface AccessTokenManagerInterface
{
    public function issueTokenForUserId(int $userId, string $deviceName): string;

    public function revokeCurrentToken(string $plainTextToken): void;

    public function findUserIdByPlainTextToken(string $plainTextToken): ?int;
}
