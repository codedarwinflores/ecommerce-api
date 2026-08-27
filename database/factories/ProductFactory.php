<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => ucfirst($this->faker->words(3, true)),
            'description' => $this->faker->sentence(12),
            'price' => $this->faker->randomFloat(2, 5, 500),
            'stock' => $this->faker->numberBetween(0, 200),
            'sku' => strtoupper($this->faker->unique()->bothify('SKU-####-???')),
            'image_url' => 'https://picsum.photos/seed/'.$this->faker->unique()->numberBetween(1, 5000).'/400',
            'is_active' => true,
        ];
    }
}
