<?php

namespace App\Infrastructure\Http\Middleware;

use App\Application\Auth\Contracts\InterServiceTokenManagerInterface;
use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final readonly class ValidateInterServiceToken
{
    public function __construct(
        private InterServiceTokenManagerInterface $tokenManager,
    ) {
    }

    public function handle(Request $request, Closure $next): mixed
    {
        $token = $request->header('X-Service-Token');

        if (! is_string($token) || $token === '') {
            return new JsonResponse(['message' => 'Missing inter-service token.'], 401);
        }

        $claims = $this->tokenManager->validate($token);

        if ($claims === null) {
            return new JsonResponse(['message' => 'Invalid inter-service token.'], 401);
        }

        $request->attributes->set('service_claims', $claims);

        return $next($request);
    }
}
