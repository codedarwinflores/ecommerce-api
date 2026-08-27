<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderTest extends TestCase
{
    use RefreshDatabase;

    protected function authHeader(User $user): array
    {
        $token = auth('api')->login($user);

        return ['Authorization' => "Bearer {$token}"];
    }

    public function test_authenticated_user_can_create_an_order(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['price' => 10, 'stock' => 5, 'is_active' => true]);

        $response = $this->withHeaders($this->authHeader($user))
            ->postJson('/api/orders', [
                'items' => [
                    ['product_id' => $product->id, 'quantity' => 2],
                ],
            ]);

        $response->assertStatus(201)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.total', 20);

        $this->assertDatabaseHas('products', ['id' => $product->id, 'stock' => 3]);
    }

    public function test_order_fails_when_stock_is_insufficient(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['price' => 10, 'stock' => 1, 'is_active' => true]);

        $response = $this->withHeaders($this->authHeader($user))
            ->postJson('/api/orders', [
                'items' => [
                    ['product_id' => $product->id, 'quantity' => 5],
                ],
            ]);

        $response->assertStatus(422)->assertJsonPath('success', false);
    }

    public function test_a_user_can_view_their_own_order_history(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['price' => 15, 'stock' => 10]);

        $this->withHeaders($this->authHeader($user))->postJson('/api/orders', [
            'items' => [['product_id' => $product->id, 'quantity' => 1]],
        ]);

        $response = $this->withHeaders($this->authHeader($user))->getJson('/api/orders');

        $response->assertStatus(200)->assertJsonCount(1, 'data');
    }

    public function test_a_user_cannot_view_another_users_order(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();
        $product = Product::factory()->create(['price' => 12, 'stock' => 10]);

        $orderResponse = $this->withHeaders($this->authHeader($owner))->postJson('/api/orders', [
            'items' => [['product_id' => $product->id, 'quantity' => 1]],
        ]);

        $orderId = $orderResponse->json('data.id');

        $response = $this->withHeaders($this->authHeader($intruder))->getJson("/api/orders/{$orderId}");

        $response->assertStatus(403);
    }
}
