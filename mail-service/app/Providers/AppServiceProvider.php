<?php

namespace App\Providers;

use App\Application\Mail\Contracts\OutboundEmailLogRepositoryInterface;
use App\Infrastructure\Persistence\Eloquent\Repositories\EloquentOutboundEmailLogRepository;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(OutboundEmailLogRepositoryInterface::class, EloquentOutboundEmailLogRepository::class);
    }

    public function boot(): void
    {
        //
    }
}
