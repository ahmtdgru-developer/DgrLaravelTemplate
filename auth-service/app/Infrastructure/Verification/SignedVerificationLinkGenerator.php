<?php

namespace App\Infrastructure\Verification;

use App\Application\Auth\Contracts\VerificationLinkGeneratorInterface;
use Illuminate\Support\Facades\URL;

final class SignedVerificationLinkGenerator implements VerificationLinkGeneratorInterface
{
    public function generate(int $userId, string $email): string
    {
        $relativeUrl = URL::temporarySignedRoute(
            name: 'email.verify',
            expiration: now()->addHours(24),
            parameters: [
                'id' => $userId,
                'hash' => sha1($email),
            ],
            absolute: false,
        );

        return rtrim((string) config('services.gateway.public_url'), '/').$relativeUrl;
    }
}
