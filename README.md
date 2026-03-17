# Laravel Authentication Platform

## Folder structure

```text
.
├── README.md
├── docker-compose.yml
├── docker
│   ├── api-gateway
│   │   ├── Dockerfile
│   │   └── start.sh
│   ├── auth-service
│   │   ├── Dockerfile
│   │   └── start.sh
│   └── mail-service
│       ├── Dockerfile
│       └── start.sh
├── api-gateway
│   ├── .env.example
│   ├── app
│   │   ├── Application/Gateway
│   │   │   ├── Contracts
│   │   │   ├── DTOs
│   │   │   └── UseCases
│   │   ├── Infrastructure
│   │   │   ├── Clients
│   │   │   └── Security
│   │   ├── Presentation/Http
│   │   │   ├── Controllers/Api
│   │   │   └── Middleware
│   │   └── Providers
│   ├── config
│   ├── database/migrations
│   ├── routes/api.php
│   └── tests
│       ├── Feature
│       └── Integration
├── auth-service
│   ├── .env.example
│   ├── app
│   │   ├── Domain/Auth
│   │   │   ├── Entities
│   │   │   └── Events
│   │   ├── Application/Auth
│   │   │   ├── Contracts
│   │   │   ├── DTOs
│   │   │   └── UseCases
│   │   ├── Infrastructure
│   │   │   ├── Http/Middleware
│   │   │   ├── Messaging
│   │   │   ├── Persistence/Eloquent
│   │   │   ├── Security
│   │   │   └── Verification
│   │   ├── Presentation/Http
│   │   │   ├── Controllers
│   │   │   ├── Requests
│   │   │   └── Resources
│   │   └── Providers
│   ├── config
│   ├── database
│   │   ├── factories
│   │   └── migrations
│   ├── routes/api.php
│   └── tests
│       ├── Feature
│       ├── Integration
│       └── Unit
└── mail-service
    ├── .env.example
    ├── app
    │   ├── Application/Mail
    │   │   ├── Contracts
    │   │   ├── DTOs
    │   │   └── UseCases
    │   ├── Infrastructure
    │   │   ├── Mail/Mailables
    │   │   ├── Messaging
    │   │   └── Persistence/Eloquent
    │   ├── Presentation
    │   │   ├── Console/Commands
    │   │   └── Providers
    │   └── Providers
    ├── config
    ├── database/migrations
    ├── resources/views/emails
    └── tests
        ├── Integration
        └── Unit
```

## Architecture

This platform is split into three Laravel services because their change rates and runtime concerns are different.

- `api-gateway` is the only public entry point. It applies rate limiting, obtains short-lived inter-service tokens with static credentials, validates user bearer tokens through auth-service introspection, and forwards requests.
- `auth-service` owns the user aggregate, password hashing, Sanctum token lifecycle, verification-link preparation, and integration event publication.
- `mail-service` owns SMTP delivery and notification delivery history. It consumes integration events and sends welcome emails asynchronously.

Sanctum was chosen because the business scope is first-party API token authentication, token revocation is required, and Laravel’s built-in integration keeps the auth-service implementation small and explicit. RabbitMQ was chosen because the post-registration email flow must be asynchronous, versionable, and extensible without coupling auth-service to SMTP delivery. `mail-service` is separate so notification concerns can evolve toward broader email and notification workloads without polluting authentication rules.

## Clean Architecture

Each service keeps the same four boundaries.

- Domain: pure business entities and domain events.
- Application: use cases, DTOs, and contracts.
- Infrastructure: Eloquent models, repositories, RabbitMQ clients, Sanctum token manager, HMAC service-token manager, SMTP mailables.
- Presentation: controllers, middleware, requests, resources, and console commands.

Controllers remain thin. Every business action is implemented as a dedicated use case:

- `RegisterUserUseCase`
- `LoginUserUseCase`
- `LogoutUserUseCase`
- `GetCurrentUserProfileUseCase`
- `PublishUserRegisteredEventUseCase`
- `SendWelcomeEmailUseCase`
- `PrepareEmailVerificationLinkUseCase`

## Important files

