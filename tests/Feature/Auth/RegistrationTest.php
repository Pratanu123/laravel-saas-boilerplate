<?php

namespace Tests\Feature\Auth;

use App\Models\Tenant;
use Database\Seeders\RoleSeeder;
use Database\Seeders\TenantSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\InteractsWithPassport;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use InteractsWithPassport;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([TenantSeeder::class, RoleSeeder::class]);
        $this->setUpPassport();
    }

    public function test_user_can_register_against_default_tenant(): void
    {
        $defaultTenant = Tenant::query()->orderBy('id')->firstOrFail();

        $response = $this->postJson('/api/v1/register', [
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertCreated()
            ->assertJsonPath('user.email', 'jane@example.com')
            ->assertJsonPath('user.tenant_id', $defaultTenant->id)
            ->assertJsonPath('user.roles.0', 'user')
            ->assertJsonMissingPath('user.password');

        $this->assertDatabaseHas('users', [
            'email' => 'jane@example.com',
            'tenant_id' => $defaultTenant->id,
        ]);
    }

    public function test_registration_requires_valid_payload(): void
    {
        $this->postJson('/api/v1/register', [
            'name' => '',
            'email' => 'not-an-email',
            'password' => 'short',
        ])->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'email', 'password']);
    }
}
