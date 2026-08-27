<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_user_can_register(): void
    {
        $response = $this->postJson('/api/auth/register', [
            'name' => 'Darwin Pérez',
            'email' => 'darwin@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('success', true)
            ->assertJsonStructure(['data' => ['user', 'access_token', 'token_type', 'expires_in']]);
    }

    public function test_a_user_can_login_with_correct_credentials(): void
    {
        User::factory()->create([
            'email' => 'darwin@example.com',
            'password' => bcrypt('secret123'),
        ]);

        $response = $this->postJson('/api/auth/login', [
            'email' => 'darwin@example.com',
            'password' => 'secret123',
        ]);

        $response->assertStatus(200)->assertJsonPath('success', true);
    }

    public function test_login_fails_with_incorrect_credentials(): void
    {
        User::factory()->create(['email' => 'darwin@example.com']);

        $response = $this->postJson('/api/auth/login', [
            'email' => 'darwin@example.com',
            'password' => 'wrong-password',
        ]);

        $response->assertStatus(401)->assertJsonPath('success', false);
    }
}
