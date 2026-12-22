<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\ApiController;
use App\Http\Resources\Api\V1\CategoryResource;
use App\Models\Category;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends ApiController
{
    /**
     * Store new fragrance category.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:categories,name'],
            'oil_concentration' => ['nullable', 'string', 'max:50'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'string'],
            'status' => ['sometimes', 'string', 'in:active,inactive'],
        ]);

        $category = Category::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'oil_concentration' => $validated['oil_concentration'] ?? null,
            'description' => $validated['description'] ?? null,
            'image' => $validated['image'] ?? null,
            'status' => $validated['status'] ?? 'active',
        ]);

        return $this->respondCreated(new CategoryResource($category), 'Category created successfully.');
    }

    /**
     * Update category.
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $category = Category::find($id);
        if (!$category) {
            return $this->respondNotFound('Category not found.');
        }

        $validated = $request->validate([
            'name' => ['sometimes', 'string', 'max:255', 'unique:categories,name,' . $category->id],
            'oil_concentration' => ['nullable', 'string', 'max:50'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'string'],
            'status' => ['sometimes', 'string', 'in:active,inactive'],
        ]);

        $category->update($validated);

        return $this->respondWithSuccess(new CategoryResource($category), 'Category updated successfully.');
    }

    /**
     * Delete category.
     */
    public function destroy(int $id): JsonResponse
    {
        $category = Category::find($id);
        if (!$category) {
            return $this->respondNotFound('Category not found.');
        }

        $category->delete();

        return $this->respondWithSuccess(null, 'Category deleted.');
    }
}

