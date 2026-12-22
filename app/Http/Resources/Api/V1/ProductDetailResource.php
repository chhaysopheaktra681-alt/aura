<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\Product
 */
class ProductDetailResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'subtitle' => $this->subtitle,
            'sku' => $this->sku,
            'brand' => new BrandResource($this->whenLoaded('brand')),
            'category' => new CategoryResource($this->whenLoaded('category')),
            'collection' => new CollectionResource($this->whenLoaded('collection')),
            'price' => (float) $this->price,
            'formatted_price' => $this->formattedPrice(),
            'original_price' => $this->original_price ? (float) $this->original_price : null,
            'discount_percentage' => $this->discountPercentage(),
            'stock' => $this->stock,
            'in_stock' => $this->isInStock(),
            'concentration' => $this->concentration,
            'gender' => $this->gender,
            'family' => $this->family,
            'default_size' => $this->default_size,
            'available_sizes' => $this->getAvailableSizes(),
            'notes_pyramid' => [
                'top_notes' => $this->top_notes,
                'heart_notes' => $this->heart_notes,
                'base_notes' => $this->base_notes,
            ],
            'description' => $this->description,
            'image' => $this->image,
            'gallery' => $this->gallery ?? [],
            'badge' => $this->badge,
            'badge_class' => $this->badge_class,
            'rating' => (float) $this->rating,
            'reviews_count' => $this->reviews_count,
            'is_featured' => $this->is_featured,
            'is_new' => $this->is_new,
            'status' => $this->status,
            'variants' => $this->variants->map(fn($v) => [
                'id' => $v->id,
                'size' => $v->size,
                'sku' => $v->sku,
                'price' => $v->effectivePrice(),
                'stock' => $v->stock,
                'in_stock' => $v->isInStock(),
            ]),
            'recent_reviews' => ReviewResource::collection($this->whenLoaded('reviews')),
        ];
    }
}

