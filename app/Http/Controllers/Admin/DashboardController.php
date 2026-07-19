<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\Tenant;
use App\Models\User;
use App\Support\TenantContext;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(TenantContext $tenantContext): View
    {
        $tenantContext->bypass();

        return view('admin.dashboard', [
            'tenantCount' => Tenant::query()->count(),
            'userCount' => User::query()->count(),
            'planCount' => Plan::query()->where('is_active', true)->count(),
            'activeSubscriptions' => Subscription::query()->whereIn('status', ['active', 'trialing'])->count(),
            'recentTenants' => Tenant::query()->latest()->limit(5)->get(),
        ]);
    }
}
