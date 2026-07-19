<?php

namespace App\Http\Middleware;

use App\Support\TenantContext;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTenantMatchesUser
{
    public function __construct(private readonly TenantContext $tenantContext) {}

    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        $tenantId = $this->tenantContext->id();

        if ($user === null || $tenantId === null) {
            return response()->json(['message' => 'Tenant context is required.'], 400);
        }

        if ((int) $user->tenant_id !== (int) $tenantId && ! $user->hasRole('platform_admin')) {
            return response()->json(['message' => 'Tenant mismatch for authenticated user.'], 403);
        }

        return $next($request);
    }
}
