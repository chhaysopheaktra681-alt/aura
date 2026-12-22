<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Api\ApiController;
use App\Http\Resources\Api\V1\CategoryResource;
use App\Models\Category;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;

class CategoryController extends ApiController
{
    /**
     * Display a listing of fragrance categories.
     */
    public function index(): JsonResponse
    {
        $categories = Category::withCount('products')->active()->get();

        return $this->respondWithSuccess(CategoryResource::collection($categories));
    }

    /**
     * Display a single category with its perfumes.
     */
    public function show(string $idOrSlug): JsonResponse
    {
        $category = Category::with(['products' => fn($q) => $q->active()])
            ->withCount('products')
            ->where(function (Builder $q) use ($idOrSlug): void {
                if (is_numeric($idOrSlug)) {
                    $q->where('id', $idOrSlug);
                } else {
                    $q->where('slug', $idOrSlug);
                }
            })
            ->first();

        if (!$category) {
            return $this->respondNotFound('Category not found.');
        }

        return $this->respondWithSuccess(new CategoryResource($category));
    }
}

