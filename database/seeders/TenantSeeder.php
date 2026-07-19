<?php

namespace Database\Seeders;

use App\Models\Tenant;
use Illuminate\Database\Seeder;

class TenantSeeder extends Seeder
{
    public function run(): void
    {
        Tenant::query()->firstOrCreate(
            ['slug' => 'acme'],
            ['name' => 'Acme Inc']
        );

        Tenant::query()->firstOrCreate(
            ['slug' => 'globex'],
            ['name' => 'Globex Corp']
        );
    }
}
