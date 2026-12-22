<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Collection;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Review;
use App\Models\Setting;
use App\Models\User;
use App\Models\UserAddress;
use App\Models\Wishlist;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Tests\TestCase;

class DatabaseAndModelTest extends TestCase
{
    use \Illuminate\Foundation\Testing\DatabaseTransactions;
    /**
     * Test User creation and roles.
     */
    public function test_user_creation_and_attributes(): void
    {
        $admin = User::whereIn('role', ['admin', 'super_admin'])->first();
        $this->assertNotNull($admin);
        $this->assertTrue($admin->isAdmin());

        $client = User::create([
            'name' => 'Madame Cecile ' . Str::random(4),
            'email' => 'client_' . Str::random(6) . '@example.com',
            'password' => Hash::make('password123'),
            'role' => 'customer',
            'tier' => 'Privé Gold',
            'total_spent' => 1250.00,
            'status' => 'active',
        ]);

        $this->assertFalse($client->isAdmin());
        $this->assertTrue($client->isVip());
        $this->assertEquals('$1,250.00', $client->formattedTotalSpent());
    }

    /**
     * Test Brand and Category dynamic creation and relationship with Product.
     */
    public function test_brand_and_category_creation_and_product_relation(): void
    {
        $brand = Brand::create([
            'name' => 'MAISON TEST ' . Str::random(4),
            'origin' => 'Paris, France',
            'status' => 'active',
        ]);
        $this->assertNotEmpty($brand->slug);

        $category = Category::create([
            'name' => 'Extrait Test ' . Str::random(4),
            'oil_concentration' => '32%',
            'status' => 'active',
        ]);
        $this->assertNotEmpty($category->slug);

        $product = Product::create([
            'brand_id' => $brand->id,
            'category_id' => $category->id,
            'name' => 'Elixir Rare ' . Str::random(4),
            'sku' => 'SKU-' . strtoupper(Str::random(6)),
            'price' => 280.00,
            'original_price' => 320.00,
            'stock' => 10,
            'concentration' => '32% Extrait',
            'status' => 'active',
        ]);

        $this->assertInstanceOf(Brand::class, $product->brand);
        $this->assertInstanceOf(Category::class, $product->category);
        $this->assertTrue($product->isInStock());
        $this->assertEquals('$280.00', $product->formattedPrice());
        $this->assertGreaterThan(0, $product->discountPercentage());
    }

    /**
     * Test Collection creation and scope.
     */
    public function test_collection_creation_and_scopes(): void
    {
        $collection = Collection::create([
            'name' => 'Vault Reserve ' . Str::random(4),
            'season' => 'Winter Vault',
            'is_featured' => true,
            'status' => 'published',
        ]);

        $this->assertTrue($collection->is_featured);
        $this->assertContains($collection->id, Collection::published()->pluck('id'));
        $this->assertContains($collection->id, Collection::featured()->pluck('id'));
    }

    /**
     * Test Coupon creation and discount calculation.
     */
    public function test_coupon_creation_and_discount(): void
    {
        $code = 'TEST' . strtoupper(Str::random(4));
        $coupon = Coupon::create([
            'code' => $code,
            'type' => 'percentage',
            'value' => 20.00,
            'min_spend' => 100.00,
            'status' => 'active',
        ]);

        $this->assertTrue($coupon->isValid(150.00));
        $this->assertFalse($coupon->isValid(50.00));
        $this->assertEquals(30.00, $coupon->calculateDiscount(150.00));
        $this->assertEquals('20%', $coupon->formattedDiscount());
    }

    /**
     * Test Order, OrderItem, and Payment creation.
     */
    public function test_order_and_payment_creation(): void
    {
        $user = User::first();
        $brand = Brand::firstOrCreate(['name' => 'AURA ROYAL'], ['slug' => 'aura-royal', 'status' => 'active']);
        $cat = Category::firstOrCreate(['name' => 'Parfum Royal'], ['slug' => 'parfum-royal', 'status' => 'active']);

        $product = Product::create([
            'brand_id' => $brand->id,
            'category_id' => $cat->id,
            'name' => 'Royal Scent ' . Str::random(4),
            'sku' => 'ROYAL-' . strtoupper(Str::random(6)),
            'price' => 250.00,
            'stock' => 15,
            'status' => 'active',
        ]);

        $order = Order::create([
            'user_id' => $user->id,
            'customer_name' => $user->name,
            'customer_email' => $user->email,
            'shipping_address' => '10 Place Vendôme, Paris',
            'subtotal' => 250.00,
            'total_amount' => 250.00,
            'payment_status' => 'settled',
            'order_status' => 'processing',
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'product_name' => $product->name,
            'price' => 250.00,
            'quantity' => 1,
            'total' => 250.00,
        ]);

        $payment = Payment::create([
            'order_id' => $order->id,
            'transaction_id' => 'TXN-' . strtoupper(Str::random(8)),
            'gateway' => 'stripe',
            'amount' => 250.00,
            'currency' => 'USD',
            'status' => 'settled',
        ]);

        $this->assertTrue($order->isPaid());
        $this->assertTrue($order->canCancel());
        $this->assertEquals('$250.00', $order->formattedTotal());
        $this->assertTrue($payment->isSettled());
    }

    /**
     * Test Review creation and recalculation.
     */
    public function test_review_creation(): void
    {
        $brand = Brand::firstOrCreate(['name' => 'AURA MAJESTE'], ['slug' => 'aura-majeste', 'status' => 'active']);
        $cat = Category::firstOrCreate(['name' => 'Extrait'], ['slug' => 'extrait', 'status' => 'active']);

        $product = Product::create([
            'brand_id' => $brand->id,
            'category_id' => $cat->id,
            'name' => 'Rose Nuit ' . Str::random(4),
            'sku' => 'RN-' . strtoupper(Str::random(6)),
            'price' => 190.00,
            'stock' => 10,
            'status' => 'active',
        ]);

        $review = Review::create([
            'product_id' => $product->id,
            'customer_name' => 'Isabelle M.',
            'rating' => 5,
            'headline' => 'Enchanting rose sillage',
            'comment' => 'The purest Damask rose essence.',
            'status' => 'approved',
        ]);

        $this->assertEquals('approved', $review->status);
        $this->assertEquals($product->id, $review->product->id);
    }

    /**
     * Test Setting model.
     */
    public function test_setting_store_and_retrieve(): void
    {
        Setting::set('custom_shipping_fee', 35.00, 'float');
        $this->assertEquals(35.00, Setting::get('custom_shipping_fee'));
    }
}
