<?php

namespace Tests\Feature\Billing;

use App\Models\Plan;
use Database\Seeders\PlanSeeder;
use Database\Seeders\RoleSeeder;
use Database\Seeders\TenantSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesApiUsers;
use Tests\Concerns\InteractsWithPassport;
use Tests\TestCase;

class BillingEdgeCasesTest extends TestCase
{
    use CreatesApiUsers;
    use InteractsWithPassport;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([TenantSeeder::class, RoleSeeder::class, PlanSeeder::class]);
        $this->setUpPassport();
    }

    public function test_subscribe_requires_authentication(): void
    {
        $this->postJson('/api/v1/billing/subscribe', ['plan' => 'growth'])
            ->assertUnauthorized();
    }

    public function test_subscribe_rejects_unknown_plan(): void
    {
        $user = $this->createApiUser(['tenant_id' => $this->defaultTenant()->id]);

        $this->actingAsApi($user)
            ->postJson('/api/v1/billing/subscribe', ['plan' => 'does-not-exist'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['plan']);
    }

    public function test_cannot_subscribe_twice_without_canceling(): void
    {
        $user = $this->createApiUser(['tenant_id' => $this->defaultTenant()->id]);

        $this->actingAsApi($user)
            ->postJson('/api/v1/billing/subscribe', ['plan' => 'growth'])
            ->assertCreated();

        $this->app['auth']->guard('api')->forgetUser();

        $this->actingAsApi($user)
            ->postJson('/api/v1/billing/subscribe', ['plan' => 'scale'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['plan']);
    }

    public function test_cancel_without_subscription_fails(): void
    {
        $user = $this->createApiUser(['tenant_id' => $this->defaultTenant()->id]);

        $this->actingAsApi($user)
            ->postJson('/api/v1/billing/cancel')
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['subscription']);
    }

    public function test_current_subscription_endpoint_returns_active_plan(): void
    {
        $user = $this->createApiUser(['tenant_id' => $this->defaultTenant()->id]);

        $this->actingAsApi($user)
            ->postJson('/api/v1/billing/subscribe', ['plan' => 'starter'])
            ->assertCreated();

        $this->app['auth']->guard('api')->forgetUser();

        $this->actingAsApi($user)
            ->getJson('/api/v1/billing/subscription')
            ->assertOk()
            ->assertJsonPath('data.status', 'active')
            ->assertJsonPath('data.plan.slug', 'starter')
            ->assertJsonPath('data.plan.id', Plan::query()->where('slug', 'starter')->value('id'));
    }

    public function test_current_subscription_is_null_when_none_exists(): void
    {
        $user = $this->createApiUser(['tenant_id' => $this->defaultTenant()->id]);

        $this->actingAsApi($user)
            ->getJson('/api/v1/billing/subscription')
            ->assertOk()
            ->assertJsonPath('data', null);
    }

    public function test_inactive_plans_are_not_listed(): void
    {
        Plan::query()->where('slug', 'scale')->update(['is_active' => false]);

        $slugs = collect($this->getJson('/api/v1/billing/plans')->json('data'))
            ->pluck('slug')
            ->all();

        $this->assertContains('starter', $slugs);
        $this->assertContains('growth', $slugs);
        $this->assertNotContains('scale', $slugs);
    }
}
