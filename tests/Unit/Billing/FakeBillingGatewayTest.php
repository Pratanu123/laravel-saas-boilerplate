<?php

namespace Tests\Unit\Billing;

use App\Billing\FakeBillingGateway;
use App\Models\Plan;
use App\Models\Tenant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FakeBillingGatewayTest extends TestCase
{
    use RefreshDatabase;

    public function test_subscribe_returns_fake_provider_payload(): void
    {
        $tenant = Tenant::factory()->create();
        $plan = Plan::query()->create([
            'name' => 'Test',
            'slug' => 'test',
            'price_cents' => 1000,
            'currency' => 'USD',
            'interval' => 'month',
            'features' => ['a'],
            'is_active' => true,
        ]);

        $result = app(FakeBillingGateway::class)->subscribe($tenant, $plan);

        $this->assertSame('fake', $result['provider']);
        $this->assertSame('active', $result['status']);
        $this->assertNotEmpty($result['provider_subscription_id']);
        $this->assertNotNull($result['current_period_ends_at']);
    }

    public function test_cancel_marks_subscription_canceled(): void
    {
        $result = app(FakeBillingGateway::class)->cancel('fake_abc');

        $this->assertSame('canceled', $result['status']);
        $this->assertNotNull($result['canceled_at']);
    }
}
