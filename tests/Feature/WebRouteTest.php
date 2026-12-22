<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class WebRouteTest extends TestCase
{
    use \Illuminate\Foundation\Testing\DatabaseTransactions;
    /**
     * Test that all frontend named routes resolve to web URLs and never API endpoints.
     */
    public function test_frontend_routes_never_resolve_to_api(): void
    {
        $routes = [
            'home' => '/',
            'products.index' => '/products',
            'product.detail' => '/product',
            'collections' => '/collections',
            'about' => '/about',
            'contact' => '/contact',
            'cart.index' => '/cart',
            'checkout.index' => '/checkout',
            'orders.my' => '/my-orders',
            'login' => '/login',
            'register' => '/register',
        ];

        foreach ($routes as $name => $expectedPath) {
            $url = route($name);
            $this->assertStringNotContainsString('/api/', $url, "Route {$name} should not point to an API endpoint.");
            $path = parse_url($url, PHP_URL_PATH) ?: '/';
            $this->assertEquals($expectedPath, $path, "Route {$name} should resolve to path {$expectedPath}");
        }
    }
    public function test_public_pages_render_successfully(): void
    {
        $routes = [
            '/',
            '/products',
            '/product',
            '/product/1',
            '/product/oud-royale-extrait',
            '/collections',
            '/about',
            '/contact',
            '/cart',
            '/my-orders',
            '/login',
            '/register',
            '/admin/login',
        ];

        foreach ($routes as $route) {
            $response = $this->get($route);
            $response->assertStatus(200);
        }
    }

    /**
     * Test checkout requires an account for guests and renders for authenticated customers.
     */
    public function test_checkout_requires_account_and_renders_for_authenticated_customer(): void
    {
        // 1. Guest redirected to login
        $guestRes = $this->get('/checkout');
        $guestRes->assertRedirect(route('login'));

        // 2. Customer can access checkout
        $customer = User::factory()->create(['role' => 'customer']);
        $authRes = $this->actingAs($customer)->get('/checkout');
        $authRes->assertStatus(200);
    }

    /**
     * Test admin panel routes render when authenticated as admin.
     */
    public function test_admin_panel_routes_render(): void
    {
        $admin = User::whereIn('role', ['admin', 'super_admin'])->first();
        $this->assertNotNull($admin);

        $adminRoutes = [
            '/admin/dashboard',
            '/admin/products',
            '/admin/products/create',
            '/admin/categories',
            '/admin/brands',
            '/admin/collections',
            '/admin/orders',
            '/admin/users',
            '/admin/coupons',
            '/admin/reviews',
            '/admin/payments',
            '/admin/settings',
        ];

        foreach ($adminRoutes as $route) {
            $response = $this->actingAs($admin)->get($route);
            $response->assertStatus(200);
        }
    }

    /**
     * Test admin orders page passes zero counts when database is empty.
     */
    public function test_admin_orders_metrics_zero_when_empty(): void
    {
        \App\Models\OrderItem::query()->delete();
        \App\Models\Payment::query()->delete();
        \App\Models\Order::query()->delete();

        $admin = User::whereIn('role', ['admin', 'super_admin'])->first();
        $response = $this->actingAs($admin)->get('/admin/orders');

        $response->assertStatus(200);
        $response->assertViewHas('pendingCount', 0);
        $response->assertViewHas('shippedCount', 0);
        $response->assertViewHas('deliveredCount', 0);
    }
    public function test_client_registration_stores_in_database(): void
    {
        $email = 'client_web_' . time() . '@example.com';

        $response = $this->post('/register', [
            'first_name' => 'Élodie',
            'last_name' => 'Laurent',
            'email' => $email,
            'password' => 'secret1234',
            'password_confirmation' => 'secret1234',
            'phone' => '+33 1 42 68 00 00',
            'preferred_family' => 'Floral Rose',
            'terms' => 'on',
        ]);

        $response->assertRedirect(route('home'));

        $this->assertDatabaseHas('users', [
            'email' => $email,
            'role' => 'customer',
            'tier' => 'Privé Silver',
        ]);
    }

    /**
     * Test client needs an account to order: guests are redirected to login, while registered clients can order.
     */
    public function test_order_requires_account(): void
    {
        $brand = \App\Models\Brand::firstOrCreate(['name' => 'Maison Test'], ['origin' => 'Paris', 'status' => 'active']);
        $cat = \App\Models\Category::firstOrCreate(['name' => 'Extrait Test'], ['oil_concentration' => '32%', 'status' => 'active']);
        $product = \App\Models\Product::firstOrCreate(
            ['name' => 'Test Fragrance'],
            [
                'brand_id' => $brand->id,
                'category_id' => $cat->id,
                'slug' => 'test-fragrance',
                'sku' => 'TEST-001',
                'price' => 195.00,
                'stock' => 20,
                'status' => 'active',
            ]
        );

        // 1. Add product to cart
        $cartResponse = $this->post('/cart/add', [
            'product_id' => $product->id,
            'quantity' => 1,
            'size' => '100ml / 3.4 FL. OZ.',
        ]);
        $cartResponse->assertSessionHas('cart');

        // 2. Unauthenticated guest attempts checkout -> redirected to login
        $guestEmail = 'guest_' . time() . '@paris.fr';
        $orderData = [
            'first_name' => 'Camille',
            'last_name' => 'Dubois',
            'email' => $guestEmail,
            'phone' => '+33 6 12 34 56 78',
            'address' => '10 Rue de la Paix',
            'city' => 'Paris',
            'postal_code' => '75001',
            'country' => 'France',
            'payment_method' => 'cash_on_delivery',
        ];

        $guestCheckout = $this->post('/checkout', $orderData);
        $guestCheckout->assertRedirect(route('login'));

        // 3. Authenticated customer submits checkout -> successful order created
        $customer = User::factory()->create(['email' => $guestEmail, 'role' => 'customer']);
        $authCheckout = $this->actingAs($customer)->post('/checkout', $orderData);
        $authCheckout->assertRedirect(route('orders.my'));

        $this->assertDatabaseHas('orders', [
            'customer_email' => $guestEmail,
            'user_id' => $customer->id,
        ]);
    }
}
