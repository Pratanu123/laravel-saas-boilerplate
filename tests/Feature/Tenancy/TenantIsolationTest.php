<?php

namespace Tests\Feature\Tenancy;

use App\Models\Tenant;
use App\Models\User;
use App\Support\TenantContext;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TenantIsolationTest extends TestCase
{
    use RefreshDatabase;

    public function test_belongs_to_tenant_scope_hides_other_tenant_users(): void
    {
        $tenantA = Tenant::factory()->create(['slug' => 'tenant-a']);
        $tenantB = Tenant::factory()->create(['slug' => 'tenant-b']);

        $userA = User::factory()->create([
            'tenant_id' => $tenantA->id,
            'email' => 'a@example.com',
        ]);
        User::factory()->create([
            'tenant_id' => $tenantB->id,
            'email' => 'b@example.com',
        ]);

        app(TenantContext::class)->set($tenantA);

        $visibleEmails = User::query()->pluck('email')->all();

        $this->assertSame([$userA->email], $visibleEmails);
        $this->assertDatabaseHas('users', ['email' => 'b@example.com']);
    }
}
