<?php

namespace App\Infrastructure\Security;

use App\Application\Auth\Contracts\AccessTokenManagerInterface;
use App\Infrastructure\Persistence\Eloquent\Models\UserRecord;
use Laravel\Sanctum\PersonalAccessToken;

final class SanctumAccessTokenManager implements AccessTokenManagerInterface
{
    public function issueTokenForUserId(int $userId, string $deviceName): string
    {
        $user = UserRecord::query()->findOrFail($userId);

        return $user->createToken($deviceName)->plainTextToken;
    }

    public function revokeCurrentToken(string $plainTextToken): void
    {
        $token = PersonalAccessToken::findToken($plainTextToken);

        if ($token !== null) {
            $token->delete();
        }
    }

    public function findUserIdByPlainTextToken(string $plainTextToken): ?int
    {
        $token = PersonalAccessToken::findToken($plainTextToken);

        return $token ? (int) $token->tokenable_id : null;
    }
}
