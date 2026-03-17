<?php

namespace App\Application\Mail\Contracts;

interface OutboundEmailLogRepositoryInterface
{
    public function create(array $attributes): void;
}
