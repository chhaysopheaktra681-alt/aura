<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'order_id',
        'transaction_id',
        'gateway',
        'amount',
        'currency',
        'status',
        'payment_method_details',
        'payload',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'payload' => 'array',
        ];
    }

    /**
     * Get the order associated with this payment transaction.
     *
     * @return BelongsTo<Order, $this>
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Check if payment is settled.
     */
    public function isSettled(): bool
    {
        return strtolower($this->status) === 'settled';
    }

    /**
     * Formatted amount with currency.
     */
    public function formattedAmount(): string
    {
        return '$' . number_format((float) $this->amount, 2) . ' ' . strtoupper($this->currency);
    }
}

