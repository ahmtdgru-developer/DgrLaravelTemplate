<?php

namespace App\Application\Gateway\Contracts;

interface AuthServiceClientInterface
{
    public function forward(string $method, string $path, array $payload = [], array $query = [], ?string $userToken = null): array;

    public function introspect(string $userToken): array;

    public function requestInterServiceToken(): array;
}
