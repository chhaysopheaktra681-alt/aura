<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\ApiController;
use App\Http\Resources\Api\V1\BrandResource;
use App\Models\Brand;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BrandController extends ApiController
{
    /**
     * Create a new perfume brand/maison.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:brands,name'],
            'origin' => ['nullable', 'string', 'max:150'],
            'year_founded' => ['nullable', 'integer', 'between:1500,2099'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'string'],
            'website' => ['nullable', 'url'],
            'status' => ['sometimes', 'string', 'in:active,inactive'],
        ]);

        $brand = Brand::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'origin' => $validated['origin'] ?? null,
            'year_founded' => $validated['year_founded'] ?? null,
            'description' => $validated['description'] ?? null,
            'image' => $validated['image'] ?? null,
            'website' => $validated['website'] ?? null,
            'status' => $validated['status'] ?? 'active',
        ]);

        return $this->respondCreated(new BrandResource($brand), 'Maison created successfully.');
    }

    /**
     * Update an existing brand.
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $brand = Brand::find($id);
        if (!$brand) {
            return $this->respondNotFound('Maison not found.');
        }

        $validated = $request->validate([
            'name' => ['sometimes', 'string', 'max:255', 'unique:brands,name,' . $brand->id],
            'origin' => ['nullable', 'string', 'max:150'],
            'year_founded' => ['nullable', 'integer', 'between:1500,2099'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'string'],
            'website' => ['nullable', 'url'],
            'status' => ['sometimes', 'string', 'in:active,inactive'],
        ]);

        $brand->update($validated);

        return $this->respondWithSuccess(new BrandResource($brand), 'Maison details updated.');
    }

    /**
     * Delete brand.
     */
    public function destroy(int $id): JsonResponse
    {
        $brand = Brand::find($id);
        if (!$brand) {
            return $this->respondNotFound('Maison not found.');
        }

        $brand->delete();

        return $this->respondWithSuccess(null, 'Maison removed from roster.');
    }
}

