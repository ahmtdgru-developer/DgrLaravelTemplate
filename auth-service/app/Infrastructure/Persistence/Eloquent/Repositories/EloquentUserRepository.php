<?php

namespace App\Infrastructure\Persistence\Eloquent\Repositories;

use App\Application\Auth\Contracts\UserRepositoryInterface;
use App\Domain\Auth\Entities\User;
use App\Infrastructure\Persistence\Eloquent\Models\UserRecord;

final class EloquentUserRepository implements UserRepositoryInterface
{
    public function create(string $name, string $email, string $passwordHash): User
    {
        $record = UserRecord::query()->create([
            'name' => $name,
            'email' => $email,
            'password' => $passwordHash,
        ]);

        return $this->map($record);
    }

    public function findByEmail(string $email): ?User
    {
        $record = UserRecord::query()->where('email', $email)->first();

        return $record ? $this->map($record) : null;
    }

    public function findById(int $userId): ?User
    {
        $record = UserRecord::query()->find($userId);

        return $record ? $this->map($record) : null;
    }

    public function markEmailVerified(int $userId): void
    {
        UserRecord::query()->whereKey($userId)->update([
            'email_verified_at' => now(),
        ]);
    }

    private function map(UserRecord $record): User
    {
        return new User(
            id: (int) $record->getKey(),
            name: $record->name,
            email: $record->email,
            passwordHash: $record->password,
            emailVerifiedAt: $record->email_verified_at?->toIso8601String(),
        );
    }
}
