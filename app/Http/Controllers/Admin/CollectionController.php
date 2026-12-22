<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Collection;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CollectionController extends Controller
{
    /**
     * Display a listing of perfume collections directly from database.
     */
    public function index(): View
    {
        $collections = Collection::withCount('products')->latest()->get();
        $availableProducts = Product::with(['brand', 'category'])->latest()->get();

        return view('admin.collection.collection', compact('collections', 'availableProducts'));
    }

    /**
     * Show collection details with assigned products and assignment controls.
     */
    public function show(string $id): View
    {
        $collection = Collection::with(['products.brand', 'products.category'])->findOrFail($id);

        $availableProducts = Product::with(['brand', 'category'])
            ->where(function ($query) use ($collection): void {
                $query->where('collection_id', '!=', $collection->id)
                    ->orWhereNull('collection_id');
            })
            ->latest()
            ->get();

        return view('admin.collection.show_collection', compact('collection', 'availableProducts'));
    }

    /**
     * Add / assign a created product to this collection.
     */
    public function addProduct(Request $request, string $id): RedirectResponse
    {
        $collection = Collection::findOrFail($id);

        $validated = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
        ]);

        $product = Product::findOrFail($validated['product_id']);
        $product->collection_id = $collection->id;
        $product->save();

        return redirect()->back()->with('success', "Fragrance '{$product->name}' successfully added to collection '{$collection->name}'.");
    }

    /**
     * Remove / unassign a product from this collection.
     */
    public function removeProduct(string $id, string $productId): RedirectResponse
    {
        $collection = Collection::findOrFail($id);
        $product = Product::where('collection_id', $collection->id)->findOrFail($productId);

        $product->collection_id = null;
        $product->save();

        return redirect()->back()->with('success', "Fragrance '{$product->name}' removed from collection '{$collection->name}'.");
    }

    /**
     * Show the form for curating a new collection.
     */
    public function create(): View
    {
        return view('admin.collection.create_collection');
    }

    /**
     * Store a newly created collection in database.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:collections,name'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,gif', 'max:5120'],
            'image_file' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,gif', 'max:5120'],
        ]);

        $imagePath = null;
        $file = $request->file('image') ?? $request->file('image_file');
        if ($file) {
            $filename = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            $destination = public_path('uploads/collections');
            if (!file_exists($destination)) {
                mkdir($destination, 0755, true);
            }
            $file->move($destination, $filename);
            $imagePath = 'uploads/collections/' . $filename;
        }

        Collection::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'description' => $validated['description'] ?? null,
            'image' => $imagePath,
            'status' => 'published',
        ]);

        return redirect()->route('admin.collections.index')->with('success', 'Curated olfactory collection published.');
    }

    /**
     * Show the form for editing the specified collection.
     */
    public function edit(string $id): View
    {
        $collection = Collection::findOrFail($id);

        return view('admin.collection.edit_collection', compact('collection'));
    }

    /**
     * Update the specified collection in database.
     */
    public function update(Request $request, string $id): RedirectResponse
    {
        $collection = Collection::findOrFail($id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:collections,name,' . $collection->id],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,gif', 'max:5120'],
            'image_file' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,gif', 'max:5120'],
        ]);

        $imagePath = $collection->image;
        $file = $request->file('image') ?? $request->file('image_file');
        if ($file) {
            $filename = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            $destination = public_path('uploads/collections');
            if (!file_exists($destination)) {
                mkdir($destination, 0755, true);
            }
            $file->move($destination, $filename);
            $imagePath = 'uploads/collections/' . $filename;
        }

        $collection->update([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'description' => $validated['description'] ?? null,
            'image' => $imagePath,
        ]);

        return redirect()->route('admin.collections.index')->with('success', 'Collection curation updated successfully.');
    }

    /**
     * Show delete confirmation view.
     */
    public function delete(string $id): View
    {
        $collection = Collection::withCount('products')->findOrFail($id);

        return view('admin.collection.delete_collection', compact('collection'));
    }

    /**
     * Remove the specified collection from database.
     */
    public function destroy(string $id): RedirectResponse
    {
        $collection = Collection::findOrFail($id);
        $collection->delete();

        return redirect()->route('admin.collections.index')->with('success', 'Collection removed from vault curation.');
    }
}
