<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Collection;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductController extends Controller
{
    /**
     * Display a listing of products directly from the database with 10 items per page pagination.
     */
    public function index(): View
    {
        $products = Product::with(['brand', 'category', 'collection'])->latest()->paginate(10);

        return view('admin.product.product', compact('products'));
    }

    /**
     * Show the form for formulating a new fragrance.
     */
    public function create(): View
    {
        $brands = Brand::active()->get();
        $categories = Category::active()->get();
        $collections = Collection::published()->get();

        return view('admin.product.create_product', compact('brands', 'categories', 'collections'));
    }

    /**
     * Store a newly created product in database.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'sku' => ['nullable', 'string', 'max:50', 'unique:products,sku'],
            'brand' => ['nullable', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:255'],
            'concentration' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'original_price' => ['nullable', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'family' => ['nullable', 'string', 'max:100'],
            'product_images' => ['nullable', 'array'],
            'product_images.*' => ['nullable', 'image', 'max:5120'],
            'image_file' => ['nullable', 'image', 'max:5120'],
            'gallery_files' => ['nullable', 'array'],
            'gallery_files.*' => ['nullable', 'image', 'max:5120'],
        ]);

        // Auto-generate unique SKU if omitted
        if (empty($validated['sku'])) {
            do {
                $sku = 'AUR-' . strtoupper(Str::random(8));
            } while (Product::withTrashed()->where('sku', $sku)->exists());
        } else {
            $sku = strtoupper(trim($validated['sku']));
        }

        // Auto-generate unique slug (including soft-deleted records)
        $baseSlug = Str::slug($validated['name']);
        $slug = $baseSlug;
        $counter = 1;
        while (Product::withTrashed()->where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        // Dedicated directory for all product photos on disk
        $destDir = public_path('uploads/perfumes/' . $sku);
        if (!file_exists($destDir)) {
            mkdir($destDir, 0755, true);
        }

        $allUploadedUrls = [];

        // 1. Process product_images[] from dynamic repeater
        if ($request->hasFile('product_images')) {
            foreach ($request->file('product_images') as $idx => $pFile) {
                if ($pFile && $pFile->isValid()) {
                    $pFilename = sprintf('%02d_', $idx + 1) . time() . '_' . Str::slug(pathinfo($pFile->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $pFile->getClientOriginalExtension();
                    $pFile->move($destDir, $pFilename);
                    $allUploadedUrls[] = asset('uploads/perfumes/' . $sku . '/' . $pFilename);
                }
            }
        }

        // 2. Process image_file (single) if provided
        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $filename = '01_' . time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            $file->move($destDir, $filename);
            array_unshift($allUploadedUrls, asset('uploads/perfumes/' . $sku . '/' . $filename));
        }

        // 3. Process gallery_files[] if provided
        if ($request->hasFile('gallery_files')) {
            foreach ($request->file('gallery_files') as $idx => $gFile) {
                if ($gFile && $gFile->isValid()) {
                    $gFilename = sprintf('%02d_', count($allUploadedUrls) + 1) . time() . '_' . Str::slug(pathinfo($gFile->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $gFile->getClientOriginalExtension();
                    $gFile->move($destDir, $gFilename);
                    $allUploadedUrls[] = asset('uploads/perfumes/' . $sku . '/' . $gFilename);
                }
            }
        }

        $allUploadedUrls = array_values(array_unique(array_filter($allUploadedUrls)));

        // Determine primary image: ONLY the first one is stored in database!
        $imagePath = !empty($allUploadedUrls)
            ? $allUploadedUrls[0]
            : 'https://images.unsplash.com/photo-1592945403244-b3fbafd7f539?auto=format&fit=crop&w=800&q=80';

        // Find or create Brand
        $brandName = $validated['brand'] ?? 'AURA MAJESTÉ';
        $brand = Brand::firstOrCreate(
            ['name' => $brandName],
            ['slug' => Str::slug($brandName), 'status' => 'active']
        );

        // Find or create Category
        $categoryName = $validated['category'] ?? null;
        $concentration = $validated['concentration'] ?? '25% Eau de Parfum';
        if (empty($categoryName)) {
            $categoryName = str_contains(strtolower($concentration), 'extrait') ? 'Extrait de Parfum' : 'Eau de Parfum';
        }
        $category = Category::firstOrCreate(
            ['name' => trim($categoryName)],
            ['slug' => Str::slug($categoryName), 'status' => 'active']
        );

        $product = Product::create([
            'brand_id' => $brand->id,
            'category_id' => $category->id,
            'name' => $validated['name'],
            'slug' => $slug,
            'subtitle' => 'Artisanal Eau Formulation',
            'sku' => $sku,
            'price' => $validated['price'],
            'original_price' => $validated['original_price'] ?? null,
            'stock' => $validated['stock'],
            'concentration' => $concentration,
            'gender' => 'Unisex',
            'family' => $validated['family'] ?? 'Woody Oriental',
            'default_size' => '100ml / 3.4 FL.OZ.',
            'description' => $validated['description'] ?? null,
            'image' => $imagePath, // Store ONLY the first one in database!
            'gallery' => null,     // Gallery is null in database as requested!
            'badge' => 'New Arrival',
            'badge_class' => 'badge-gold',
            'rating' => 5.00,
            'reviews_count' => 0,
            'is_featured' => true,
            'is_new' => true,
            'status' => 'active',
        ]);

        // Default variant
        ProductVariant::create([
            'product_id' => $product->id,
            'size' => $product->default_size,
            'sku' => $product->sku,
            'price' => $product->price,
            'stock' => $product->stock,
            'status' => 'active',
        ]);

        return redirect()->route('admin.products.index')->with('success', 'Fragrance created and flacon image uploaded successfully.');
    }

    /**
     * Display the specified product.
     */
    public function show(string $id): View
    {
        return $this->edit($id);
    }

    /**
     * Show the form for editing the specified product.
     */
    public function edit(string $id): View
    {
        $product = Product::with(['brand', 'category', 'collection'])->findOrFail($id);
        $brands = Brand::active()->get();
        $categories = Category::active()->get();
        $collections = Collection::published()->get();

        return view('admin.product.edit_product', compact('product', 'brands', 'categories', 'collections'));
    }

    /**
     * Update the specified product in database.
     */
    public function update(Request $request, string $id): RedirectResponse
    {
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'name' => ['sometimes', 'string', 'max:255'],
            'sku' => ['sometimes', 'string', 'max:50', 'unique:products,sku,' . $product->id],
            'brand' => ['nullable', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:255'],
            'price' => ['sometimes', 'numeric', 'min:0'],
            'original_price' => ['nullable', 'numeric', 'min:0'],
            'stock' => ['sometimes', 'integer', 'min:0'],
            'concentration' => ['nullable', 'string', 'max:100'],
            'family' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'product_images' => ['nullable', 'array'],
            'product_images.*' => ['nullable', 'image', 'max:5120'],
            'image_file' => ['nullable', 'image', 'max:5120'],
            'gallery_files' => ['nullable', 'array'],
            'gallery_files.*' => ['nullable', 'image', 'max:5120'],
        ]);

        // Update Brand if provided
        if (!empty($validated['brand'])) {
            $brand = Brand::firstOrCreate(
                ['name' => trim($validated['brand'])],
                ['slug' => Str::slug($validated['brand']), 'status' => 'active']
            );
            $validated['brand_id'] = $brand->id;
        }
        unset($validated['brand']);

        // Update Category if provided
        if (!empty($validated['category'])) {
            $category = Category::firstOrCreate(
                ['name' => trim($validated['category'])],
                ['slug' => Str::slug($validated['category']), 'status' => 'active']
            );
            $validated['category_id'] = $category->id;
        } elseif (!empty($validated['concentration'])) {
            $categoryName = str_contains(strtolower($validated['concentration']), 'extrait') ? 'Extrait de Parfum' : 'Eau de Parfum';
            $category = Category::firstOrCreate(
                ['name' => $categoryName],
                ['slug' => Str::slug($categoryName), 'status' => 'active']
            );
            $validated['category_id'] = $category->id;
        }
        unset($validated['category']);

        $destDir = public_path('uploads/perfumes/' . $product->sku);
        if (!file_exists($destDir)) {
            mkdir($destDir, 0755, true);
        }

        $newUploadedUrls = [];

        if (!empty($validated['name'])) {
            $baseSlug = Str::slug($validated['name']);
            $slug = $baseSlug;
            $counter = 1;
            while (Product::withTrashed()->where('slug', $slug)->where('id', '!=', $product->id)->exists()) {
                $slug = $baseSlug . '-' . $counter;
                $counter++;
            }
            $validated['slug'] = $slug;
        }

        if ($request->hasFile('product_images')) {
            foreach ($request->file('product_images') as $idx => $pFile) {
                if ($pFile && $pFile->isValid()) {
                    $pFilename = sprintf('%02d_', $idx + 1) . time() . '_' . Str::slug(pathinfo($pFile->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $pFile->getClientOriginalExtension();
                    $pFile->move($destDir, $pFilename);
                    $newUploadedUrls[] = asset('uploads/perfumes/' . $product->sku . '/' . $pFilename);
                }
            }
        }

        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $filename = '01_' . time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            $file->move($destDir, $filename);
            $validated['image'] = asset('uploads/perfumes/' . $product->sku . '/' . $filename);
            $newUploadedUrls[] = $validated['image'];
        }

        if ($request->hasFile('gallery_files')) {
            foreach ($request->file('gallery_files') as $idx => $gFile) {
                if ($gFile && $gFile->isValid()) {
                    $gFilename = sprintf('%02d_', count($newUploadedUrls) + 1) . time() . '_' . Str::slug(pathinfo($gFile->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $gFile->getClientOriginalExtension();
                    $gFile->move($destDir, $gFilename);
                    $newUploadedUrls[] = asset('uploads/perfumes/' . $product->sku . '/' . $gFilename);
                }
            }
        }

        if (!empty($newUploadedUrls) && empty($validated['image']) && empty($product->image)) {
            $validated['image'] = $newUploadedUrls[0];
        }

        $product->update($validated);

        return redirect()->route('admin.products.index')->with('success', 'Fragrance formulation updated successfully.');
    }

    /**
     * Show delete confirmation view.
     */
    public function delete(string $id): View
    {
        $product = Product::with('brand')->findOrFail($id);

        return view('admin.product.delete_product', compact('product'));
    }

    /**
     * Remove the specified product from database.
     */
    public function destroy(string $id): RedirectResponse
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Fragrance archived from catalogue.');
    }
}
