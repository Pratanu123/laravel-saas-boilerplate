<?php

namespace App\Billing;

use App\Models\Plan;
use App\Models\Tenant;

interface BillingGateway
{
    /**
     * @return array{provider: string, provider_subscription_id: string, status: string, current_period_ends_at: \DateTimeInterface|null}
     */
    public function subscribe(Tenant $tenant, Plan $plan): array;

    /**
     * @return array{status: string, canceled_at: \DateTimeInterface}
     */
    public function cancel(string $providerSubscriptionId): array;
}
