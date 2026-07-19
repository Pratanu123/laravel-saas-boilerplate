<?php

namespace Tests\Feature\Tenancy;

use App\Models\Tenant;
use App\Services\TenantResolver;
use Database\Seeders\TenantSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Tests\TestCase;

class TenantResolverTest extends TestCase
{
    use RefreshDatabase;

    private TenantResolver $resolver;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(TenantSeeder::class);
        $this->resolver = app(TenantResolver::class);
    }

    public function test_resolves_by_tenant_id_header(): void
    {
        $tenant = Tenant::query()->where('slug', 'acme')->firstOrFail();
        $request = Request::create('/', 'GET', server: [
            'HTTP_X_TENANT_ID' => (string) $tenant->id,
        ]);

        $this->assertSame($tenant->id, $this->resolver->resolve($request)?->id);
    }

    public function test_resolves_by_tenant_slug_header(): void
    {
        $request = Request::create('/', 'GET', server: [
            'HTTP_X_TENANT_SLUG' => 'globex',
        ]);

        $this->assertSame('globex', $this->resolver->resolve($request)?->slug);
    }

    public function test_resolves_by_exact_domain(): void
    {
        $request = Request::create('http://acme.test/', 'GET');

        $this->assertSame('acme', $this->resolver->resolve($request)?->slug);
    }

    public function test_resolves_by_subdomain_slug(): void
    {
        Tenant::query()->where('slug', 'acme')->update(['domain' => null]);

        $request = Request::create('http://acme.example.com/', 'GET');

        $this->assertSame('acme', $this->resolver->resolve($request)?->slug);
    }

    public function test_ignores_reserved_subdomains(): void
    {
        $request = Request::create('http://www.example.com/', 'GET');

        $this->assertNull($this->resolver->resolve($request));
    }

    public function test_returns_null_for_localhost(): void
    {
        $request = Request::create('http://localhost/', 'GET');

        $this->assertNull($this->resolver->resolve($request));
    }
}
