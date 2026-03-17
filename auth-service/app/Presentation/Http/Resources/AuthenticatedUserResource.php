<?php

namespace App\Presentation\Http\Resources;

use App\Application\Auth\DTOs\AuthenticatedUserData;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin AuthenticatedUserData */
final class AuthenticatedUserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'token_type' => $this->tokenType,
            'access_token' => $this->token,
            'user' => [
                'id' => $this->id,
                'name' => $this->name,
                'email' => $this->email,
                'email_verified_at' => $this->emailVerifiedAt,
            ],
        ];
    }
}
