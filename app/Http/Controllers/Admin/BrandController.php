<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BrandController extends Controller
{
    /**
     * Display a listing of perfume Maisons directly from the database.
     */
    public function index(): View
    {
        $brands = Brand::withCount('products')->latest()->get();

        return view('admin.brand.brand', compact('brands'));
    }

    /**
     * Show the form for onboarding a new Maison.
     */
    public function create(): View
    {
        return view('admin.brand.create_brand');
    }

    /**
     * Store a newly created Maison in database.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:brands,name'],
            'description' => ['nullable', 'string'],
        ]);

        Brand::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'description' => $validated['description'] ?? null,
            'status' => 'active',
        ]);

        return redirect()->route('admin.brands.index')->with('success', 'Maison onboarded into the atelier roster.');
    }

    /**
     * Show the form for editing the specified brand.
     */
    public function edit(string $id): View
    {
        $brand = Brand::findOrFail($id);

        return view('admin.brand.edit_brand', compact('brand'));
    }

    /**
     * Update the specified brand in database.
     */
    public function update(Request $request, string $id): RedirectResponse
    {
        $brand = Brand::findOrFail($id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:brands,name,' . $brand->id],
            'description' => ['nullable', 'string'],
        ]);

        $brand->update([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()->route('admin.brands.index')->with('success', 'Maison details updated successfully.');
    }

    /**
     * Show delete confirmation view.
     */
    public function delete(string $id): View
    {
        $brand = Brand::withCount('products')->findOrFail($id);

        return view('admin.brand.delete_brand', compact('brand'));
    }

    /**
     * Remove the specified brand from database.
     */
    public function destroy(string $id): RedirectResponse
    {
        $brand = Brand::findOrFail($id);
        $brand->delete();

        return redirect()->route('admin.brands.index')->with('success', 'Maison archived from atelier roster.');
    }
}
