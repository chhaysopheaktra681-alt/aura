<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\ApiController;
use App\Http\Resources\Api\V1\ReviewResource;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReviewController extends ApiController
{
    /**
     * List all submitted customer reviews for moderation.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Review::with(['product', 'user'])->latest();

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        $reviews = $query->paginate($request->query('per_page', 15));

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
     * Approve or reject a review.
     */
    public function updateStatus(Request $request, int $id): JsonResponse
    {
        $review = Review::find($id);
        if (!$review) {
            return $this->respondNotFound('Review not found.');
        }

        $validated = $request->validate([
            'status' => ['required', 'string', 'in:approved,rejected,pending'],
        ]);

        $review->update(['status' => $validated['status']]);

        // Recalculate parent product's rating if approved status changed
        $product = Product::find($review->product_id);
        if ($product) {
            $avgRating = $product->reviews()->approved()->avg('rating') ?: 5.0;
            $count = $product->reviews()->approved()->count();
            $product->update([
                'rating' => round($avgRating, 2),
                'reviews_count' => $count,
            ]);
        }

        return $this->respondWithSuccess(new ReviewResource($review), "Review status updated to '{$validated['status']}'.");
    }

    /**
     * Delete review.
     */
    public function destroy(int $id): JsonResponse
    {
        $review = Review::find($id);
        if (!$review) {
            return $this->respondNotFound('Review not found.');
        }

        $productId = $review->product_id;
        $review->delete();

        $product = Product::find($productId);
        if ($product) {
            $avgRating = $product->reviews()->approved()->avg('rating') ?: 5.0;
            $count = $product->reviews()->approved()->count();
            $product->update([
                'rating' => round($avgRating, 2),
                'reviews_count' => $count,
            ]);
        }

        return $this->respondWithSuccess(null, 'Review deleted.');
    }
}

