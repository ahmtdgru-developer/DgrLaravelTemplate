<?php

namespace App\Application\Gateway\DTOs;

final readonly class ForwardedRequestData
{
    public function __construct(
        public string $method,
        public string $path,
        public array $payload = [],
        public array $query = [],
        public ?string $userToken = null,
    ) {
    }
}