- `docker-compose.yml`: boots the entire system with three Laravel services, three MySQL instances, RabbitMQ, and Mailpit.
- `docker/*/Dockerfile`: container build definitions per service.
- `docker/*/start.sh`: service bootstrap scripts that generate keys, wait for MySQL, run migrations, and start processes.
- `api-gateway/routes/api.php`: public gateway routes.
- `api-gateway/app/Infrastructure/Clients/AuthServiceHttpClient.php`: forwarding client for auth-service.
- `api-gateway/app/Presentation/Http/Middleware/ValidateGatewayAccessToken.php`: gateway-side bearer token validation before protected forwarding.
- `auth-service/routes/api.php`: auth API and internal service-auth routes.
- `auth-service/app/Application/Auth/UseCases/RegisterUserUseCase.php`: registration orchestration and event publication.
- `auth-service/app/Application/Auth/UseCases/PublishUserRegisteredEventUseCase.php`: versioned integration event creation.
- `auth-service/app/Infrastructure/Messaging/RabbitMqIntegrationEventPublisher.php`: RabbitMQ publisher.
- `auth-service/app/Infrastructure/Security/HmacInterServiceTokenManager.php`: short-lived inter-service token issuing and validation.
- `mail-service/app/Infrastructure/Messaging/UserRegisteredConsumer.php`: RabbitMQ consumer that binds exchange, queue, and routing key explicitly.
- `mail-service/app/Application/Mail/UseCases/SendWelcomeEmailUseCase.php`: asynchronous welcome email handling.
- `mail-service/app/Infrastructure/Mail/Mailables/WelcomeEmail.php`: provider-agnostic Laravel mailable for SMTP delivery.

## API endpoints

Public via API Gateway:

- `POST /api/auth/register`
- `POST /api/auth/login`
- `POST /api/auth/logout`
- `GET /api/auth/me`
- `GET /api/auth/email/verify/{id}/{hash}?expires=...&signature=...`

Internal in auth-service:

- `POST /api/internal/service-token`
- `POST /api/internal/auth/introspect`

## Example payloads

Register request:

```json
{
  "name": "Jane Doe",
  "email": "jane@example.com",
  "password": "secret123"
}
```

Register response:

```json
{
  "data": {
    "id": 1,
    "name": "Jane Doe",
    "email": "jane@example.com",
    "email_verified_at": null
  },
  "message": "User registered successfully."
}
```

Login response:

```json
{
  "token_type": "Bearer",
  "access_token": "1|plain-text-token",
  "user": {
    "id": 1,
    "name": "Jane Doe",
    "email": "jane@example.com",
    "email_verified_at": null
  }
}
```

Profile response:

```json
{
  "id": 1,
  "name": "Jane Doe",
  "email": "jane@example.com",
  "email_verified_at": null
}
```

Internal introspection response:

```json
{
  "active": true,
  "user": {
    "id": 1,
    "name": "Jane Doe",
    "email": "jane@example.com",
    "email_verified_at": null
  }
}
```

## Event flow

1. Gateway forwards `POST /api/auth/register` to auth-service using an `X-Service-Token`.
2. `RegisterUserUseCase` creates the user, hashes the password, prepares a signed verification link, and triggers `PublishUserRegisteredEventUseCase`.
3. auth-service publishes a versioned `user.registered` event to the `user.events` topic exchange with routing key `user.registered.v1`.
4. mail-service binds queue `mail.welcome.v1` to that exchange and routing key.
5. mail-service consumes the message, builds `UserRegisteredEventData`, sends `WelcomeEmail` via SMTP, and records an `outbound_email_logs` row.
6. Registration returns immediately; email delivery remains asynchronous.

Event envelope:

```json
{
  "event_id": "uuid",
  "event_name": "user.registered",
  "version": 1,
  "occurred_at": "2026-03-17T08:00:00Z",
  "payload": {
    "user_id": 1,
    "name": "Jane Doe",
    "email": "jane@example.com",
    "verification_url": "http://localhost:8080/api/auth/email/verify/1/hash?..."
  }
}
```

## Why the gateway validates tokens

Protected routes are validated twice on purpose.

- First at the gateway through auth-service introspection so the public edge can reject invalid bearer tokens and rate-limit by token.
- Second at auth-service through Sanctum so the service remains correct even if another internal caller appears later.

This keeps the gateway responsible for ingress policy without weakening service-level correctness.

## Run with Docker

```bash
docker compose up -d --build
```

Useful endpoints after boot:

- Gateway API: `http://localhost:8080`
- Swagger UI: `http://localhost:8080/docs`
- Mailpit UI: `http://localhost:8025`
- RabbitMQ UI: `http://localhost:15672`

The startup scripts perform key generation, wait for MySQL, run migrations, start Laravel HTTP servers, and in `mail-service` also start the RabbitMQ consumer loop.

## Public repository safety

This repository is safe to publish after excluding local runtime artifacts.

- Commit only `.env.example` files, never `.env`.
- Do not commit `vendor`, `node_modules`, SQLite files, or `storage` runtime artifacts.
- The credentials in `docker-compose.yml` are development-only bootstrap values for local Docker usage. Override them with real secrets before any non-local deployment.

## Test commands

```bash
cd auth-service && php artisan test
cd api-gateway && php artisan test
cd mail-service && php artisan test
```

## Expansion path

This foundation is intentionally shaped to support:

- forgot password flows in auth-service
- full verification activation beyond the prepared signed link
- richer notification templates and channels in mail-service
- social login adapters in auth-service application/infrastructure layers
- more backend services behind the gateway using the same forwarding and service-token pattern
