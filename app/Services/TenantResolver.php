<?php

namespace App\Services;

use App\Models\Tenant;
use App\Repositories\TenantRepository;
use Illuminate\Http\Request;

class TenantResolver
{
    public function __construct(private readonly TenantRepository $tenants) {}

    public function resolve(Request $request): ?Tenant
    {
        if ($tenantId = $request->header('X-Tenant-Id')) {
            return $this->tenants->findById((int) $tenantId);
        }

        if ($slug = $request->header('X-Tenant-Slug')) {
            return $this->tenants->findBySlug($slug);
        }

        if ($domain = $request->getHost()) {
            $byDomain = $this->tenants->findByDomain($domain);
            if ($byDomain !== null) {
                return $byDomain;
            }
        }

        $subdomain = $this->extractSubdomain($request->getHost());
        if ($subdomain !== null) {
            return $this->tenants->findBySlug($subdomain);
        }

        return null;
    }

    private function extractSubdomain(string $host): ?string
    {
        $host = strtolower($host);

        if (in_array($host, ['localhost', '127.0.0.1'], true) || str_contains($host, 'localhost')) {
            return null;
        }

        $parts = explode('.', $host);

        if (count($parts) < 3) {
            return null;
        }

        $subdomain = $parts[0];

        if (in_array($subdomain, ['www', 'api', 'admin'], true)) {
            return null;
        }

        return $subdomain;
    }
}
