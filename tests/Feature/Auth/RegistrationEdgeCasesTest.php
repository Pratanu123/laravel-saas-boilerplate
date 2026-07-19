<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Database\Seeders\RoleSeeder;
use Database\Seeders\TenantSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\InteractsWithPassport;
use Tests\TestCase;

class RegistrationEdgeCasesTest extends TestCase
{
    use InteractsWithPassport;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([TenantSeeder::class, RoleSeeder::class]);
        $this->setUpPassport();
    }

    public function test_registration_rejects_duplicate_email(): void
    {
        User::factory()->create([
            'email' => 'taken@example.com',
        ]);

        $this->postJson('/api/v1/register', [
            'name' => 'Someone Else',
            'email' => 'taken@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertUnprocessable()
            ->assertJsonValidationErrors(['email']);
    }

    public function test_registration_requires_password_confirmation(): void
    {
        $this->postJson('/api/v1/register', [
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'password' => 'password123',
        ])->assertUnprocessable()
            ->assertJsonValidationErrors(['password']);
    }

    public function test_registered_user_password_is_hashed(): void
    {
        $this->postJson('/api/v1/register', [
            'name' => 'Hashed User',
            'email' => 'hashed@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertCreated();

        $user = User::query()->where('email', 'hashed@example.com')->firstOrFail();

        $this->assertNotSame('password123', $user->password);
        $this->assertTrue(password_verify('password123', $user->password));
    }
}
