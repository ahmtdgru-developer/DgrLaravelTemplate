<?php

namespace App\Application\Auth\UseCases;

use App\Application\Auth\Contracts\PasswordHasherInterface;
use App\Application\Auth\Contracts\UserRepositoryInterface;
use App\Application\Auth\DTOs\RegisterUserData;
use App\Application\Auth\DTOs\UserProfileData;
use App\Domain\Auth\Events\UserRegisteredDomainEvent;
use Illuminate\Validation\ValidationException;

final readonly class RegisterUserUseCase
{
    public function __construct(
        private UserRepositoryInterface $users,
        private PasswordHasherInterface $passwordHasher,
        private PrepareEmailVerificationLinkUseCase $prepareEmailVerificationLink,
        private PublishUserRegisteredEventUseCase $publishUserRegisteredEvent,
    ) {
    }

    public function execute(RegisterUserData $data): UserProfileData
    {
        if ($this->users->findByEmail($data->email) !== null) {
            throw ValidationException::withMessages([
                'email' => ['The email address has already been taken.'],
            ]);
        }

        $user = $this->users->create(
            name: $data->name,
            email: $data->email,
            passwordHash: $this->passwordHasher->hash($data->password),
        );

        $verificationUrl = $this->prepareEmailVerificationLink->execute($user->id, $user->email);

        $this->publishUserRegisteredEvent->execute(
            new UserRegisteredDomainEvent(
                userId: $user->id,
                name: $user->name,
                email: $user->email,
            ),
            $verificationUrl,
        );

        return UserProfileData::fromUser($user);
    }
}
