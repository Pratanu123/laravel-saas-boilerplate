<?php

namespace Tests\Feature\Tenancy;

use App\Models\Plan;
use App\Models\Subscription;
use App\Models\Tenant;
use App\Support\TenantContext;
use Database\Seeders\PlanSeeder;
use Database\Seeders\TenantSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SubscriptionIsolationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([TenantSeeder::class, PlanSeeder::class]);
    }

    public function test_subscription_global_scope_hides_other_tenant_rows(): void
    {
        $acme = Tenant::query()->where('slug', 'acme')->firstOrFail();
        $globex = Tenant::query()->where('slug', 'globex')->firstOrFail();
        $plan = Plan::query()->where('slug', 'growth')->firstOrFail();

        Subscription::query()->create([
            'tenant_id' => $acme->id,
            'plan_id' => $plan->id,
            'status' => 'active',
            'provider' => 'fake',
            'provider_subscription_id' => 'fake_acme',
            'current_period_ends_at' => now()->addMonth(),
        ]);

        Subscription::query()->create([
            'tenant_id' => $globex->id,
            'plan_id' => $plan->id,
            'status' => 'active',
            'provider' => 'fake',
            'provider_subscription_id' => 'fake_globex',
            'current_period_ends_at' => now()->addMonth(),
        ]);

        app(TenantContext::class)->set($acme);

        $visible = Subscription::query()->pluck('provider_subscription_id')->all();

        $this->assertSame(['fake_acme'], $visible);
    }
}
