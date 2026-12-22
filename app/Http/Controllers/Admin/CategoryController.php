<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CategoryController extends Controller
{
    /**
     * Display a listing of categories from the database.
     */
    public function index(): View
    {
        $categories = Category::withCount('products')->latest()->get();

        return view('admin.categoty.category', compact('categories'));
    }

    /**
     * Show the form for creating a new category.
     */
    public function create(): View
    {
        return view('admin.categoty.create_category');
    }

    /**
     * Store a newly created category in database.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:categories,name'],
            'description' => ['nullable', 'string'],
        ]);

        Category::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'description' => $validated['description'] ?? null,
            'status' => 'active',
        ]);

        return redirect()->route('admin.categories.index')->with('success', 'Fragrance category created successfully.');
    }

    /**
     * Show the form for editing the specified category.
     */
    public function edit(string $id): View
    {
        $category = Category::findOrFail($id);

        return view('admin.categoty.edit_category', compact('category'));
    }

    /**
     * Update the specified category in database.
     */
    public function update(Request $request, string $id): RedirectResponse
    {
        $category = Category::findOrFail($id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:categories,name,' . $category->id],
            'description' => ['nullable', 'string'],
        ]);

        $category->update([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()->route('admin.categories.index')->with('success', 'Category updated successfully.');
    }

    /**
     * Show delete confirmation view.
     */
    public function delete(string $id): View|RedirectResponse
    {
        $category = Category::withCount('products')->findOrFail($id);

        if ($category->products_count > 0) {
            return redirect()->route('admin.categories.index')->with('error', "Category '{$category->name}' cannot be deleted because it is assigned to {$category->products_count} active fragrance(s). Please reassign or delete the products first.");
        }

        return view('admin.categoty.delete_category', compact('category'));
    }

    /**
     * Remove the specified category from database.
     */
    public function destroy(string $id): RedirectResponse
    {
        $category = Category::withCount('products')->findOrFail($id);

        if ($category->products_count > 0) {
            return redirect()->route('admin.categories.index')->with('error', "Category '{$category->name}' cannot be deleted because it is assigned to {$category->products_count} active fragrance(s). Please reassign or delete the products first.");
        }

        $category->delete();

        return redirect()->route('admin.categories.index')->with('success', 'Category removed from fragrance classifications.');
    }
}
