<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthApiTest extends TestCase
{
    use RefreshDatabase; // fresh in-memory database for every test

    public function test_user_can_register_and_receives_a_token(): void
    {
        $response = $this->postJson('/api/register', [
            'name' => 'Baxan',
            'email' => 'baxan@library.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertCreated()
            ->assertJsonStructure(['message', 'token', 'token_type', 'user' => ['id', 'name', 'email']]);

        $this->assertDatabaseHas('users', ['email' => 'baxan@library.test']);
    }

    public function test_login_returns_token_with_correct_password(): void
    {
        User::factory()->create(['email' => 'admin@library.test', 'password' => 'password']);

        $this->postJson('/api/login', [
            'email' => 'admin@library.test',
            'password' => 'password',
        ])->assertOk()->assertJsonStructure(['token', 'token_type', 'user']);
    }

    public function test_login_fails_with_wrong_password(): void
    {
        User::factory()->create(['email' => 'admin@library.test', 'password' => 'password']);

        $this->postJson('/api/login', [
            'email' => 'admin@library.test',
            'password' => 'wrong-password',
        ])->assertUnauthorized()
            ->assertJson(['message' => 'Invalid e-mail or password.']);
    }

    public function test_token_from_login_works_as_bearer_token(): void
    {
        User::factory()->create(['email' => 'admin@library.test', 'password' => 'password']);

        $token = $this->postJson('/api/login', [
            'email' => 'admin@library.test',
            'password' => 'password',
        ])->json('token');

        // Send "Authorization: Bearer <token>" like Postman or the docs UI does.
        $this->withToken($token)
            ->getJson('/api/user')
            ->assertOk()
            ->assertJsonPath('data.email', 'admin@library.test');
    }
}
