<?php

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Seeder;

class PlanSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            [
                'name' => 'Starter',
                'slug' => 'starter',
                'price_cents' => 0,
                'currency' => 'USD',
                'interval' => 'month',
                'features' => ['1 workspace', 'Email support'],
                'is_active' => true,
            ],
            [
                'name' => 'Growth',
                'slug' => 'growth',
                'price_cents' => 4900,
                'currency' => 'USD',
                'interval' => 'month',
                'features' => ['Unlimited users', 'Priority support', 'Audit log'],
                'is_active' => true,
            ],
            [
                'name' => 'Scale',
                'slug' => 'scale',
                'price_cents' => 14900,
                'currency' => 'USD',
                'interval' => 'month',
                'features' => ['SSO', 'Dedicated CSM', 'Custom limits'],
                'is_active' => true,
            ],
        ];

        foreach ($plans as $plan) {
            Plan::query()->updateOrCreate(['slug' => $plan['slug']], $plan);
        }
    }
}
