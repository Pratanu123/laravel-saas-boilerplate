<?php

namespace Tests\Feature\Billing;

use App\Models\Plan;
use App\Models\User;
use Database\Seeders\PlanSeeder;
use Database\Seeders\RoleSeeder;
use Database\Seeders\TenantSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\InteractsWithPassport;
use Tests\TestCase;

class BillingTest extends TestCase
{
    use InteractsWithPassport;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([TenantSeeder::class, RoleSeeder::class, PlanSeeder::class]);
        $this->setUpPassport();
    }

    public function test_plans_are_publicly_listable(): void
    {
        $this->getJson('/api/v1/billing/plans')
            ->assertOk()
            ->assertJsonPath('data.0.slug', 'starter')
            ->assertJsonStructure([
                'data' => [['id', 'name', 'slug', 'price_cents', 'features']],
            ]);
    }

    public function test_tenant_can_subscribe_and_cancel(): void
    {
        $user = User::factory()->create(['password' => 'password']);
        $user->assignRole('user');

        $token = $this->postJson('/api/v1/login', [
            'email' => $user->email,
            'password' => 'password',
        ])->json('access_token');

        $this->withToken($token)
            ->postJson('/api/v1/billing/subscribe', ['plan' => 'growth'])
            ->assertCreated()
            ->assertJsonPath('data.status', 'active')
            ->assertJsonPath('data.plan.slug', 'growth');

        $this->assertDatabaseHas('subscriptions', [
            'tenant_id' => $user->tenant_id,
            'plan_id' => Plan::query()->where('slug', 'growth')->value('id'),
            'status' => 'active',
        ]);

        $this->app['auth']->guard('api')->forgetUser();

        $this->withToken($token)
            ->postJson('/api/v1/billing/cancel')
            ->assertOk()
            ->assertJsonPath('data.status', 'canceled');
    }
}
