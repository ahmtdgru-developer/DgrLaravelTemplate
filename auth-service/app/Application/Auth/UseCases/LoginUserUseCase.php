<?php

namespace App\Application\Auth\UseCases;

use App\Application\Auth\Contracts\AccessTokenManagerInterface;
use App\Application\Auth\Contracts\PasswordHasherInterface;
use App\Application\Auth\Contracts\UserRepositoryInterface;
use App\Application\Auth\DTOs\AuthenticatedUserData;
use App\Application\Auth\DTOs\LoginUserData;
use Illuminate\Validation\ValidationException;

final readonly class LoginUserUseCase
{
    public function __construct(
        private UserRepositoryInterface $users,
        private PasswordHasherInterface $passwordHasher,
        private AccessTokenManagerInterface $accessTokens,
    ) {
    }

    public function execute(LoginUserData $data): AuthenticatedUserData
    {
        $user = $this->users->findByEmail($data->email);

        if ($user === null || ! $this->passwordHasher->verify($data->password, $user->passwordHash)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are invalid.'],
            ]);
        }

        $token = $this->accessTokens->issueTokenForUserId($user->id, $data->deviceName);

        return new AuthenticatedUserData(
            id: $user->id,
            name: $user->name,
            email: $user->email,
            emailVerifiedAt: $user->emailVerifiedAt,
            token: $token,
        );
    }
}
