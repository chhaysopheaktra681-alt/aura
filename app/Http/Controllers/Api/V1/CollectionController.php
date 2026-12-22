<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Api\ApiController;
use App\Http\Resources\Api\V1\CollectionResource;
use App\Models\Collection;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;

class CollectionController extends ApiController
{
    /**
     * Display a listing of curated perfume collections.
     */
    public function index(): JsonResponse
    {
        $collections = Collection::withCount('products')->published()->get();

        return $this->respondWithSuccess(CollectionResource::collection($collections));
    }

    /**
     * Display a single collection with its perfumes.
     */
    public function show(string $idOrSlug): JsonResponse
    {
        $collection = Collection::with(['products' => fn($q) => $q->active()])
            ->withCount('products')
            ->where(function (Builder $q) use ($idOrSlug): void {
                if (is_numeric($idOrSlug)) {
                    $q->where('id', $idOrSlug);
                } else {
                    $q->where('slug', $idOrSlug);
                }
            })
            ->first();

        if (!$collection) {
            return $this->respondNotFound('Collection not found.');
        }

        return $this->respondWithSuccess(new CollectionResource($collection));
    }
}

