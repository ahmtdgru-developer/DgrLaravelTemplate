<?php

namespace App\Application\Auth\UseCases;

use App\Application\Auth\Contracts\UserRepositoryInterface;
use App\Application\Auth\DTOs\UserProfileData;
use Illuminate\Validation\ValidationException;

final readonly class VerifyEmailUseCase
{
    public function __construct(
        private UserRepositoryInterface $users,
    ) {
    }

    public function execute(int $userId, string $hash): UserProfileData
    {
        $user = $this->users->findById($userId);

        if ($user === null || sha1($user->email) !== $hash) {
            throw ValidationException::withMessages([
                'verification' => ['The verification link is invalid.'],
            ]);
        }

        if (! $user->isEmailVerified()) {
            $this->users->markEmailVerified($userId);
            $user = $this->users->findById($userId);
        }

        return UserProfileData::fromUser($user);
    }
}
