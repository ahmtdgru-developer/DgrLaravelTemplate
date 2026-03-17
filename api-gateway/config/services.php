<?php

return [
    'auth_service' => [
        'base_url' => env('AUTH_SERVICE_BASE_URL', 'http://auth-service:8000'),
        'timeout' => (int) env('AUTH_SERVICE_TIMEOUT', 5),
        'client_id' => env('AUTH_SERVICE_CLIENT_ID', 'api-gateway'),
        'client_secret' => env('AUTH_SERVICE_CLIENT_SECRET', 'change-me'),
        'token_cache_key' => env('AUTH_SERVICE_TOKEN_CACHE_KEY', 'auth-service-inter-service-token'),
    ],
];
