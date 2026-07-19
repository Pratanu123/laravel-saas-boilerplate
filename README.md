# Laravel SaaS Boilerplate

A production-minded Laravel 12 starter for multi-tenant SaaS APIs.

Built by [Pratanu Khajanchi](https://github.com/pratanu123) — backend engineer (8+ years) focused on Laravel, Golang, and distributed systems.

## Stack

- Laravel 12 / PHP 8.2+
- MySQL + Redis via Laravel Sail
- OAuth2 API auth with Laravel Passport (personal access tokens)
- RBAC with Spatie Laravel Permission
- Shared-database multi-tenancy (`tenant_id` + tenant context)
- Service / repository boundaries for auth and tenant-aware user access
- PHPUnit feature coverage + GitHub Actions CI

## Requirements

- Docker Desktop
- Git

Composer dependencies are installed inside Sail after the first container bootstrap.

## Quick start

```bash
git clone https://github.com/pratanu123/laravel-saas-boilerplate.git
cd laravel-saas-boilerplate

# Bootstrap vendor once (needed before Sail can build)
docker run --rm -u "$(id -u):$(id -g)" -v "$(pwd):/var/www/html" -w /var/www/html laravelsail/php84-composer:latest composer install --ignore-platform-reqs

cp .env.example .env
./vendor/bin/sail up -d
./vendor/bin/sail artisan key:generate
./vendor/bin/sail artisan migrate --seed
./vendor/bin/sail artisan passport:install
```

App URL: [http://localhost](http://localhost)

Seeded admin user:

- Email: `test@example.com`
- Password: `password`
- Tenant: `acme`

## API

Base path: `/api/v1`

| Method | Endpoint | Auth | Description |
|--------|----------|------|-------------|
| POST | `/register` | No | Create a user on the default tenant and assign the `user` role |
| POST | `/login` | No | Issue a Passport personal access token |
| GET | `/me` | Bearer | Current user + roles + tenant |
| POST | `/logout` | Bearer | Revoke the current access token |

Example login:

```bash
curl -X POST http://localhost/api/v1/login \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d '{"email":"test@example.com","password":"password"}'
```

## Architecture notes

- **Tenancy**: `TenantContext` is set from the authenticated user via the `tenant` middleware. Models using `BelongsToTenant` are auto-scoped and auto-stamped with `tenant_id`.
- **Auth**: Controllers stay thin. `AuthService` owns registration/login/logout. Validation lives in Form Requests; responses use `UserResource`.
- **RBAC**: Roles `admin` and `user` are seeded. Extend with permissions/policies as product rules harden.
- **Redis**: Default Sail `.env.example` uses Redis for cache, queue, and session. Override locally if needed.

## Testing

```bash
./vendor/bin/sail test
# or, with local PHP:
composer test
```

## Project layout

```text
app/
├── Http/
│   ├── Controllers/Api/AuthController.php
│   ├── Middleware/SetTenantFromAuth.php
│   ├── Requests/Auth/
│   └── Resources/UserResource.php
├── Models/{User,Tenant}.php
├── Repositories/{UserRepository,TenantRepository}.php
├── Services/{AuthService,UserService}.php
├── Support/TenantContext.php
└── Traits/BelongsToTenant.php
database/
├── factories/
└── seeders/{TenantSeeder,RoleSeeder,DatabaseSeeder}.php
routes/api.php
```

## License

MIT
