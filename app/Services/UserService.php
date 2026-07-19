<?php

namespace App\Services;

use App\Repositories\UserRepository;
use App\Support\TenantContext;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;
use RuntimeException;

class UserService
{
    public function __construct(
        private readonly UserRepository $userRepo,
        private readonly TenantContext $tenantContext,
    ) {
    }

    /**
     * @return Collection<int, \App\Models\User>
     */
    public function getAllUsers(): Collection
    {
        $tenantId = $this->tenantContext->id();

        if ($tenantId === null) {
            throw new RuntimeException('Tenant context is required to list users.');
        }

        $cacheKey = "tenant:{$tenantId}:users.all";

        return Cache::remember($cacheKey, now()->addMinutes(10), function () use ($tenantId) {
            return $this->userRepo->getAllForTenant($tenantId);
        });
    }
}
