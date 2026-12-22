<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\Product
 */
class ProductResource extends JsonResource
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
            'brand' => $this->brand ? [
                'id' => $this->brand->id,
                'name' => $this->brand->name,
                'slug' => $this->brand->slug,
            ] : null,
            'category' => $this->category ? [
                'id' => $this->category->id,
                'name' => $this->category->name,
                'slug' => $this->category->slug,
            ] : null,
            'collection' => $this->collection ? [
                'id' => $this->collection->id,
                'name' => $this->collection->name,
                'slug' => $this->collection->slug,
            ] : null,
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
            'badge' => $this->badge,
            'badge_class' => $this->badge_class,
            'rating' => (float) $this->rating,
            'reviews_count' => $this->reviews_count,
            'is_featured' => $this->is_featured,
            'is_new' => $this->is_new,
            'image' => $this->image,
            'status' => $this->status,
        ];
    }
}

