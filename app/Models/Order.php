<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'order_number',
        'user_id',
        'coupon_id',
        'customer_name',
        'customer_email',
        'customer_phone',
        'shipping_address',
        'shipping_city',
        'shipping_state',
        'shipping_postal_code',
        'shipping_country',
        'subtotal',
        'discount_amount',
        'shipping_cost',
        'tax_amount',
        'total_amount',
        'payment_method',
        'payment_status',
        'order_status',
        'complimentary_sample_1',
        'complimentary_sample_2',
        'gift_note',
        'admin_notes',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'shipping_cost' => 'decimal:2',
            'tax_amount' => 'decimal:2',
            'total_amount' => 'decimal:2',
        ];
    }

    /**
     * Boot the model.
     */
    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (Order $order): void {
            if (empty($order->order_number)) {
                $order->order_number = 'ORD-' . strtoupper(bin2hex(random_bytes(3)));
            }
        });
    }

    /**
     * Get the client who placed this order.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the coupon applied to this order.
     *
     * @return BelongsTo<Coupon, $this>
     */
    public function coupon(): BelongsTo
    {
        return $this->belongsTo(Coupon::class);
    }

    /**
     * Get individual perfume bottles in this order.
     *
     * @return HasMany<OrderItem, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Get the payment settlement record.
     *
     * @return HasOne<Payment, $this>
     */
    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }

    /**
     * Scope to paid orders, settled transactions, or fulfilled deliveries.
     *
     * @param Builder<Order> $query
     * @return Builder<Order>
     */
    public function scopePaid(Builder $query): Builder
    {
        return $query->where(function (Builder $q): void {
            $q->whereIn('payment_status', ['paid', 'settled'])
              ->orWhere('order_status', 'delivered');
        });
    }

    /**
     * Check if payment has been cleared or order delivered.
     */
    public function isPaid(): bool
    {
        return in_array(strtolower($this->payment_status), ['paid', 'settled'], true)
            || strtolower($this->order_status) === 'delivered';
    }

    /**
     * Check if order can be cancelled.
     */
    public function canCancel(): bool
    {
        return in_array(strtolower($this->order_status), ['pending', 'processing'], true);
    }

    /**
     * Get formatted total in USD.
     */
    public function formattedTotal(): string
    {
        return '$' . number_format((float) $this->total_amount, 2);
    }

    /**
     * Get status CSS badge class.
     */
    public function statusBadgeClass(): string
    {
        return match (strtolower($this->order_status)) {
            'delivered' => 'success',
            'shipped' => 'info',
            'processing' => 'warning',
            'cancelled' => 'danger',
            default => 'secondary',
        };
    }
}

