<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        return ['name' => fake()->words(3, true), 'gem_type' => 'Sapphire', 'description' => fake()->sentence(), 'price' => '250.00', 'stock' => 1, 'image_url' => null];
    }
}
