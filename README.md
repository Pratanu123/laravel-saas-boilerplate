# Laravel SaaS Boilerplate

Engineer-to-engineer notes for a **Laravel 13** multi-tenant API starter with billing, OpenAPI docs, and a landlord admin console.

Maintainer: [Pratanu Khajanchi](https://github.com/Pratanu123) (8+ years backend — Laravel, Golang, distributed systems).

---

## Problem statement

Most “SaaS boilerplates” advertise tenancy, RBAC, billing, and docs — then ship a skeleton where:

- autoload paths are wrong
- registration cannot persist `tenant_id`
- RBAC is called but not installed
- Redis is in Docker but never selected
- README oversells features that do not exist

This repo’s job is narrower and honest:

> Give a senior Laravel engineer a **shared-database multi-tenant API** on **Laravel 13 / PHP 8.3+** with auth, roles, tenant resolution, a billing boundary, generated OpenAPI, and a small admin UI — all runnable under Sail, with tests that fail if the wiring regresses.

It is not a full product. It is a durable starting spine.

---

## Requirements

| Requirement | Version |
|-------------|---------|
| PHP | **8.3+** (8.4 via Sail image) |
| Laravel | **13.x** |
| Composer | 2.x |
| Docker Desktop | required for Sail |

---

## Stack (pinned intent)

| Package | Constraint / role |
|---------|-------------------|
| `laravel/framework` | `^13.0` |
| `laravel/passport` | `^13.7` — API personal access tokens |
| `laravel/tinker` | `^3.0` |
| `spatie/laravel-permission` | `^8.3` — RBAC |
| `dedoc/scramble` | OpenAPI UI at `/docs/api` |
| `phpunit/phpunit` | `^12.5` |
| Sail | MySQL 8 + Redis 7 (cache / queue / session) |

---

## What you get

| Area | Implementation |
|------|----------------|
| Runtime | Laravel 13 / PHP 8.3+, Sail (MySQL + Redis) |
| Auth | Laravel Passport personal access tokens |
| RBAC | Spatie Permission (`platform_admin`, `admin`, `user`) |
| Tenancy | Shared DB + `tenant_id`, header/domain/subdomain resolution, mismatch checks, suspend |
| Billing | Plans + subscriptions, `BillingGateway` (`fake` default, `stripe` stub) |
| Docs | Scramble OpenAPI UI at `/docs/api` |
| Admin | Session Blade console at `/admin` |

---

## Architecture

### Request path

```mermaid
flowchart LR
  Client[API client] --> Gateway[Laravel 13 API /api/v1]
  Gateway --> Auth[Passport auth:api]
  Auth --> Resolve[ResolveTenant]
  Resolve --> Match[EnsureTenantMatchesUser]
  Match --> Ctrl[Controller]
  Ctrl --> Svc[Service]
  Svc --> Repo[Repository / Eloquent]
  Svc --> Bill[BillingGateway]
  Repo --> DB[(MySQL)]
  Bill --> Fake[FakeBillingGateway]
  Bill --> Stripe[StripeBillingGateway stub]
```

### Tenancy model

Shared database, row-level isolation via `tenant_id`.

Resolution order in `ResolveTenant`:

1. `X-Tenant-Id`
2. `X-Tenant-Slug`
3. exact `Host` match on `tenants.domain`
4. subdomain → slug (skips `www` / `api` / `admin`)
5. fallback: authenticated user’s tenant

Then `EnsureTenantMatchesUser` rejects cross-tenant header spoofing unless the user has `platform_admin`.

```mermaid
sequenceDiagram
  participant C as Client
  participant M as ResolveTenant
  participant X as EnsureTenantMatchesUser
  participant A as App

  C->>M: Bearer + X-Tenant-Slug
  M->>M: Load tenant / check active
  M->>X: TenantContext set
  X->>X: user.tenant_id == context?
  alt mismatch and not platform_admin
    X-->>C: 403 Tenant mismatch
  else ok
    X->>A: Controllers / services
    A-->>C: JSON
  end
```

### Billing boundary

Controllers never talk to Stripe directly. `BillingService` owns subscribe/cancel; `BillingGateway` is swappable.

```mermaid
classDiagram
  class BillingController
  class BillingService
  class BillingGateway {
    <<interface>>
    +subscribe(Tenant, Plan)
    +cancel(providerSubscriptionId)
  }
  class FakeBillingGateway
  class StripeBillingGateway

  BillingController --> BillingService
  BillingService --> BillingGateway
  BillingGateway <|.. FakeBillingGateway
  BillingGateway <|.. StripeBillingGateway
```

Local/CI: `BILLING_DRIVER=fake`.  
Production: implement Price ID mapping inside `StripeBillingGateway`, set `BILLING_DRIVER=stripe`.

---

## Quick start (Sail)

```bash
git clone https://github.com/Pratanu123/laravel-saas-boilerplate.git
cd laravel-saas-boilerplate

# Bootstrap vendor (PHP 8.4 Sail composer image; app requires PHP 8.3+)
docker run --rm -u "$(id -u):$(id -g)" -v "$(pwd):/var/www/html" -w /var/www/html \
  laravelsail/php84-composer:latest composer install --ignore-platform-reqs

cp .env.example .env
./vendor/bin/sail up -d
./vendor/bin/sail artisan key:generate
./vendor/bin/sail artisan migrate --seed
./vendor/bin/sail artisan passport:install

# Confirm stack
./vendor/bin/sail artisan --version   # Laravel Framework 13.x
```

| Surface | URL |
|---------|-----|
| App | http://localhost |
| Admin | http://localhost/admin/login |
| Swagger UI | http://localhost/docs/api |
| OpenAPI JSON | http://localhost/docs/api.json |

Seeded operator:

- Email: `test@example.com`
- Password: `password`
- Roles: `admin`, `platform_admin`
- Tenant: `acme` (`acme.test`)

---

## API surface (`/api/v1`)

| Method | Path | Auth | Notes |
|--------|------|------|-------|
| POST | `/register` | no | Creates user on default active tenant + `user` role |
| POST | `/login` | no | Returns PAT + user |
| GET | `/me` | bearer | Current user/roles/tenant |
| POST | `/logout` | bearer | Revokes current token |
| GET | `/billing/plans` | no | Active plan catalog |
| GET | `/billing/subscription` | bearer + tenant | Current subscription |
| POST | `/billing/subscribe` | bearer + tenant | `{ "plan": "growth" }` |
| POST | `/billing/cancel` | bearer + tenant | Cancels active subscription |

Tenant headers (optional if user already belongs to tenant):

```http
X-Tenant-Slug: acme
X-Tenant-Id: 1
```

Example:

```bash
TOKEN=$(curl -s -X POST http://localhost/api/v1/login \
  -H 'Accept: application/json' \
  -H 'Content-Type: application/json' \
  -d '{"email":"test@example.com","password":"password"}' | jq -r .access_token)

curl -s http://localhost/api/v1/billing/plans -H "Accept: application/json" | jq

curl -s -X POST http://localhost/api/v1/billing/subscribe \
  -H "Authorization: Bearer $TOKEN" \
  -H "X-Tenant-Slug: acme" \
  -H "Content-Type: application/json" \
  -d '{"plan":"growth"}' | jq
```

---

## Admin UI

Blade console for landlord operations (not a customer app):

- Dashboard counts
- Tenant activate/suspend
- Cross-tenant user directory
- Plan + subscription inspection

Auth is session-based (`auth` + `admin` middleware). API remains token-based.

---

## Design decisions (why this shape)

1. **Laravel 13 baseline** — PHP 8.3+, current first-party package line (Passport 13 / Tinker 3 / PHPUnit 12), hyphenated cache/session prefixes, hardened cache unserialization defaults.
2. **Shared DB tenancy first** — fastest path for most B2B SaaS; database-per-tenant can come later behind the same `TenantContext`.
3. **Passport over Sanctum** — explicit OAuth2/token model for API products; Sanctum removed to avoid dual-auth confusion.
4. **Billing gateway, not Cashier yet** — keep domain tables and tests green without Stripe credentials; Cashier can replace the gateway later without rewriting controllers.
5. **Scramble for OpenAPI** — docs track real routes instead of rotting annotation blocks.
6. **Thin admin UI in Blade** — enough for ops/demo; not a second SPA to maintain.

---

## Project layout

```text
app/
├── Billing/                 # Fake + Stripe gateway boundary
├── Http/
│   ├── Controllers/Api|Admin
│   ├── Middleware/          # ResolveTenant, match, admin
│   ├── Requests/
│   └── Resources/
├── Models/                  # User, Tenant, Plan, Subscription
├── Repositories/
├── Services/                # Auth, Billing, TenantResolver, User
├── Support/TenantContext.php
└── Traits/BelongsToTenant.php
resources/views/admin/       # Landlord console
routes/{api,web}.php
tests/Feature/{Auth,Billing,Tenancy,Admin,Docs,Database}
```

---

## Testing / CI

```bash
./vendor/bin/sail test
# or
composer test
composer lint
```

GitHub Actions (PHP 8.4) runs Pint + PHPUnit 12 on PRs.

---

## Extending

- **Real Stripe**: map `plans.slug` → Price IDs in `StripeBillingGateway`, add webhook controller, set `BILLING_DRIVER=stripe`.
- **Customer app UI**: keep `/admin` landlord-only; build tenant app separately against `/api/v1`.
- **Harder tenancy**: add unique `(tenant_id, email)`, queue tenant stamping, and Octane-safe context reset.

---

## License

MIT
