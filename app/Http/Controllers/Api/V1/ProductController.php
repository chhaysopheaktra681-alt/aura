<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Api\ApiController;
use App\Http\Resources\Api\V1\ProductDetailResource;
use App\Http\Resources\Api\V1\ProductResource;
use App\Http\Resources\Api\V1\ReviewResource;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends ApiController
{
    /**
     * Display a paginated listing of perfumes with rich olfactory filtering.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Product::with(['brand', 'category', 'collection'])->active();

        // 1. Search Query
        if ($search = $request->query('q') ?? $request->query('search')) {
            $query->where(function (Builder $q) use ($search): void {
                $q->where('name', 'LIKE', "%{$search}%")
                    ->orWhere('subtitle', 'LIKE', "%{$search}%")
                    ->orWhere('sku', 'LIKE', "%{$search}%")
                    ->orWhere('family', 'LIKE', "%{$search}%")
                    ->orWhere('top_notes', 'LIKE', "%{$search}%")
                    ->orWhere('heart_notes', 'LIKE', "%{$search}%")
                    ->orWhere('base_notes', 'LIKE', "%{$search}%")
                    ->orWhereHas('brand', fn($b) => $b->where('name', 'LIKE', "%{$search}%"));
            });
        }

        // 2. Category Filter
        if ($category = $request->query('category')) {
            $query->where(function (Builder $q) use ($category): void {
                if (is_numeric($category)) {
                    $q->where('category_id', $category);
                } else {
                    $q->whereHas('category', fn($c) => $c->where('slug', $category)->orWhere('name', 'LIKE', "%{$category}%"));
                }
            });
        }

        // 3. Brand Filter
        if ($brand = $request->query('brand')) {
            $query->where(function (Builder $q) use ($brand): void {
                if (is_numeric($brand)) {
                    $q->where('brand_id', $brand);
                } else {
                    $q->whereHas('brand', fn($b) => $b->where('slug', $brand)->orWhere('name', 'LIKE', "%{$brand}%"));
                }
            });
        }

        // 4. Collection Filter
        if ($collection = $request->query('collection')) {
            $query->where(function (Builder $q) use ($collection): void {
                if (is_numeric($collection)) {
                    $q->where('collection_id', $collection);
                } else {
                    $q->whereHas('collection', fn($c) => $c->where('slug', $collection));
                }
            });
        }

        // 5. Gender Filter
        if ($gender = $request->query('gender')) {
            $query->byGender($gender);
        }

        // 6. Olfactory Family Filter
        if ($family = $request->query('family')) {
            $query->byFamily($family);
        }

        // 7. Price Range
        if ($minPrice = $request->query('min_price')) {
            $query->where('price', '>=', (float) $minPrice);
        }
        if ($maxPrice = $request->query('max_price')) {
            $query->where('price', '<=', (float) $maxPrice);
        }

        // 8. In Stock Only
        if ($request->boolean('in_stock')) {
            $query->where('stock', '>', 0);
        }

        // 9. Sorting
        $sort = $request->query('sort', 'featured');
        match ($sort) {
            'price_asc' => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            'rating' => $query->orderByDesc('rating')->orderByDesc('reviews_count'),
            'newest' => $query->latest(),
            default => $query->orderByDesc('is_featured')->latest(),
        };

        $perPage = min(50, max(1, (int) $request->query('per_page', 12)));
        $paginator = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => ProductResource::collection($paginator->items()),
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
            ],
        ]);
    }

    /**
     * Display featured luxury fragrances.
     */
    public function featured(): JsonResponse
    {
        $products = Product::with(['brand', 'category'])
            ->active()
            ->featured()
            ->limit(8)
            ->get();

        return $this->respondWithSuccess(ProductResource::collection($products));
    }

    /**
     * Display new fragrance arrivals.
     */
    public function newArrivals(): JsonResponse
    {
        $products = Product::with(['brand', 'category'])
            ->active()
            ->newArrivals()
            ->limit(8)
            ->get();

        return $this->respondWithSuccess(ProductResource::collection($products));
    }

    /**
     * Display full details of a specific fragrance.
     */
    public function show(string $idOrSlug): JsonResponse
    {
        $product = Product::with([
            'brand',
            'category',
            'collection',
            'variants' => fn($q) => $q->where('status', 'active'),
            'reviews' => fn($q) => $q->approved()->latest()->limit(5),
        ])
            ->where(function (Builder $q) use ($idOrSlug): void {
                if (is_numeric($idOrSlug)) {
                    $q->where('id', $idOrSlug);
                } else {
                    $q->where('slug', $idOrSlug);
                }
            })
            ->first();

        if (!$product) {
            return $this->respondNotFound('Fragrance not found in catalogue.');
        }

        return $this->respondWithSuccess(new ProductDetailResource($product));
    }

    /**
     * Get approved reviews for a specific fragrance.
     */
    public function reviews(string $idOrSlug): JsonResponse
    {
        $product = Product::where(function (Builder $q) use ($idOrSlug): void {
            if (is_numeric($idOrSlug)) {
                $q->where('id', $idOrSlug);
            } else {
                $q->where('slug', $idOrSlug);
            }
        })->first();

        if (!$product) {
            return $this->respondNotFound('Fragrance not found.');
        }

        $reviews = $product->reviews()->approved()->latest()->paginate(10);

        return response()->json([
            'success' => true,
            'data' => ReviewResource::collection($reviews->items()),
            'meta' => [
                'current_page' => $reviews->currentPage(),
                'total' => $reviews->total(),
            ],
        ]);
    }

    /**
     * Submit a customer review for a perfume.
     */
    public function storeReview(Request $request, int $id): JsonResponse
    {
        $product = Product::find($id);
        if (!$product) {
            return $this->respondNotFound('Fragrance formulation not found.');
        }

        $user = $request->user();

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'headline' => ['nullable', 'string', 'max:255'],
            'comment' => ['required', 'string', 'min:10', 'max:2000'],
            'customer_name' => ['sometimes', 'string', 'max:255'],
        ]);

        $authorName = $user ? $user->name : ($validated['customer_name'] ?? 'Boutique Client');

        $review = Review::create([
            'product_id' => $product->id,
            'user_id' => $user?->id,
            'customer_name' => $authorName,
            'rating' => $validated['rating'],
            'headline' => $validated['headline'] ?? null,
            'comment' => $validated['comment'],
            'is_verified_purchase' => true,
            'status' => 'approved', // or pending if moderation required
        ]);

        // Recalculate product rating & reviews count
        $avgRating = $product->reviews()->approved()->avg('rating') ?: 5.0;
        $count = $product->reviews()->approved()->count();
        $product->update([
            'rating' => round($avgRating, 2),
            'reviews_count' => $count,
        ]);

        return $this->respondCreated(new ReviewResource($review), 'Thank you for your fragrance impression.');
    }
}

