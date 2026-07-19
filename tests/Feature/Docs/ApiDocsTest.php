<?php

namespace Tests\Feature\Docs;

use Tests\TestCase;

class ApiDocsTest extends TestCase
{
    public function test_swagger_ui_is_available(): void
    {
        $this->get('/docs/api')->assertOk();
    }

    public function test_openapi_document_is_available(): void
    {
        $this->getJson('/docs/api.json')
            ->assertOk()
            ->assertJsonPath('openapi', fn ($version) => str_starts_with((string) $version, '3.'));
    }
}
