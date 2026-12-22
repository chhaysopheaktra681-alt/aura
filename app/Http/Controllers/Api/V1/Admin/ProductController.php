<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\ApiController;
use App\Http\Resources\Api\V1\ProductDetailResource;
use App\Http\Resources\Api\V1\ProductResource;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends ApiController
{
    /**
     * Display administrative list of all fragrances.
     */
    public function index(Request $request): JsonResponse
    {
        $products = Product::with(['brand', 'category', 'collection'])
            ->latest()
            ->paginate($request->query('per_page', 15));

        return response()->json([
            'success' => true,
            'data' => ProductResource::collection($products->items()),
            'meta' => [
                'current_page' => $products->currentPage(),
                'total' => $products->total(),
                'per_page' => $products->perPage(),
            ],
        ]);
    }

    /**
     * Create and formulate a new fragrance in the catalogue.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'sku' => ['required', 'string', 'max:50', 'unique:products,sku'],
            'brand_id' => ['required', 'exists:brands,id'],
            'category_id' => ['required', 'exists:categories,id'],
            'collection_id' => ['nullable', 'exists:collections,id'],
            'price' => ['required', 'numeric', 'min:0'],
            'original_price' => ['nullable', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'concentration' => ['nullable', 'string', 'max:50'],
            'gender' => ['sometimes', 'string', 'in:Unisex,Women,Men'],
            'family' => ['nullable', 'string', 'max:50'],
            'default_size' => ['nullable', 'string', 'max:50'],
            'top_notes' => ['nullable', 'string'],
            'heart_notes' => ['nullable', 'string'],
            'base_notes' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'string'],
            'image_file' => ['nullable', 'image', 'max:5120'], // up to 5MB
            'badge' => ['nullable', 'string', 'max:50'],
            'badge_class' => ['nullable', 'string', 'max:30'],
            'is_featured' => ['sometimes', 'boolean'],
            'is_new' => ['sometimes', 'boolean'],
            'status' => ['sometimes', 'string', 'in:active,low_stock,inactive,archived'],
        ]);

        $imagePath = $validated['image'] ?? null;
        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $filename = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/perfumes'), $filename);
            $imagePath = url('uploads/perfumes/' . $filename);
        }

        $product = Product::create([
            'brand_id' => $validated['brand_id'],
            'category_id' => $validated['category_id'],
            'collection_id' => $validated['collection_id'] ?? null,
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'subtitle' => $validated['subtitle'] ?? null,
            'sku' => strtoupper($validated['sku']),
            'price' => $validated['price'],
            'original_price' => $validated['original_price'] ?? null,
            'stock' => $validated['stock'],
            'concentration' => $validated['concentration'] ?? '25% EDP',
            'gender' => $validated['gender'] ?? 'Unisex',
            'family' => $validated['family'] ?? 'Woody Oriental',
            'default_size' => $validated['default_size'] ?? '100ml / 3.4 FL.OZ.',
            'top_notes' => $validated['top_notes'] ?? null,
            'heart_notes' => $validated['heart_notes'] ?? null,
            'base_notes' => $validated['base_notes'] ?? null,
            'description' => $validated['description'] ?? null,
            'image' => $imagePath ?? 'https://images.unsplash.com/photo-1592945403244-b3fbafd7f539?auto=format&fit=crop&w=800&q=80',
            'badge' => $validated['badge'] ?? null,
            'badge_class' => $validated['badge_class'] ?? 'badge-gold',
            'is_featured' => $validated['is_featured'] ?? false,
            'is_new' => $validated['is_new'] ?? true,
            'status' => $validated['status'] ?? 'active',
        ]);

        // Automatically create a default 100ml variant
        ProductVariant::create([
            'product_id' => $product->id,
            'size' => $product->default_size,
            'sku' => $product->sku,
            'price' => $product->price,
            'stock' => $product->stock,
            'status' => 'active',
        ]);

        $product->load(['brand', 'category', 'collection', 'variants']);

        return $this->respondCreated(new ProductDetailResource($product), 'Fragrance created successfully.');
    }

    /**
     * Display the specified product.
     */
    public function show(int $id): JsonResponse
    {
        $product = Product::with(['brand', 'category', 'collection', 'variants'])->find($id);
        if (!$product) {
            return $this->respondNotFound('Product not found.');
        }

        return $this->respondWithSuccess(new ProductDetailResource($product));
    }

    /**
     * Update an existing fragrance.
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $product = Product::find($id);
        if (!$product) {
            return $this->respondNotFound('Product not found.');
        }

        $validated = $request->validate([
            'name' => ['sometimes', 'string', 'max:255'],
            'sku' => ['sometimes', 'string', 'max:50', 'unique:products,sku,' . $product->id],
            'brand_id' => ['sometimes', 'exists:brands,id'],
            'category_id' => ['sometimes', 'exists:categories,id'],
            'collection_id' => ['nullable', 'exists:collections,id'],
            'price' => ['sometimes', 'numeric', 'min:0'],
            'original_price' => ['nullable', 'numeric', 'min:0'],
            'stock' => ['sometimes', 'integer', 'min:0'],
            'concentration' => ['nullable', 'string', 'max:50'],
            'gender' => ['sometimes', 'string', 'in:Unisex,Women,Men'],
            'family' => ['nullable', 'string', 'max:50'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'string'],
            'image_file' => ['nullable', 'image', 'max:5120'],
            'is_featured' => ['sometimes', 'boolean'],
            'is_new' => ['sometimes', 'boolean'],
            'status' => ['sometimes', 'string', 'in:active,low_stock,inactive,archived'],
        ]);

        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $filename = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/perfumes'), $filename);
            $validated['image'] = url('uploads/perfumes/' . $filename);
        }

        $product->update($validated);

        return $this->respondWithSuccess(new ProductDetailResource($product->fresh(['brand', 'category', 'collection', 'variants'])), 'Fragrance formulation updated.');
    }

    /**
     * Soft delete/archive product.
     */
    public function destroy(int $id): JsonResponse
    {
        $product = Product::find($id);
        if (!$product) {
            return $this->respondNotFound('Product not found.');
        }

        $product->delete();

        return $this->respondWithSuccess(null, 'Fragrance archived from boutique catalogue.');
    }
}

