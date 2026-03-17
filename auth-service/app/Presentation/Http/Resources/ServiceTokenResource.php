<?php

namespace App\Presentation\Http\Resources;

use App\Application\Auth\DTOs\ServiceTokenData;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin ServiceTokenData */
final class ServiceTokenResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'token_type' => $this->tokenType,
            'access_token' => $this->accessToken,
            'expires_in' => $this->expiresIn,
        ];
    }
}
