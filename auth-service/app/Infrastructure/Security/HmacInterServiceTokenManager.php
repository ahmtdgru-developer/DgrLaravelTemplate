<?php

namespace App\Infrastructure\Security;

use App\Application\Auth\Contracts\InterServiceTokenManagerInterface;
use Illuminate\Support\Str;

final class HmacInterServiceTokenManager implements InterServiceTokenManagerInterface
{
    public function issue(string $clientId, string $subject): string
    {
        $header = $this->base64UrlEncode(json_encode(['alg' => 'HS256', 'typ' => 'JWT'], JSON_THROW_ON_ERROR));
        $payload = $this->base64UrlEncode(json_encode([
            'iss' => $clientId,
            'aud' => config('services.inter_service.audience'),
            'sub' => $subject,
            'jti' => (string) Str::uuid(),
            'iat' => now()->timestamp,
            'exp' => now()->addSeconds((int) config('services.inter_service.token_ttl_seconds'))->timestamp,
        ], JSON_THROW_ON_ERROR));

        $signature = $this->base64UrlEncode(hash_hmac('sha256', $header.'.'.$payload, (string) config('services.inter_service.token_secret'), true));

        return $header.'.'.$payload.'.'.$signature;
    }

    public function validate(string $token): ?array
    {
        $parts = explode('.', $token);

        if (count($parts) !== 3) {
            return null;
        }

        [$header, $payload, $signature] = $parts;

        $expected = $this->base64UrlEncode(hash_hmac('sha256', $header.'.'.$payload, (string) config('services.inter_service.token_secret'), true));

        if (! hash_equals($expected, $signature)) {
            return null;
        }

        $claims = json_decode($this->base64UrlDecode($payload), true);

        if (! is_array($claims) || ($claims['exp'] ?? 0) < now()->timestamp) {
            return null;
        }

        if (($claims['aud'] ?? null) !== config('services.inter_service.audience')) {
            return null;
        }

        return $claims;
    }

    private function base64UrlEncode(string $value): string
    {
        return rtrim(strtr(base64_encode($value), '+/', '-_'), '=');
    }

    private function base64UrlDecode(string $value): string
    {
        $remainder = strlen($value) % 4;

        if ($remainder > 0) {
            $value .= str_repeat('=', 4 - $remainder);
        }

        return base64_decode(strtr($value, '-_', '+/'));
    }
}
