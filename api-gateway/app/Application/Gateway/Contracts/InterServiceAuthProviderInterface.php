<?php

namespace App\Application\Gateway\Contracts;

interface InterServiceAuthProviderInterface
{
    public function getToken(): string;
}
