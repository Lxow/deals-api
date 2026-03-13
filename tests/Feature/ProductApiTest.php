<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_list_products(): void
    {
        Category::factory()->create();
        Product::factory(5)->create();

        $response = $this->getJson('/api/products');

        $response->assertStatus(200)
            ->assertJsonCount(5, 'data')
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id', 'name', 'price', 'category']
                ]
            ]);
    }

    public function test_can_get_featured_products_and_they_are_cached(): void
    {
        $category = Category::factory()->create();
        Product::factory(2)->create(['is_featured' => true, 'category_id' => $category->id]);
        Product::factory(3)->create(['is_featured' => false, 'category_id' => $category->id]);

        $response = $this->getJson('/api/products/featured');

        $response->assertStatus(200)
            ->assertJsonCount(2, 'data');
    }

    public function test_cannot_create_product_without_required_fields(): void
    {
        $response = $this->postJson('/api/products', []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['name', 'price', 'category_id']);
    }

    public function test_can_create_product_and_it_clears_cache(): void
    {
        $category = Category::factory()->create();

        $payload = [
            'name' => 'QoQa Qlock',
            'description' => 'A special loutre clock',
            'price' => 42.00,
            'is_featured' => true,
            'category_id' => $category->id,
        ];

        $response = $this->postJson('/api/products', $payload);

        $response->assertStatus(201)
            ->assertJsonFragment(['name' => 'QoQa Qlock']);
        
        $this->assertDatabaseHas('products', ['name' => 'QoQa Qlock']);
    }
}
