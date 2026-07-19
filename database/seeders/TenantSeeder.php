<?php

namespace Database\Seeders;

use App\Models\Tenant;
use Illuminate\Database\Seeder;

class TenantSeeder extends Seeder
{
    public function run(): void
    {
        Tenant::query()->updateOrCreate(
            ['slug' => 'acme'],
            [
                'name' => 'Acme Inc',
                'domain' => 'acme.test',
                'status' => 'active',
            ]
        );

        Tenant::query()->updateOrCreate(
            ['slug' => 'globex'],
            [
                'name' => 'Globex Corp',
                'domain' => 'globex.test',
                'status' => 'active',
            ]
        );
    }
}
