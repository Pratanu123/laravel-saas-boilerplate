<?php

namespace Tests\Feature\Tenancy;

use App\Models\Tenant;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Database\Seeders\TenantSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\InteractsWithPassport;
use Tests\TestCase;

class TenantResolutionTest extends TestCase
{
    use InteractsWithPassport;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([TenantSeeder::class, RoleSeeder::class]);
        $this->setUpPassport();
    }

    public function test_x_tenant_slug_header_sets_context_for_authenticated_requests(): void
    {
        $acme = Tenant::query()->where('slug', 'acme')->firstOrFail();
        $user = User::factory()->create([
            'tenant_id' => $acme->id,
            'password' => 'password',
        ]);
        $user->assignRole('user');

        $token = $this->postJson('/api/v1/login', [
            'email' => $user->email,
            'password' => 'password',
        ])->json('access_token');

        $this->withToken($token)
            ->withHeader('X-Tenant-Slug', 'acme')
            ->getJson('/api/v1/me')
            ->assertOk()
            ->assertJsonPath('user.tenant.slug', 'acme');
    }

    public function test_tenant_mismatch_is_rejected(): void
    {
        $acme = Tenant::query()->where('slug', 'acme')->firstOrFail();
        $globex = Tenant::query()->where('slug', 'globex')->firstOrFail();

        $user = User::factory()->create([
            'tenant_id' => $acme->id,
            'password' => 'password',
        ]);
        $user->assignRole('user');

        $token = $this->postJson('/api/v1/login', [
            'email' => $user->email,
            'password' => 'password',
        ])->json('access_token');

        $this->withToken($token)
            ->withHeader('X-Tenant-Id', (string) $globex->id)
            ->getJson('/api/v1/me')
            ->assertForbidden()
            ->assertJsonPath('message', 'Tenant mismatch for authenticated user.');
    }

    public function test_suspended_tenant_cannot_use_api(): void
    {
        $tenant = Tenant::factory()->suspended()->create();
        $user = User::factory()->create([
            'tenant_id' => $tenant->id,
            'password' => 'password',
        ]);
        $user->assignRole('user');

        $token = $this->postJson('/api/v1/login', [
            'email' => $user->email,
            'password' => 'password',
        ])->json('access_token');

        $this->withToken($token)
            ->getJson('/api/v1/me')
            ->assertForbidden()
            ->assertJsonPath('message', 'Tenant is suspended.');
    }
}
