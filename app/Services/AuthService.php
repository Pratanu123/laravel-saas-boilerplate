<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\TenantRepository;
use App\Repositories\UserRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthService
{
    public function __construct(
        private readonly UserRepository $userRepo,
        private readonly TenantRepository $tenantRepo,
    ) {
    }

    public function register(array $data): User
    {
        return DB::transaction(function () use ($data): User {
            $tenant = $this->tenantRepo->getDefaultTenant();

            $user = $this->userRepo->create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
                'tenant_id' => $tenant->id,
            ]);

            $user->assignRole('user');

            return $user->load('roles');
        });
    }

    /**
     * @return array{user: User, token_type: string, access_token: string, expires_in: int|null}
     */
    public function login(array $credentials): array
    {
        $user = $this->userRepo->findByEmail($credentials['email']);

        if ($user === null || ! Hash::check($credentials['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        $token = $user->createToken('api');

        return [
            'user' => $user->load('roles', 'tenant'),
            'token_type' => $token->tokenType ?? 'Bearer',
            'access_token' => $token->accessToken,
            'expires_in' => $token->expiresIn,
        ];
    }

    public function logout(User $user): void
    {
        $token = $user->currentAccessToken();

        if ($token !== null) {
            $token->revoke();
        }
    }
}
