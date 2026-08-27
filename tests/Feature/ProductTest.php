<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductTest extends TestCase
{
    use RefreshDatabase;

    public function test_anyone_can_list_active_products(): void
    {
        Product::factory()->count(3)->create(['is_active' => true]);
        Product::factory()->create(['is_active' => false]);

        $response = $this->getJson('/api/products');

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonCount(3, 'data');
    }

    public function test_guest_cannot_create_a_product(): void
    {
        $response = $this->postJson('/api/products', [
            'name' => 'Producto sin auth',
            'price' => 10,
            'stock' => 5,
            'sku' => 'NOAUTH-001',
        ]);

        $response->assertStatus(401);
    }

    public function test_authenticated_user_can_create_a_product(): void
    {
        $user = User::factory()->create();
        $token = auth('api')->login($user);

        $response = $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson('/api/products', [
                'name' => 'Nuevo producto',
                'description' => 'Descripción de prueba',
                'price' => 25.50,
                'stock' => 30,
                'sku' => 'TEST-SKU-001',
            ]);

        $response->assertStatus(201)->assertJsonPath('success', true);
        $this->assertDatabaseHas('products', ['sku' => 'TEST-SKU-001']);
    }
}
