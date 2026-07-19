<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\TenantContext;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(TenantContext $tenantContext): View
    {
        $tenantContext->bypass();

        return view('admin.users.index', [
            'users' => User::query()
                ->with(['tenant', 'roles'])
                ->orderBy('name')
                ->paginate(20),
        ]);
    }
}
