<?php

return [
    'rabbitmq' => [
        'host' => env('RABBITMQ_HOST', 'rabbitmq'),
        'port' => (int) env('RABBITMQ_PORT', 5672),
        'user' => env('RABBITMQ_USER', 'guest'),
        'password' => env('RABBITMQ_PASSWORD', 'guest'),
        'vhost' => env('RABBITMQ_VHOST', '/'),
        'exchange' => env('RABBITMQ_EXCHANGE', 'user.events'),
        'queue' => env('RABBITMQ_WELCOME_QUEUE', 'mail.welcome.v1'),
        'routing_key' => env('RABBITMQ_USER_REGISTERED_ROUTING_KEY', 'user.registered.v1'),
    ],
];
