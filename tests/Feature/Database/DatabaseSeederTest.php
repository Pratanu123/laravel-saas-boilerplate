<?php

namespace Tests\Feature\Database;

use App\Models\Tenant;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seeder_creates_tenants_roles_plans_and_admin_user(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseHas('tenants', ['slug' => 'acme', 'domain' => 'acme.test']);
        $this->assertDatabaseHas('tenants', ['slug' => 'globex']);
        $this->assertDatabaseHas('roles', ['name' => 'admin']);
        $this->assertDatabaseHas('roles', ['name' => 'platform_admin']);
        $this->assertDatabaseHas('roles', ['name' => 'user']);
        $this->assertDatabaseHas('plans', ['slug' => 'growth']);

        $user = User::query()->where('email', 'test@example.com')->first();

        $this->assertNotNull($user);
        $this->assertTrue($user->hasRole('admin'));
        $this->assertTrue($user->hasRole('platform_admin'));
        $this->assertSame(
            Tenant::query()->where('slug', 'acme')->value('id'),
            $user->tenant_id
        );
    }
}
