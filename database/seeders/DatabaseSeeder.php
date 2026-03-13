<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // QoQa Easter egg 🦦
        $qommunaute = Category::factory()->create([
            'name' => 'Les Qommandes',
        ]);

        Category::factory(4)->create();
        
        Product::factory(5)->create([
            'category_id' => $qommunaute->id,
            'is_featured' => true,
        ]);

        Product::factory(15)->create();
    }
}
