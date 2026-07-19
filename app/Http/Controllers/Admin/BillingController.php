<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use App\Models\Subscription;
use App\Support\TenantContext;
use Illuminate\View\View;

class BillingController extends Controller
{
    public function plans(TenantContext $tenantContext): View
    {
        $tenantContext->bypass();

        return view('admin.billing.plans', [
            'plans' => Plan::query()->orderBy('price_cents')->get(),
        ]);
    }

    public function subscriptions(TenantContext $tenantContext): View
    {
        $tenantContext->bypass();

        return view('admin.billing.subscriptions', [
            'subscriptions' => Subscription::query()
                ->with(['tenant', 'plan'])
                ->latest()
                ->paginate(20),
        ]);
    }
}
