<?php

namespace App\Application\Auth\Contracts;

use App\Domain\Auth\Entities\User;

interface UserRepositoryInterface
{
    public function create(string $name, string $email, string $passwordHash): User;

    public function findByEmail(string $email): ?User;

    public function findById(int $userId): ?User;

    public function markEmailVerified(int $userId): void;
}
