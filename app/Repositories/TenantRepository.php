<?php

namespace App\Repositories;

use App\Models\Tenant;
use RuntimeException;

class TenantRepository
{
    public function findBySlug(string $slug): ?Tenant
    {
        return Tenant::query()->where('slug', $slug)->first();
    }

    public function findById(int $id): ?Tenant
    {
        return Tenant::query()->find($id);
    }

    public function create(array $data): Tenant
    {
        return Tenant::query()->create($data);
    }

    public function getDefaultTenant(): Tenant
    {
        $tenant = Tenant::query()->orderBy('id')->first();

        if ($tenant === null) {
            throw new RuntimeException('No default tenant is available. Run database seeders first.');
        }

        return $tenant;
    }
}
