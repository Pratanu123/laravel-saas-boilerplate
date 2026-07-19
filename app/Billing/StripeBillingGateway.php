<?php

namespace App\Billing;

use App\Models\Plan;
use App\Models\Tenant;
use RuntimeException;

/**
 * Stripe-ready stub. Wire stripe/stripe-php + Price IDs when you leave local/dev.
 * Keeps the billing boundary stable without forcing live Stripe credentials in CI.
 */
class StripeBillingGateway implements BillingGateway
{
    public function subscribe(Tenant $tenant, Plan $plan): array
    {
        if (! config('billing.stripe.secret')) {
            throw new RuntimeException(
                'Stripe billing is selected but STRIPE_SECRET is empty. Use BILLING_DRIVER=fake locally.'
            );
        }

        throw new RuntimeException(
            'StripeBillingGateway is a boundary stub. Map plan slugs to Stripe Price IDs, then create a Subscription via the Stripe SDK.'
        );
    }

    public function cancel(string $providerSubscriptionId): array
    {
        if (! config('billing.stripe.secret')) {
            throw new RuntimeException(
                'Stripe billing is selected but STRIPE_SECRET is empty. Use BILLING_DRIVER=fake locally.'
            );
        }

        throw new RuntimeException(
            'StripeBillingGateway is a boundary stub. Cancel the Stripe subscription, then sync local status.'
        );
    }
}
