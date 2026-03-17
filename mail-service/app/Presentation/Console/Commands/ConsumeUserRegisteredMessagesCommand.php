<?php

namespace App\Presentation\Console\Commands;

use App\Infrastructure\Messaging\UserRegisteredConsumer;
use Illuminate\Console\Command;

final class ConsumeUserRegisteredMessagesCommand extends Command
{
    protected $signature = 'app:consume-user-registered';

    protected $description = 'Consume user registered events from RabbitMQ and send emails.';

    public function handle(UserRegisteredConsumer $consumer): int
    {
        $consumer->consumeOnce();

        return self::SUCCESS;
    }
}
