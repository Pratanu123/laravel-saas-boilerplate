<?php

namespace Tests\Unit\Services;

use App\Models\Tenant;
use App\Models\User;
use App\Services\UserService;
use App\Support\TenantContext;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use RuntimeException;
use Tests\TestCase;

class UserServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_requires_tenant_context(): void
    {
        $this->expectException(RuntimeException::class);

        app(UserService::class)->getAllUsers();
    }

    public function test_lists_users_for_current_tenant_and_caches_result(): void
    {
        $tenant = Tenant::factory()->create();
        $other = Tenant::factory()->create();

        User::factory()->create([
            'tenant_id' => $tenant->id,
            'email' => 'a@example.com',
        ]);
        User::factory()->create([
            'tenant_id' => $other->id,
            'email' => 'b@example.com',
        ]);

        app(TenantContext::class)->set($tenant);

        Cache::flush();

        $users = app(UserService::class)->getAllUsers();

        $this->assertCount(1, $users);
        $this->assertSame('a@example.com', $users->first()->email);
        $this->assertTrue(Cache::has("tenant:{$tenant->id}:users.all"));
    }
}
