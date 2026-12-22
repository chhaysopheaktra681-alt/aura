<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\ApiController;
use App\Http\Resources\Api\V1\CollectionResource;
use App\Models\Collection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CollectionController extends ApiController
{
    /**
     * Create a new fragrance collection.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:collections,name'],
            'season' => ['nullable', 'string', 'max:50'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'string'],
            'is_featured' => ['sometimes', 'boolean'],
            'status' => ['sometimes', 'string', 'in:draft,published,archived'],
        ]);

        $collection = Collection::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'season' => $validated['season'] ?? null,
            'description' => $validated['description'] ?? null,
            'image' => $validated['image'] ?? null,
            'is_featured' => $validated['is_featured'] ?? false,
            'status' => $validated['status'] ?? 'published',
        ]);

        return $this->respondCreated(new CollectionResource($collection), 'Collection created successfully.');
    }

    /**
     * Update an existing collection.
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $collection = Collection::find($id);
        if (!$collection) {
            return $this->respondNotFound('Collection not found.');
        }

        $validated = $request->validate([
            'name' => ['sometimes', 'string', 'max:255', 'unique:collections,name,' . $collection->id],
            'season' => ['nullable', 'string', 'max:50'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'string'],
            'is_featured' => ['sometimes', 'boolean'],
            'status' => ['sometimes', 'string', 'in:draft,published,archived'],
        ]);

        $collection->update($validated);

        return $this->respondWithSuccess(new CollectionResource($collection), 'Collection updated.');
    }

    /**
     * Delete collection.
     */
    public function destroy(int $id): JsonResponse
    {
        $collection = Collection::find($id);
        if (!$collection) {
            return $this->respondNotFound('Collection not found.');
        }

        $collection->delete();

        return $this->respondWithSuccess(null, 'Collection removed.');
    }
}

