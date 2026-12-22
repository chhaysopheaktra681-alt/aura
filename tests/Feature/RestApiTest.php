<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Tests\TestCase;

class RestApiTest extends TestCase
{
    use \Illuminate\Foundation\Testing\DatabaseTransactions;
    /**
     * Test public catalogue listing and search.
     */
    public function test_public_products_endpoint(): void
    {
        $response = $this->getJson('/api/v1/products');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data' => [
                    '*' => [
                        'id',
                        'name',
                        'slug',
                        'price',
                        'formatted_price',
                        'stock',
                        'concentration',
                        'gender',
                        'family',
                    ],
                ],
                'meta' => ['current_page', 'total'],
            ]);
    }

    private function getOrCreateTestProduct(): Product
    {
        $brand = Brand::first() ?? Brand::create(['name' => 'AURA TEST MAISON ' . uniqid(), 'slug' => 'aura-test-maison-' . uniqid()]);
        $category = Category::first() ?? Category::create(['name' => 'Extrait Test Family ' . uniqid(), 'slug' => 'extrait-test-' . uniqid()]);

        return Product::first() ?? Product::create([
            'brand_id' => $brand->id,
            'category_id' => $category->id,
            'name' => 'Elixir Rare Test',
            'slug' => 'elixir-rare-test-' . uniqid(),
            'sku' => 'TEST-SKU-' . uniqid(),
            'price' => 280.00,
            'stock' => 25,
            'status' => 'active',
            'concentration' => '32% Extrait',
            'top_notes' => 'Saffron, Bergamot',
            'heart_notes' => 'Damask Rose, Jasmine',
            'base_notes' => 'Cambodian Agarwood, Amber',
        ]);
    }

    private function getOrCreateCustomer(): User
    {
        return User::where('role', 'customer')->first() ?? User::create([
            'name' => 'Test Customer',
            'email' => 'customer_test_' . uniqid() . '@example.com',
            'password' => bcrypt('password123'),
            'role' => 'customer',
            'status' => 'active',
        ]);
    }

    /**
     * Test product details with olfactory pyramid accords.
     */
    public function test_product_detail_endpoint(): void
    {
        $product = $this->getOrCreateTestProduct();
        $this->assertNotNull($product);

        $response = $this->getJson("/api/v1/products/{$product->slug}");

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [
                    'id' => $product->id,
                    'name' => $product->name,
                ],
            ]);
    }

    /**
     * Test Maisons and Categories endpoints.
     */
    public function test_brands_and_categories_endpoints(): void
    {
        $this->getJson('/api/v1/brands')
            ->assertStatus(200)
            ->assertJson(['success' => true]);

        $this->getJson('/api/v1/categories')
            ->assertStatus(200)
            ->assertJson(['success' => true]);

        $this->getJson('/api/v1/collections')
            ->assertStatus(200)
            ->assertJson(['success' => true]);
    }

    /**
     * Test coupon validation endpoint.
     */
    public function test_coupon_validation_endpoint(): void
    {
        Coupon::firstOrCreate(
            ['code' => 'PRIVELUXE'],
            [
                'type' => 'percentage',
                'value' => 15.00,
                'min_spend' => 100.00,
                'status' => 'active',
            ]
        );

        $response = $this->postJson('/api/v1/coupons/validate', [
            'code' => 'PRIVELUXE',
            'subtotal' => 200.00,
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [
                    'subtotal' => 200.00,
                    'discount_amount' => 30.00,
                    'new_subtotal' => 170.00,
                ],
            ]);
    }

    /**
     * Test client registration and login token issuance.
     */
    public function test_authentication_endpoints(): void
    {
        $uniqueEmail = 'client_' . time() . '@paris-perfume.fr';

        // 1. Register
        $registerResponse = $this->postJson('/api/v1/auth/register', [
            'name' => 'Clara Delacroix',
            'email' => $uniqueEmail,
            'password' => 'SecretPass123!',
            'phone' => '+33 6 99 88 77 66',
            'preferred_family' => 'Floral Rose',
        ]);

        $registerResponse->assertStatus(201)
            ->assertJsonStructure([
                'success',
                'data' => [
                    'user' => ['id', 'name', 'email', 'tier'],
                    'token',
                    'token_type',
                ],
            ]);

        $token = $registerResponse->json('data.token');

        // 2. Profile Me with Bearer Token
        $this->withToken($token)
            ->getJson('/api/v1/auth/me')
            ->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [
                    'email' => $uniqueEmail,
                    'tier' => 'Privé Silver',
                ],
            ]);

        // 3. Logout
        $this->withToken($token)
            ->postJson('/api/v1/auth/logout')
            ->assertStatus(200);
    }

    /**
     * Test complete Order placement lifecycle via REST API.
     */
    public function test_order_placement_and_cancellation(): void
    {
        $user = $this->getOrCreateCustomer();
        $this->assertNotNull($user);

        $product = $this->getOrCreateTestProduct();
        $this->assertNotNull($product);

        $token = $user->createToken('test-token')->plainTextToken;

        // Place Order
        $orderResponse = $this->withToken($token)
            ->postJson('/api/v1/orders', [
                'items' => [
                    [
                        'product_id' => $product->id,
                        'quantity' => 1,
                    ],
                ],
                'shipping_address' => '22 Rue du Faubourg Saint-Honoré',
                'shipping_city' => 'Paris',
                'shipping_postal_code' => '75008',
                'shipping_country' => 'France',
                'coupon_code' => 'PRIVELUXE',
                'complimentary_sample_1' => 'Santal Céleste (2ml)',
                'gift_note' => 'With compliments.',
            ]);

        $orderResponse->assertStatus(201)
            ->assertJsonStructure([
                'success',
                'data' => [
                    'id',
                    'order_number',
                    'financials' => ['total_amount'],
                    'items',
                ],
            ]);

        $orderNumber = $orderResponse->json('data.order_number');

        // Retrieve Order Invoice
        $this->withToken($token)
            ->getJson("/api/v1/orders/{$orderNumber}")
            ->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [
                    'order_number' => $orderNumber,
                ],
            ]);

        // Cancel Order
        $this->withToken($token)
            ->postJson("/api/v1/orders/{$orderNumber}/cancel")
            ->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [
                    'fulfillment' => [
                        'order_status' => 'cancelled',
                    ],
                ],
            ]);
    }

    /**
     * Test Client Wishlist and Address Book endpoints.
     */
    public function test_wishlist_and_address_endpoints(): void
    {
        $user = $this->getOrCreateCustomer();
        $token = $user->createToken('test-token')->plainTextToken;
        $product = $this->getOrCreateTestProduct();

        // 1. Toggle Wishlist
        \App\Models\Wishlist::where('user_id', $user->id)->delete();
        $this->withToken($token)
            ->postJson("/api/v1/wishlist/{$product->id}")
            ->assertStatus(201)
            ->assertJson([
                'success' => true,
                'data' => ['in_wishlist' => true],
            ]);

        // 2. Add Address
        $this->withToken($token)
            ->postJson('/api/v1/addresses', [
                'type' => 'shipping',
                'first_name' => 'Jean',
                'last_name' => 'Moreau',
                'address_line_1' => '5 Boulevard Haussmann',
                'city' => 'Paris',
                'postal_code' => '75009',
                'country' => 'France',
                'is_default' => true,
            ])
            ->assertStatus(201)
            ->assertJson([
                'success' => true,
                'data' => [
                    'city' => 'Paris',
                    'is_default' => true,
                ],
            ]);
    }

    /**
     * Test Admin Authorization Security and Dashboard metrics.
     */
    public function test_admin_endpoints_and_security_gate(): void
    {
        $customer = $this->getOrCreateCustomer();
        $admin = User::whereIn('role', ['admin', 'super_admin'])->first();

        $customerToken = $customer->createToken('cust-token')->plainTextToken;
        $adminToken = $admin->createToken('admin-token')->plainTextToken;

        // 1. Regular customer accessing admin endpoint -> 403 Forbidden
        $this->withToken($customerToken)
            ->getJson('/api/v1/admin/dashboard')
            ->assertStatus(403)
            ->assertJson(['success' => false]);

        // 2. Admin accessing admin dashboard -> 200 OK with metrics
        auth()->forgetGuards();
        $res = $this->withToken($adminToken)
            ->getJson('/api/v1/admin/dashboard');
        $res->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data' => [
                    'metrics' => [
                        'total_revenue',
                        'total_orders',
                        'catalogue_flacons',
                        'registered_clients',
                    ],
                ],
            ]);

        // 3. Admin creating a fragrance
        $brand = Brand::first() ?? Brand::create(['name' => 'Admin Test Brand ' . uniqid(), 'slug' => 'admin-test-brand-' . uniqid()]);
        $category = Category::first() ?? Category::create(['name' => 'Admin Test Cat ' . uniqid(), 'slug' => 'admin-test-cat-' . uniqid()]);
        $skuCode = 'TEST-PERF-' . time() . '-' . rand(100, 999);

        $createResponse = $this->withToken($adminToken)
            ->postJson('/api/v1/admin/products', [
                'name' => 'Iris Impérial ' . time(),
                'sku' => $skuCode,
                'brand_id' => $brand->id,
                'category_id' => $category->id,
                'price' => 310.00,
                'stock' => 15,
                'concentration' => '30% Extrait',
                'gender' => 'Unisex',
                'family' => 'Floral Powdery',
                'description' => 'Rare Florentine iris notes.',
            ]);

        $createResponse->assertStatus(201)
            ->assertJson([
                'success' => true,
                'data' => [
                    'sku' => $skuCode,
                    'price' => 310.00,
                ],
            ]);
    }
}
