<?php

namespace App\Infrastructure\Messaging;

use App\Application\Auth\Contracts\IntegrationEventPublisherInterface;
use App\Application\Auth\DTOs\UserRegisteredPayloadData;
use PhpAmqpLib\Connection\AMQPStreamConnection;
use PhpAmqpLib\Message\AMQPMessage;

final class RabbitMqIntegrationEventPublisher implements IntegrationEventPublisherInterface
{
    public function publishUserRegistered(UserRegisteredPayloadData $payload): void
    {
        $connection = new AMQPStreamConnection(
            host: config('services.rabbitmq.host'),
            port: (int) config('services.rabbitmq.port'),
            user: config('services.rabbitmq.user'),
            password: config('services.rabbitmq.password'),
            vhost: config('services.rabbitmq.vhost'),
        );

        $channel = $connection->channel();
        $channel->exchange_declare(
            exchange: config('services.rabbitmq.exchange'),
            type: 'topic',
            passive: false,
            durable: true,
            auto_delete: false,
        );

        $message = new AMQPMessage(
            body: json_encode($payload->toArray(), JSON_THROW_ON_ERROR),
            properties: [
                'content_type' => 'application/json',
                'delivery_mode' => 2,
            ],
        );

        $channel->basic_publish(
            msg: $message,
            exchange: config('services.rabbitmq.exchange'),
            routing_key: config('services.rabbitmq.routing_key'),
        );

        $channel->close();
        $connection->close();
    }
}
