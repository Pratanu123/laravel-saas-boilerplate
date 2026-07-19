<?php

namespace Tests\Feature\Tenancy;

use App\Models\Tenant;
use Database\Seeders\RoleSeeder;
use Database\Seeders\TenantSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesApiUsers;
use Tests\Concerns\InteractsWithPassport;
use Tests\TestCase;

class PlatformAdminTenantAccessTest extends TestCase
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

    public function test_platform_admin_can_access_api_with_other_tenant_header(): void
    {
        $acme = Tenant::query()->where('slug', 'acme')->firstOrFail();
        $globex = Tenant::query()->where('slug', 'globex')->firstOrFail();

        $admin = $this->createApiUser([
            'tenant_id' => $acme->id,
            'email' => 'platform@example.com',
        ], 'platform_admin');

        $this->actingAsApi($admin)
            ->withHeader('X-Tenant-Id', (string) $globex->id)
            ->getJson('/api/v1/me')
            ->assertOk()
            ->assertJsonPath('user.email', 'platform@example.com');
    }
}
