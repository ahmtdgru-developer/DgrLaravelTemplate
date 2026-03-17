<?php

namespace App\Application\Auth\DTOs;

use App\Domain\Auth\Entities\User;

final readonly class UserProfileData
{
    public function __construct(
        public int $id,
        public string $name,
        public string $email,
        public ?string $emailVerifiedAt,
    ) {
    }

    public static function fromUser(User $user): self
    {
        return new self(
            id: $user->id,
            name: $user->name,
            email: $user->email,
            emailVerifiedAt: $user->emailVerifiedAt,
        );
    }
}
