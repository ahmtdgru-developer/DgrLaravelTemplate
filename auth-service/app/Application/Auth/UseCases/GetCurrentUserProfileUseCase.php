<?php

namespace App\Application\Auth\UseCases;

use App\Application\Auth\Contracts\UserRepositoryInterface;
use App\Application\Auth\DTOs\UserProfileData;
use Illuminate\Database\Eloquent\ModelNotFoundException;

final readonly class GetCurrentUserProfileUseCase
{
    public function __construct(
        private UserRepositoryInterface $users,
    ) {
    }

    public function execute(int $userId): UserProfileData
    {
        $user = $this->users->findById($userId);

        if ($user === null) {
            throw new ModelNotFoundException('User not found.');
        }

        return UserProfileData::fromUser($user);
    }
}
