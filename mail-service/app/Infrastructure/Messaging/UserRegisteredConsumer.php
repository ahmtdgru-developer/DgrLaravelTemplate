<?php

namespace App\Infrastructure\Messaging;

use App\Application\Mail\DTOs\UserRegisteredEventData;
use App\Application\Mail\UseCases\SendWelcomeEmailUseCase;
use PhpAmqpLib\Connection\AMQPStreamConnection;

class UserRegisteredConsumer
{
    public function __construct(
        private SendWelcomeEmailUseCase $sendWelcomeEmail,
    ) {
    }

    public function consumeOnce(): void
    {
        $connection = new AMQPStreamConnection(
            host: config('services.rabbitmq.host'),
            port: (int) config('services.rabbitmq.port'),
            user: config('services.rabbitmq.user'),
            password: config('services.rabbitmq.password'),
            vhost: config('services.rabbitmq.vhost'),
        );

        $channel = $connection->channel();
        $channel->exchange_declare(config('services.rabbitmq.exchange'), 'topic', false, true, false);
        $channel->queue_declare(config('services.rabbitmq.queue'), false, true, false, false);
        $channel->queue_bind(
            config('services.rabbitmq.queue'),
            config('services.rabbitmq.exchange'),
            config('services.rabbitmq.routing_key'),
        );

        $message = $channel->basic_get(config('services.rabbitmq.queue'));

        if ($message !== null) {
            $payload = json_decode($message->getBody(), true, 512, JSON_THROW_ON_ERROR);
            $this->sendWelcomeEmail->execute(UserRegisteredEventData::fromArray($payload));
            $channel->basic_ack($message->getDeliveryTag());
        }

        $channel->close();
        $connection->close();
    }
}
