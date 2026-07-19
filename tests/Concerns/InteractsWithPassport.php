<?php

namespace Tests\Concerns;

use Laravel\Passport\ClientRepository;
use Laravel\Passport\Passport;

trait InteractsWithPassport
{
    protected function setUpPassport(): void
    {
        if (! file_exists(storage_path('oauth-private.key'))) {
            $this->artisan('passport:keys', ['--force' => true]);
        }

        app(ClientRepository::class)->createPersonalAccessGrantClient('Testing Personal Access Client', 'users');

        Passport::tokensExpireIn(now()->addHour());
        Passport::personalAccessTokensExpireIn(now()->addHour());
    }
}
