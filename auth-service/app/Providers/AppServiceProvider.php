<?php

namespace App\Providers;

use App\Application\Auth\Contracts\AccessTokenManagerInterface;
use App\Application\Auth\Contracts\IntegrationEventPublisherInterface;
use App\Application\Auth\Contracts\InterServiceTokenManagerInterface;
use App\Application\Auth\Contracts\PasswordHasherInterface;
use App\Application\Auth\Contracts\UserRepositoryInterface;
use App\Application\Auth\Contracts\VerificationLinkGeneratorInterface;
use App\Infrastructure\Messaging\RabbitMqIntegrationEventPublisher;
use App\Infrastructure\Persistence\Eloquent\Repositories\EloquentUserRepository;
use App\Infrastructure\Security\HmacInterServiceTokenManager;
use App\Infrastructure\Security\SanctumAccessTokenManager;
use App\Infrastructure\Security\Sha256PasswordHasher;
use App\Infrastructure\Verification\SignedVerificationLinkGenerator;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(UserRepositoryInterface::class, EloquentUserRepository::class);
        $this->app->bind(PasswordHasherInterface::class, Sha256PasswordHasher::class);
        $this->app->bind(AccessTokenManagerInterface::class, SanctumAccessTokenManager::class);
        $this->app->bind(IntegrationEventPublisherInterface::class, RabbitMqIntegrationEventPublisher::class);
        $this->app->bind(VerificationLinkGeneratorInterface::class, SignedVerificationLinkGenerator::class);
        $this->app->singleton(InterServiceTokenManagerInterface::class, HmacInterServiceTokenManager::class);
    }
    public function boot(): void
    {
        JsonResource::withoutWrapping();
    }
}
