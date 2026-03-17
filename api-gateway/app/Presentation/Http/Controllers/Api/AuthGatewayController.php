<?php

namespace App\Presentation\Http\Controllers\Api;

use App\Application\Gateway\DTOs\ForwardedRequestData;
use App\Application\Gateway\UseCases\ForwardAuthRequestUseCase;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final readonly class AuthGatewayController
{
    public function __construct(
        private ForwardAuthRequestUseCase $forwardAuthRequest,
    ) {
    }

    public function register(Request $request): JsonResponse
    {
        return $this->forward($request, 'POST', '/api/auth/register');
    }

    public function login(Request $request): JsonResponse
    {
        return $this->forward($request, 'POST', '/api/auth/login');
    }

    public function logout(Request $request): JsonResponse
    {
        return $this->forward($request, 'POST', '/api/auth/logout', true);
    }

    public function me(Request $request): JsonResponse
    {
        return $this->forward($request, 'GET', '/api/auth/me', true);
    }

    public function verifyEmail(Request $request, int $id, string $hash): JsonResponse
    {
        return $this->forward($request, 'GET', "/api/auth/email/verify/{$id}/{$hash}");
    }

    private function forward(Request $request, string $method, string $path, bool $withUserToken = false): JsonResponse
    {
        $response = $this->forwardAuthRequest->execute(new ForwardedRequestData(
            method: $method,
            path: $path,
            payload: $request->all(),
            query: $request->query(),
            userToken: $withUserToken ? $request->bearerToken() : null,
        ));

        return response()->json($response['body'], $response['status']);
    }
}
