<?php

return [
    'rabbitmq' => [
        'host' => env('RABBITMQ_HOST', 'rabbitmq'),
        'port' => (int) env('RABBITMQ_PORT', 5672),
        'user' => env('RABBITMQ_USER', 'guest'),
        'password' => env('RABBITMQ_PASSWORD', 'guest'),
        'vhost' => env('RABBITMQ_VHOST', '/'),
        'exchange' => env('RABBITMQ_EXCHANGE', 'user.events'),
        'routing_key' => env('RABBITMQ_USER_REGISTERED_ROUTING_KEY', 'user.registered.v1'),
    ],

    'gateway' => [
        'public_url' => env('GATEWAY_PUBLIC_URL', 'http://localhost:8080'),
        'client_id' => env('GATEWAY_CLIENT_ID', 'api-gateway'),
        'client_secret' => env('GATEWAY_CLIENT_SECRET', 'change-me'),
    ],

    'inter_service' => [
        'token_secret' => env('INTER_SERVICE_TOKEN_SECRET', 'inter-service-secret'),
        'token_ttl_seconds' => (int) env('INTER_SERVICE_TOKEN_TTL_SECONDS', 120),
        'audience' => env('INTER_SERVICE_TOKEN_AUDIENCE', 'auth-service'),
    ],
];
