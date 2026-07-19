<?php

namespace App\Support;

use App\Models\Tenant;
use RuntimeException;

class TenantContext
{
    private ?Tenant $tenant = null;

    private bool $bypassed = false;

    public function set(Tenant $tenant): void
    {
        $this->tenant = $tenant;
        $this->bypassed = false;
    }

    public function clear(): void
    {
        $this->tenant = null;
        $this->bypassed = false;
    }

    public function bypass(bool $bypass = true): void
    {
        $this->bypassed = $bypass;
    }

    public function isBypassed(): bool
    {
        return $this->bypassed;
    }

    public function get(): ?Tenant
    {
        return $this->tenant;
    }

    public function id(): ?int
    {
        return $this->tenant?->id;
    }

    public function check(): bool
    {
        return $this->tenant !== null;
    }

    public function tenantOrFail(): Tenant
    {
        if ($this->tenant === null) {
            throw new RuntimeException('No tenant is set in the current context.');
        }

        return $this->tenant;
    }
}
