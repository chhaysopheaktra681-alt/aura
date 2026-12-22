<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'role',
        'tier',
        'avatar',
        'preferred_family',
        'total_spent',
        'status',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'total_spent' => 'decimal:2',
        ];
    }

    /**
     * Get all orders placed by the user.
     *
     * @return HasMany<Order, $this>
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Get all reviews submitted by the user.
     *
     * @return HasMany<Review, $this>
     */
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    /**
     * Get all shipping and billing addresses for the user.
     *
     * @return HasMany<UserAddress, $this>
     */
    public function addresses(): HasMany
    {
        return $this->hasMany(UserAddress::class);
    }

    /**
     * Get the user's default shipping address.
     *
     * @return HasOne<UserAddress, $this>
     */
    public function defaultAddress(): HasOne
    {
        return $this->hasOne(UserAddress::class)->where('is_default', true);
    }

    /**
     * Get all wishlist records.
     *
     * @return HasMany<Wishlist, $this>
     */
    public function wishlists(): HasMany
    {
        return $this->hasMany(Wishlist::class);
    }

    /**
     * Get the products in the user's wishlist.
     *
     * @return BelongsToMany<Product, $this>
     */
    public function wishlistProducts(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'wishlists')->withTimestamps();
    }

    /**
     * Boot the model and guard Super Admin from deletion.
     */
    protected static function boot(): void
    {
        parent::boot();

        static::deleting(function (User $user): bool {
            if ($user->isSuperAdmin()) {
                throw new \Exception('The Super Admin account is permanently protected and cannot be deleted.');
            }
            return true;
        });
    }

    /**
     * Check if user is an administrator (either admin or super_admin).
     */
    public function isAdmin(): bool
    {
        $role = strtolower((string) $this->role);
        return in_array($role, ['admin', 'super_admin', 'superadmin']);
    }

    /**
     * Check if user is the immortal Super Admin.
     */
    public function isSuperAdmin(): bool
    {
        $role = strtolower((string) $this->role);
        return in_array($role, ['super_admin', 'superadmin'])
            || $this->email === 'admin@aura-parfume.com'
            || $this->email === 'admin@aura-parfum.com'
            || $this->email === 'chhaysopheaktra@gmail.com'
            || (int) $this->id === 1;
    }

    /**
     * Check if user is a VIP tier member.
     */
    public function isVip(): bool
    {
        if (strtolower((string) $this->role) === 'vip') {
            return true;
        }

        $tier = strtolower((string) $this->tier);
        return str_contains($tier, 'gold') || str_contains($tier, 'diamond') || str_contains($tier, 'vip');
    }

    /**
     * Format the total spent as a currency string.
     */
    public function formattedTotalSpent(): string
    {
        return '$' . number_format((float) $this->total_spent, 2);
    }
}
