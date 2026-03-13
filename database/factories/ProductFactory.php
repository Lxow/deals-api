<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $price = fake()->randomFloat(2, 5, 500);
        $hasOriginal = fake()->boolean(30);

        return [
            'name' => fake()->words(3, true),
            'description' => fake()->optional(0.7)->paragraph(),
            'price' => $price,
            'original_price' => $hasOriginal ? fake()->randomFloat(2, $price, $price * 1.5) : null,
            'stock' => fake()->numberBetween(0, 100),
            'is_featured' => fake()->boolean(20),
            'category_id' => Category::query()->inRandomOrder()->first()?->id ?? Category::factory(),
        ];
    }
}
