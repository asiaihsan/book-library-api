<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Tests run in the "testing" environment (not "local"),
 * so Scramble uses the viewApiDocs gate, like in production.
 */
class ApiDocsTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_open_the_docs(): void
    {
        $this->get('/docs/api')->assertForbidden();
        $this->get('/docs/api.json')->assertForbidden();
    }

    public function test_normal_user_cannot_open_the_docs(): void
    {
        $user = User::factory()->create(['email' => 'reader@library.test']);

        $this->actingAs($user)->get('/docs/api')->assertForbidden();
    }

    public function test_admin_can_open_the_docs_and_the_openapi_json(): void
    {
        $admin = User::factory()->create(['email' => 'admin@library.test']);

        $this->actingAs($admin)->get('/docs/api')->assertOk();

        // Scramble generates the OpenAPI document from our code.
        $this->actingAs($admin)->get('/docs/api.json')
            ->assertOk()
            ->assertJsonStructure(['openapi', 'info', 'paths']);
    }
}
