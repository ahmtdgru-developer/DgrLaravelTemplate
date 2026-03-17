<?php

namespace Tests\Unit;

use App\Application\Auth\Contracts\IntegrationEventPublisherInterface;
use App\Application\Auth\DTOs\LoginUserData;
use App\Application\Auth\DTOs\RegisterUserData;
use App\Application\Auth\DTOs\UserRegisteredPayloadData;
use App\Application\Auth\UseCases\LoginUserUseCase;
use App\Application\Auth\UseCases\PrepareEmailVerificationLinkUseCase;
use App\Application\Auth\UseCases\PublishUserRegisteredEventUseCase;
use App\Application\Auth\UseCases\RegisterUserUseCase;
use App\Domain\Auth\Events\UserRegisteredDomainEvent;
use App\Infrastructure\Persistence\Eloquent\Repositories\EloquentUserRepository;
use App\Infrastructure\Security\SanctumAccessTokenManager;
use App\Infrastructure\Security\Sha256PasswordHasher;
use App\Infrastructure\Verification\SignedVerificationLinkGenerator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class AuthUseCasesTest extends TestCase
{
    use RefreshDatabase;

    public function test_password_hasher_hashes_and_verifies_passwords(): void
    {
        $hasher = new Sha256PasswordHasher();
        $hash = $hasher->hash('secret123');

        $this->assertTrue($hasher->verify('secret123', $hash));
        $this->assertFalse($hasher->verify('other', $hash));
    }

    public function test_token_manager_generates_plain_text_token(): void
    {
        $user = \App\Infrastructure\Persistence\Eloquent\Models\UserRecord::factory()->create();

        $token = (new SanctumAccessTokenManager())->issueTokenForUserId($user->id, 'phpunit');

        $this->assertStringContainsString('|', $token);
    }

    public function test_prepare_email_verification_link_returns_gateway_url(): void
    {
        config()->set('services.gateway.public_url', 'http://localhost:8080');

        $url = (new PrepareEmailVerificationLinkUseCase(new SignedVerificationLinkGenerator()))
            ->execute(5, 'jane@example.com');

        $this->assertStringStartsWith('http://localhost:8080/api/auth/email/verify/5/', $url);
    }

    public function test_publish_user_registered_event_creates_versioned_payload(): void
    {
        $publisher = new class implements IntegrationEventPublisherInterface
        {
            public ?UserRegisteredPayloadData $payload = null;

            public function publishUserRegistered(UserRegisteredPayloadData $payload): void
            {
                $this->payload = $payload;
            }
        };

        $useCase = new PublishUserRegisteredEventUseCase($publisher);

        $payload = $useCase->execute(
            new UserRegisteredDomainEvent(10, 'Jane', 'jane@example.com'),
            'http://localhost/verify',
        );

        $this->assertSame(1, $payload->version);
        $this->assertSame('jane@example.com', $payload->email);
    }

    public function test_register_and_login_use_cases_work_together(): void
    {
        $repository = new EloquentUserRepository();
        $hasher = new Sha256PasswordHasher();
        $publisher = new class implements IntegrationEventPublisherInterface
        {
            public function publishUserRegistered(UserRegisteredPayloadData $payload): void
            {
            }
        };

        config()->set('services.gateway.public_url', 'http://localhost:8080');

        $register = new RegisterUserUseCase(
            $repository,
            $hasher,
            new PrepareEmailVerificationLinkUseCase(new SignedVerificationLinkGenerator()),
            new PublishUserRegisteredEventUseCase($publisher),
        );

        $profile = $register->execute(new RegisterUserData('Jane', 'jane@example.com', 'secret123'));

        $login = new LoginUserUseCase($repository, $hasher, new SanctumAccessTokenManager());
        $authenticated = $login->execute(new LoginUserData('jane@example.com', 'secret123', 'phpunit'));

        $this->assertSame($profile->id, $authenticated->id);
        $this->assertNotEmpty($authenticated->token);
    }
}
