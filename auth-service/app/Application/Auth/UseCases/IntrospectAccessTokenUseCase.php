<?php

namespace App\Application\Auth\UseCases;

use App\Application\Auth\Contracts\AccessTokenManagerInterface;
use App\Application\Auth\Contracts\UserRepositoryInterface;
use App\Application\Auth\DTOs\UserProfileData;

final readonly class IntrospectAccessTokenUseCase
{
    public function __construct(
        private AccessTokenManagerInterface $accessTokens,
        private UserRepositoryInterface $users,
    ) {
    }

    public function execute(string $plainTextToken): ?UserProfileData
    {
        $userId = $this->accessTokens->findUserIdByPlainTextToken($plainTextToken);

        if ($userId === null) {
            return null;
        }

        $user = $this->users->findById($userId);

        return $user ? UserProfileData::fromUser($user) : null;
    }
}
