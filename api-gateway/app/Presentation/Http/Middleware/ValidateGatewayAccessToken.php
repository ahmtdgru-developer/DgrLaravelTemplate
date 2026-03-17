<?php

namespace App\Presentation\Http\Middleware;

use App\Application\Gateway\UseCases\ValidateAccessTokenUseCase;
use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final readonly class ValidateGatewayAccessToken
{
    public function __construct(
        private ValidateAccessTokenUseCase $validateAccessToken,
    ) {
    }

    public function handle(Request $request, Closure $next): mixed
    {
        $token = $request->bearerToken();

        if (! is_string($token) || $token === '') {
            return new JsonResponse(['message' => 'Unauthenticated.'], 401);
        }

        $introspection = $this->validateAccessToken->execute($token);

        if (($introspection['active'] ?? false) !== true) {
            return new JsonResponse(['message' => 'Invalid access token.'], 401);
        }

        $request->attributes->set('authenticated_user', $introspection['user'] ?? null);

        return $next($request);
    }
}
