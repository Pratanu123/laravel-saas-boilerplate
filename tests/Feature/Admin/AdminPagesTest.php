<?php

namespace Tests\Feature\Admin;

use App\Models\Tenant;
use App\Models\User;
use Database\Seeders\PlanSeeder;
use Database\Seeders\RoleSeeder;
use Database\Seeders\TenantSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPagesTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([TenantSeeder::class, RoleSeeder::class, PlanSeeder::class]);

        $this->admin = User::factory()->create([
            'email' => 'ops@example.com',
            'password' => 'password',
        ]);
        $this->admin->assignRole('admin');
    }

    public function test_guest_is_redirected_from_admin_pages(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.tenants.index'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.users.index'))->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_view_tenants_users_and_billing_pages(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.tenants.index'))
            ->assertOk()
            ->assertSee('acme')
            ->assertSee('globex');

        $this->actingAs($this->admin)
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee('ops@example.com');

        $this->actingAs($this->admin)
            ->get(route('admin.billing.plans'))
            ->assertOk()
            ->assertSee('growth');

        $this->actingAs($this->admin)
            ->get(route('admin.billing.subscriptions'))
            ->assertOk();
    }

    public function test_admin_can_suspend_and_activate_tenant(): void
    {
        $tenant = Tenant::query()->where('slug', 'globex')->firstOrFail();

        $this->actingAs($this->admin)
            ->patch(route('admin.tenants.status', $tenant), ['status' => 'suspended'])
            ->assertRedirect();

        $this->assertDatabaseHas('tenants', [
            'id' => $tenant->id,
            'status' => 'suspended',
        ]);

        $this->actingAs($this->admin)
            ->patch(route('admin.tenants.status', $tenant), ['status' => 'active'])
            ->assertRedirect();

        $this->assertDatabaseHas('tenants', [
            'id' => $tenant->id,
            'status' => 'active',
        ]);
    }

    public function test_admin_logout_clears_session(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.logout'))
            ->assertRedirect(route('admin.login'));

        $this->assertGuest();
    }
}
