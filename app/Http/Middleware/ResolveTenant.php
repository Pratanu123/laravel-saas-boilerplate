<?php

namespace App\Http\Middleware;

use App\Services\TenantResolver;
use App\Support\TenantContext;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ResolveTenant
{
    public function __construct(
        private readonly TenantResolver $resolver,
        private readonly TenantContext $tenantContext,
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        $tenant = $this->resolver->resolve($request);

        if ($tenant === null && $request->user()) {
            $request->user()->loadMissing('tenant');
            $tenant = $request->user()->tenant;
        }

        if ($tenant !== null) {
            if (! $tenant->isActive()) {
                return response()->json([
                    'message' => 'Tenant is suspended.',
                ], 403);
            }

            $this->tenantContext->set($tenant);
        }

        return $next($request);
    }
}
