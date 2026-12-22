<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'brand_id',
        'category_id',
        'collection_id',
        'name',
        'slug',
        'subtitle',
        'sku',
        'price',
        'original_price',
        'stock',
        'concentration',
        'gender',
        'family',
        'default_size',
        'top_notes',
        'heart_notes',
        'base_notes',
        'description',
        'image',
        'gallery',
        'badge',
        'badge_class',
        'rating',
        'reviews_count',
        'is_featured',
        'is_new',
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
            'original_price' => 'decimal:2',
            'stock' => 'integer',
            'rating' => 'decimal:2',
            'reviews_count' => 'integer',
            'is_featured' => 'boolean',
            'is_new' => 'boolean',
            'gallery' => 'array',
        ];
    }

    /**
     * Boot the model.
     */
    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (Product $product): void {
            if (empty($product->slug)) {
                $baseSlug = Str::slug($product->name);
                $slug = $baseSlug;
                $counter = 1;
                while (static::withTrashed()->where('slug', $slug)->exists()) {
                    $slug = $baseSlug . '-' . $counter;
                    $counter++;
                }
                $product->slug = $slug;
            }

            if (empty($product->sku)) {
                do {
                    $sku = 'AUR-' . strtoupper(Str::random(8));
                } while (static::withTrashed()->where('sku', $sku)->exists());
                $product->sku = $sku;
            }
        });
    }

    /**
     * Get the brand/maison that crafted this fragrance.
     *
     * @return BelongsTo<Brand, $this>
     */
    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    /**
     * Get the olfactory category of this fragrance.
     *
     * @return BelongsTo<Category, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get the seasonal or curated collection for this fragrance.
     *
     * @return BelongsTo<Collection, $this>
     */
    public function collection(): BelongsTo
    {
        return $this->belongsTo(Collection::class);
    }

    /**
     * Get all size variants for this product.
     *
     * @return HasMany<ProductVariant, $this>
     */
    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }

    /**
     * Get all customer reviews for this fragrance.
     *
     * @return HasMany<Review, $this>
     */
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    /**
     * Get all order item lines for this fragrance.
     *
     * @return HasMany<OrderItem, $this>
     */
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Get all wishlist occurrences for this fragrance.
     *
     * @return HasMany<Wishlist, $this>
     */
    public function wishlists(): HasMany
    {
        return $this->hasMany(Wishlist::class);
    }

    /**
     * Scope to active catalogue products.
     *
     * @param Builder<Product> $query
     * @return Builder<Product>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope to featured fragrances for hero/highlights.
     *
     * @param Builder<Product> $query
     * @return Builder<Product>
     */
    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    /**
     * Scope to new arrivals.
     *
     * @param Builder<Product> $query
     * @return Builder<Product>
     */
    public function scopeNewArrivals(Builder $query): Builder
    {
        return $query->where('is_new', true);
    }

    /**
     * Scope filter by gender appeal.
     *
     * @param Builder<Product> $query
     * @param string $gender
     * @return Builder<Product>
     */
    public function scopeByGender(Builder $query, string $gender): Builder
    {
        return $query->where(function (Builder $sub) use ($gender): void {
            $sub->where('gender', $gender)->orWhere('gender', 'Unisex');
        });
    }

    /**
     * Scope filter by olfactory family.
     *
     * @param Builder<Product> $query
     * @param string $family
     * @return Builder<Product>
     */
    public function scopeByFamily(Builder $query, string $family): Builder
    {
        return $query->where('family', 'LIKE', "%{$family}%");
    }

    /**
     * Check if product has available stock.
     */
    public function isInStock(): bool
    {
        return $this->stock > 0;
    }

    /**
     * Get formatted USD price.
     */
    public function formattedPrice(): string
    {
        return '$' . number_format((float) $this->price, 2);
    }

    /**
     * Calculate discount percentage if original price is set.
     */
    public function discountPercentage(): ?int
    {
        if ($this->original_price && $this->original_price > $this->price) {
            $diff = (float) $this->original_price - (float) $this->price;
            return (int) round(($diff / (float) $this->original_price) * 100);
        }

        return null;
    }

    /**
     * Get available sizes list, falling back to variants or defaults.
     *
     * @return array<int, string>
     */
    public function getAvailableSizes(): array
    {
        if ($this->relationLoaded('variants') && $this->variants->isNotEmpty()) {
            return $this->variants->pluck('size')->all();
        }

        return ['50ml', '100ml', '200ml Refill'];
    }

    /**
     * Get product image URL.
     */
    public function getImageUrlAttribute(): string
    {
        if (!empty($this->image)) {
            if (str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://')) {
                return $this->image;
            }
            return asset($this->image);
        }

        return 'https://images.unsplash.com/photo-1592945403244-b3fbafd7f539?auto=format&fit=crop&w=800&q=80';
    }

    /**
     * Get all full URLs for images in the gallery array.
     *
     * @return array<int, string>
     */
    public function getGalleryUrlsAttribute(): array
    {
        $urls = [];
        if (!empty($this->gallery) && is_array($this->gallery)) {
            foreach ($this->gallery as $item) {
                if (!empty($item) && is_string($item)) {
                    if (str_starts_with($item, 'http://') || str_starts_with($item, 'https://')) {
                        $urls[] = $item;
                    } else {
                        $urls[] = asset($item);
                    }
                }
            }
        }

        return $urls;
    }

    /**
     * Get all combined images (primary image first, followed by folder images on disk and gallery).
     *
     * @return array<int, string>
     */
    public function getAllImagesAttribute(): array
    {
        $urls = [];

        // 1. Primary image from database
        if (!empty($this->image_url)) {
            $urls[] = $this->image_url;
        }

        // 2. Discover extra images from disk under uploads/perfumes/{sku}/
        if (!empty($this->sku)) {
            $productDir = public_path('uploads/perfumes/' . $this->sku);
            if (is_dir($productDir)) {
                $files = glob($productDir . '/*.*');
                if ($files) {
                    natsort($files);
                    foreach ($files as $filePath) {
                        $filename = basename($filePath);
                        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
                        if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif', 'avif'], true)) {
                            $urls[] = asset('uploads/perfumes/' . $this->sku . '/' . $filename);
                        }
                    }
                }
            }
        }

        // 3. Fallback to gallery attribute if any
        if (!empty($this->gallery_urls)) {
            $urls = array_merge($urls, $this->gallery_urls);
        }

        return array_values(array_unique(array_filter($urls)));
    }
}

