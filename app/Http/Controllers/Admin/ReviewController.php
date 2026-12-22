<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReviewController extends Controller
{
    /**
     * Display client fragrance reviews directly from database.
     */
    public function index(): View
    {
        $dbReviews = Review::with('product')->latest()->get();

        $reviews = $dbReviews->map(function (Review $r): array {
            return [
                'id' => $r->id,
                'customer' => $r->customer_name,
                'product' => $r->product?->name ?? 'Vault Formulation',
                'rating' => $r->rating,
                'headline' => $r->headline ?: 'Olfactory Review',
                'comment' => $r->comment,
                'status' => ucfirst($r->status),
                'date' => $r->created_at?->format('Y-m-d') ?? '',
            ];
        });

        return view('admin.system.review', compact('reviews'));
    }

    /**
     * Approve or hide a review in database.
     */
    public function toggleStatus(Request $request, string $id): RedirectResponse
    {
        $review = Review::findOrFail($id);
        $newStatus = $review->status === 'approved' ? 'rejected' : 'approved';
        $review->update(['status' => $newStatus]);

        // Recalculate parent product's rating
        $product = Product::find($review->product_id);
        if ($product) {
            $avg = $product->reviews()->approved()->avg('rating') ?: 5.0;
            $count = $product->reviews()->approved()->count();
            $product->update([
                'rating' => round($avg, 2),
                'reviews_count' => $count,
            ]);
        }

        return redirect()->route('admin.reviews.index')->with('success', "Review #{$id} status updated to " . ucfirst($newStatus) . ".");
    }
}
