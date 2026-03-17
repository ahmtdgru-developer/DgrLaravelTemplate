<?php

namespace App\Application\Auth\Contracts;

interface PasswordHasherInterface
{
    public function hash(string $plainTextPassword): string;

    public function verify(string $plainTextPassword, string $hashedPassword): bool;
}
