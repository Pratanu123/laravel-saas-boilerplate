<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use App\Support\TenantContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TenantController extends Controller
{
    public function index(TenantContext $tenantContext): View
    {
        $tenantContext->bypass();

        return view('admin.tenants.index', [
            'tenants' => Tenant::query()->withCount('users')->orderBy('name')->paginate(15),
        ]);
    }

    public function updateStatus(Request $request, Tenant $tenant, TenantContext $tenantContext): RedirectResponse
    {
        $tenantContext->bypass();

        $data = $request->validate([
            'status' => ['required', 'in:active,suspended'],
        ]);

        $tenant->update($data);

        return back()->with('status', "Tenant {$tenant->slug} marked {$data['status']}.");
    }
}
