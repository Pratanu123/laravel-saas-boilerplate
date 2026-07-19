<?php

namespace Tests\Unit\Support;

use App\Models\Tenant;
use App\Support\TenantContext;
use Illuminate\Foundation\Testing\RefreshDatabase;
use RuntimeException;
use Tests\TestCase;

class TenantContextTest extends TestCase
{
    use RefreshDatabase;

    public function test_set_get_and_clear(): void
    {
        $tenant = Tenant::factory()->create();
        $context = app(TenantContext::class);

        $context->set($tenant);

        $this->assertTrue($context->check());
        $this->assertSame($tenant->id, $context->id());
        $this->assertSame($tenant->id, $context->tenantOrFail()->id);

        $context->clear();

        $this->assertFalse($context->check());
        $this->assertNull($context->id());
    }

    public function test_tenant_or_fail_without_context(): void
    {
        $this->expectException(RuntimeException::class);

        app(TenantContext::class)->tenantOrFail();
    }

    public function test_bypass_flag(): void
    {
        $context = app(TenantContext::class);

        $this->assertFalse($context->isBypassed());

        $context->bypass();

        $this->assertTrue($context->isBypassed());

        $context->clear();

        $this->assertFalse($context->isBypassed());
    }
}
