<?php

namespace Tests\Feature\Health;

use Tests\TestCase;

class HealthCheckTest extends TestCase
{
    public function test_application_health_endpoint_is_ok(): void
    {
        $this->get('/up')->assertOk();
    }

    public function test_welcome_page_is_ok(): void
    {
        $this->get('/')->assertOk();
    }
}
