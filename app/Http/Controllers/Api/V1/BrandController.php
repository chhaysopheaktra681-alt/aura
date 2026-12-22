<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Api\ApiController;
use App\Http\Resources\Api\V1\BrandResource;
use App\Models\Brand;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;

class BrandController extends ApiController
{
    /**
     * Display a listing of active Maisons / perfume brands.
     */
    public function index(): JsonResponse
    {
        $brands = Brand::withCount('products')->active()->get();

        return $this->respondWithSuccess(BrandResource::collection($brands));
    }

    /**
     * Display a single Maison with its catalogue.
     */
    public function show(string $idOrSlug): JsonResponse
    {
        $brand = Brand::with(['products' => fn($q) => $q->active()])
            ->withCount('products')
            ->where(function (Builder $q) use ($idOrSlug): void {
                if (is_numeric($idOrSlug)) {
                    $q->where('id', $idOrSlug);
                } else {
                    $q->where('slug', $idOrSlug);
                }
            })
            ->first();

        if (!$brand) {
            return $this->respondNotFound('Maison / Brand not found.');
        }

        return $this->respondWithSuccess(new BrandResource($brand));
    }
}

