<?php

namespace App\Presentation\Http\Controllers\Internal;

use App\Application\Auth\UseCases\IntrospectAccessTokenUseCase;
use App\Application\Auth\UseCases\IssueInterServiceTokenUseCase;
use App\Presentation\Http\Resources\ServiceTokenResource;
use App\Presentation\Http\Resources\UserProfileResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final readonly class InternalAuthController
{
    public function __construct(
        private IssueInterServiceTokenUseCase $issueInterServiceToken,
        private IntrospectAccessTokenUseCase $introspectAccessToken,
    ) {
    }

    public function issueServiceToken(Request $request): ServiceTokenResource
    {
        $validated = $request->validate([
            'client_id' => ['required', 'string'],
            'client_secret' => ['required', 'string'],
            'subject' => ['nullable', 'string'],
        ]);

        return new ServiceTokenResource($this->issueInterServiceToken->execute(
            clientId: $validated['client_id'],
            clientSecret: $validated['client_secret'],
            subject: $validated['subject'] ?? 'api-gateway',
        ));
    }

    public function introspect(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'access_token' => ['required', 'string'],
        ]);

        $profile = $this->introspectAccessToken->execute($validated['access_token']);

        return response()->json([
            'active' => $profile !== null,
            'user' => $profile ? (new UserProfileResource($profile))->resolve() : null,
        ]);
    }
}
