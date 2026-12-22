<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProductVariant extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'product_id',
        'size',
        'sku',
        'price',
        'price_adjustment',
        'stock',
        'status',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'price_adjustment' => 'decimal:2',
            'stock' => 'integer',
        ];
    }

    /**
     * Get the parent fragrance product.
     *
     * @return BelongsTo<Product, $this>
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Get order items that ordered this specific variant.
     *
     * @return HasMany<OrderItem, $this>
     */
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Calculate effective price for this flacon size.
     */
    public function effectivePrice(): float
    {
        if ($this->price !== null && (float) $this->price > 0) {
            return (float) $this->price;
        }

        $base = $this->product ? (float) $this->product->price : 0.0;
        return max(0.0, $base + (float) $this->price_adjustment);
    }

    /**
     * Check if variant has inventory.
     */
    public function isInStock(): bool
    {
        return $this->stock > 0;
    }
}

