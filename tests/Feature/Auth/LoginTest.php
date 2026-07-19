<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Database\Seeders\RoleSeeder;
use Database\Seeders\TenantSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\InteractsWithPassport;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use InteractsWithPassport;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([TenantSeeder::class, RoleSeeder::class]);
        $this->setUpPassport();
    }

    public function test_user_can_login_and_access_me_endpoint(): void
    {
        $user = User::factory()->create([
            'email' => 'login@example.com',
            'password' => 'password',
        ]);
        $user->assignRole('user');

        $login = $this->postJson('/api/v1/login', [
            'email' => 'login@example.com',
            'password' => 'password',
        ]);

        $login->assertOk()
            ->assertJsonStructure([
                'token_type',
                'access_token',
                'expires_in',
                'user' => ['id', 'email', 'tenant_id', 'roles'],
            ]);

        $token = $login->json('access_token');

        $this->withToken($token)
            ->getJson('/api/v1/me')
            ->assertOk()
            ->assertJsonPath('user.email', 'login@example.com');
    }

    public function test_login_rejects_invalid_credentials(): void
    {
        User::factory()->create([
            'email' => 'login@example.com',
            'password' => 'password',
        ]);

        $this->postJson('/api/v1/login', [
            'email' => 'login@example.com',
            'password' => 'wrong-password',
        ])->assertUnprocessable()
            ->assertJsonValidationErrors(['email']);
    }

    public function test_user_can_logout_and_revoke_token(): void
    {
        $user = User::factory()->create([
            'email' => 'logout@example.com',
            'password' => 'password',
        ]);
        $user->assignRole('user');

        $token = $this->postJson('/api/v1/login', [
            'email' => 'logout@example.com',
            'password' => 'password',
        ])->json('access_token');

        $this->withToken($token)
            ->postJson('/api/v1/logout')
            ->assertOk()
            ->assertJsonPath('message', 'Logged out successfully');

        $this->assertDatabaseHas('oauth_access_tokens', [
            'user_id' => (string) $user->id,
            'revoked' => true,
        ]);

        // Passport's TokenGuard caches the authenticated user for the process lifetime.
        // Clear it between simulated HTTP requests so revocation is re-checked.
        $this->app['auth']->guard('api')->forgetUser();

        $this->withToken($token)
            ->getJson('/api/v1/me')
            ->assertUnauthorized();
    }
}
