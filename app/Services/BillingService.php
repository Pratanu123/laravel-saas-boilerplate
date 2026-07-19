<?php

namespace App\Services;

use App\Billing\BillingGateway;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\Tenant;
use App\Support\TenantContext;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BillingService
{
    public function __construct(
        private readonly BillingGateway $billingGateway,
        private readonly TenantContext $tenantContext,
    ) {}

    /**
     * @return Collection<int, Plan>
     */
    public function listActivePlans(): Collection
    {
        return Plan::query()
            ->where('is_active', true)
            ->orderBy('price_cents')
            ->get();
    }

    public function currentSubscription(?Tenant $tenant = null): ?Subscription
    {
        $tenant ??= $this->tenantContext->tenantOrFail();

        return Subscription::query()
            ->with('plan')
            ->where('tenant_id', $tenant->id)
            ->whereIn('status', ['active', 'trialing'])
            ->latest('id')
            ->first();
    }

    public function subscribe(string $planSlug, ?Tenant $tenant = null): Subscription
    {
        $tenant ??= $this->tenantContext->tenantOrFail();

        $plan = Plan::query()
            ->where('slug', $planSlug)
            ->where('is_active', true)
            ->first();

        if ($plan === null) {
            throw ValidationException::withMessages([
                'plan' => ['The selected plan is invalid.'],
            ]);
        }

        if ($this->currentSubscription($tenant) !== null) {
            throw ValidationException::withMessages([
                'plan' => ['Tenant already has an active subscription. Cancel it before switching plans.'],
            ]);
        }

        return DB::transaction(function () use ($tenant, $plan): Subscription {
            $providerResult = $this->billingGateway->subscribe($tenant, $plan);

            return Subscription::query()->create([
                'tenant_id' => $tenant->id,
                'plan_id' => $plan->id,
                'status' => $providerResult['status'],
                'provider' => $providerResult['provider'],
                'provider_subscription_id' => $providerResult['provider_subscription_id'],
                'current_period_ends_at' => $providerResult['current_period_ends_at'],
            ]);
        });
    }

    public function cancel(?Tenant $tenant = null): Subscription
    {
        $tenant ??= $this->tenantContext->tenantOrFail();
        $subscription = $this->currentSubscription($tenant);

        if ($subscription === null) {
            throw ValidationException::withMessages([
                'subscription' => ['No active subscription to cancel.'],
            ]);
        }

        $providerResult = $this->billingGateway->cancel(
            (string) $subscription->provider_subscription_id
        );

        $subscription->forceFill([
            'status' => $providerResult['status'],
            'canceled_at' => $providerResult['canceled_at'],
        ])->save();

        return $subscription->load('plan');
    }
}
