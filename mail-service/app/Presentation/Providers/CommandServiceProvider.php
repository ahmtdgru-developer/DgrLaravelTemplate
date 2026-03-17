<?php

namespace App\Presentation\Providers;

use App\Presentation\Console\Commands\ConsumeUserRegisteredMessagesCommand;
use Illuminate\Support\ServiceProvider;

final class CommandServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->commands([
            ConsumeUserRegisteredMessagesCommand::class,
        ]);
    }
}
