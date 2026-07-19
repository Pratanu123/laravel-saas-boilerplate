<?php

namespace Database\Seeders;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            TenantSeeder::class,
            RoleSeeder::class,
            PlanSeeder::class,
        ]);

        $tenant = Tenant::query()->where('slug', 'acme')->firstOrFail();

        $admin = User::factory()->create([
            'tenant_id' => $tenant->id,
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
        ]);
        $admin->assignRole(['admin', 'platform_admin']);

        $member = User::factory()->create([
            'tenant_id' => $tenant->id,
            'name' => 'Acme Member',
            'email' => 'member@example.com',
            'password' => 'password',
        ]);
        $member->assignRole('user');
    }
}
