<?php

namespace App\Application\Auth\Contracts;

use App\Application\Auth\DTOs\UserRegisteredPayloadData;

interface IntegrationEventPublisherInterface
{
    public function publishUserRegistered(UserRegisteredPayloadData $payload): void;
}
