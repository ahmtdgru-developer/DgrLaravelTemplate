<?php

namespace App\Infrastructure\Security;

use App\Application\Auth\Contracts\PasswordHasherInterface;
use Illuminate\Support\Facades\Hash;

final class Sha256PasswordHasher implements PasswordHasherInterface
{
    public function hash(string $plainTextPassword): string
    {
        return Hash::make($plainTextPassword);
    }

    public function verify(string $plainTextPassword, string $hashedPassword): bool
    {
        return Hash::check($plainTextPassword, $hashedPassword);
    }
}
