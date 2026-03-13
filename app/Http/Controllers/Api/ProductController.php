<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ProductController extends Controller
{
    /**
     * List products (paginated, optional filter by category).
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Product::query()->with('category');

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->integer('category_id'));
        }

        $products = $query->orderBy('created_at', 'desc')->paginate(15);

        return ProductResource::collection($products);
    }

    /**
     * List featured products (Cached for performance).
     */
    public function featured(): AnonymousResourceCollection
    {
        $products = \Illuminate\Support\Facades\Cache::remember('products.featured', 3600, function () {
            return Product::query()
                ->with('category')
                ->where('is_featured', true)
                ->orderBy('created_at', 'desc')
                ->get();
        });

        return ProductResource::collection($products);
    }

    /**
     * Show a product by ID.
     */
    public function show(Product $product): ProductResource
    {
        $product->load('category');

        return new ProductResource($product);
    }

    /**
     * Store a new product.
     */
    public function store(Request $request): ProductResource
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'original_price' => ['nullable', 'numeric', 'min:0'],
            'stock' => ['integer', 'min:0'],
            'is_featured' => ['boolean'],
            'category_id' => ['required', 'exists:categories,id'],
        ]);

        $product = Product::create($validated);
        $product->load('category');

        \Illuminate\Support\Facades\Cache::forget('products.featured');

        return new ProductResource($product);
    }

    /**
     * Update a product.
     */
    public function update(Request $request, Product $product): ProductResource
    {
        $validated = $request->validate([
            'name' => ['sometimes', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['sometimes', 'numeric', 'min:0'],
            'original_price' => ['nullable', 'numeric', 'min:0'],
            'stock' => ['sometimes', 'integer', 'min:0'],
            'is_featured' => ['sometimes', 'boolean'],
            'category_id' => ['sometimes', 'exists:categories,id'],
        ]);

        $product->update($validated);
        $product->load('category');

        \Illuminate\Support\Facades\Cache::forget('products.featured');

        return new ProductResource($product);
    }

    /**
     * Delete a product.
     */
    public function destroy(Product $product): JsonResponse
    {
        $product->delete();

        \Illuminate\Support\Facades\Cache::forget('products.featured');

        return response()->json(null, 204);
    }
}
