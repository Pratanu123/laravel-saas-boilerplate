<?php

namespace App\Billing;

use App\Models\Plan;
use App\Models\Tenant;
use Illuminate\Support\Str;

class FakeBillingGateway implements BillingGateway
{
    public function subscribe(Tenant $tenant, Plan $plan): array
    {
        return [
            'provider' => 'fake',
            'provider_subscription_id' => 'fake_'.Str::lower(Str::random(24)),
            'status' => 'active',
            'current_period_ends_at' => now()->addMonth(),
        ];
    }

    public function cancel(string $providerSubscriptionId): array
    {
        return [
            'status' => 'canceled',
            'canceled_at' => now(),
        ];
    }
}
