<?php

namespace Tests\Feature\Auth;

use Database\Seeders\RoleSeeder;
use Database\Seeders\TenantSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesApiUsers;
use Tests\Concerns\InteractsWithPassport;
use Tests\TestCase;

class MeEndpointTest extends TestCase
{
    use CreatesApiUsers;
    use InteractsWithPassport;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([TenantSeeder::class, RoleSeeder::class]);
        $this->setUpPassport();
    }

    public function test_me_requires_authentication(): void
    {
        $this->getJson('/api/v1/me')->assertUnauthorized();
    }

    public function test_me_returns_roles_and_tenant_without_password(): void
    {
        $user = $this->createApiUser([
            'tenant_id' => $this->defaultTenant()->id,
            'email' => 'me@example.com',
        ]);

        $this->actingAsApi($user)
            ->getJson('/api/v1/me')
            ->assertOk()
            ->assertJsonPath('user.email', 'me@example.com')
            ->assertJsonPath('user.tenant.slug', 'acme')
            ->assertJsonPath('user.roles.0', 'user')
            ->assertJsonMissingPath('user.password')
            ->assertJsonMissingPath('data.user.password');
    }

    public function test_logout_requires_authentication(): void
    {
        $this->postJson('/api/v1/logout')->assertUnauthorized();
    }
}
