<?php

namespace App\Presentation\Http\Controllers\Api;

use App\Application\Auth\UseCases\GetCurrentUserProfileUseCase;
use App\Application\Auth\UseCases\LoginUserUseCase;
use App\Application\Auth\UseCases\LogoutUserUseCase;
use App\Application\Auth\UseCases\RegisterUserUseCase;
use App\Application\Auth\UseCases\VerifyEmailUseCase;
use App\Presentation\Http\Requests\LoginUserRequest;
use App\Presentation\Http\Requests\RegisterUserRequest;
use App\Presentation\Http\Resources\AuthenticatedUserResource;
use App\Presentation\Http\Resources\UserProfileResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final readonly class AuthController
{
    public function __construct(
        private RegisterUserUseCase $registerUser,
        private LoginUserUseCase $loginUser,
        private LogoutUserUseCase $logoutUser,
        private GetCurrentUserProfileUseCase $getCurrentUserProfile,
        private VerifyEmailUseCase $verifyEmail,
    ) {
    }

    public function register(RegisterUserRequest $request): JsonResponse
    {
        $profile = $this->registerUser->execute($request->toDto());

        return (new UserProfileResource($profile))
            ->additional(['message' => 'User registered successfully.'])
            ->response()
            ->setStatusCode(201);
    }

    public function login(LoginUserRequest $request): AuthenticatedUserResource
    {
        return new AuthenticatedUserResource($this->loginUser->execute($request->toDto()));
    }

    public function logout(Request $request): JsonResponse
    {
        $this->logoutUser->execute((string) $request->bearerToken());

        return response()->json(['message' => 'Current token revoked successfully.']);
    }

    public function me(Request $request): UserProfileResource
    {
        return new UserProfileResource(
            $this->getCurrentUserProfile->execute((int) $request->user()->getAuthIdentifier())
        );
    }

    public function verifyEmail(int $id, string $hash): UserProfileResource
    {
        return new UserProfileResource($this->verifyEmail->execute($id, $hash));
    }
}
