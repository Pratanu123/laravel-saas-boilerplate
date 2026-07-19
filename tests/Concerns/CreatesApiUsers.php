<?php

namespace Tests\Concerns;

use App\Models\Tenant;
use App\Models\User;

trait CreatesApiUsers
{
    protected function createApiUser(array $attributes = [], string $role = 'user'): User
    {
        $user = User::factory()->create(array_merge([
            'password' => 'password',
        ], $attributes));

        $user->assignRole($role);

        return $user;
    }

    protected function apiTokenFor(User $user, string $password = 'password'): string
    {
        return $this->postJson('/api/v1/login', [
            'email' => $user->email,
            'password' => $password,
        ])->json('access_token');
    }

    protected function actingAsApi(User $user, string $password = 'password'): static
    {
        return $this->withToken($this->apiTokenFor($user, $password));
    }

    protected function defaultTenant(): Tenant
    {
        return Tenant::query()->where('slug', 'acme')->firstOrFail();
    }
}
