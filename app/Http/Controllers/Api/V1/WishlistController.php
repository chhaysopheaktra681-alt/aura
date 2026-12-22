<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Api\ApiController;
use App\Http\Resources\Api\V1\ProductResource;
use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WishlistController extends ApiController
{
    /**
     * Display client's curated fragrance wishlist.
     */
    public function index(Request $request): JsonResponse
    {
        $products = $request->user()->wishlistProducts()->with(['brand', 'category'])->get();

        return $this->respondWithSuccess(ProductResource::collection($products));
    }

    /**
     * Add or toggle a fragrance in the wishlist.
     */
    public function toggle(Request $request, int $productId): JsonResponse
    {
        $product = Product::find($productId);
        if (!$product) {
            return $this->respondNotFound('Fragrance not found.');
        }

        $user = $request->user();
        $existing = Wishlist::where('user_id', $user->id)->where('product_id', $product->id)->first();

        if ($existing) {
            $existing->delete();
            return $this->respondWithSuccess([
                'in_wishlist' => false,
                'product_id' => $product->id,
            ], 'Fragrance removed from wishlist.');
        }

        Wishlist::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
        ]);

        return $this->respondCreated([
            'in_wishlist' => true,
            'product' => new ProductResource($product),
        ], 'Fragrance added to your private wishlist.');
    }

    /**
     * Remove a fragrance from the wishlist.
     */
    public function destroy(Request $request, int $productId): JsonResponse
    {
        $user = $request->user();
        Wishlist::where('user_id', $user->id)->where('product_id', $productId)->delete();

        return $this->respondWithSuccess(null, 'Fragrance removed from wishlist.');
    }
}

