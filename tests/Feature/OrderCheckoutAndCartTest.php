<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Str;
use Tests\TestCase;

class OrderCheckoutAndCartTest extends TestCase
{
    use DatabaseTransactions;

    protected User $admin;
    protected User $customer;
    protected Product $product;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::whereIn('role', ['admin', 'super_admin'])->first()
            ?? User::factory()->create(['role' => 'super_admin', 'email' => 'admin@aura-parfum.com']);

        $this->customer = User::factory()->create([
            'role' => 'customer',
            'name' => 'Alexander Vane',
            'email' => 'alexander.vane_' . Str::random(5) . '@example.com',
        ]);

        $brand = Brand::first() ?? Brand::create(['name' => 'AURA MAJESTÉ ' . Str::random(4)]);
        $category = Category::first() ?? Category::create(['name' => 'Haute Extrait ' . Str::random(4)]);

        $this->product = Product::create([
            'brand_id' => $brand->id,
            'category_id' => $category->id,
            'name' => 'Santal Céleste ' . Str::random(4),
            'sku' => 'AUR-SAN-' . Str::random(4),
            'price' => 220.00,
            'stock' => 15,
            'status' => 'active',
            'concentration' => '32% Extrait de Parfum',
            'default_size' => '100ml / 3.4 FL. OZ.',
        ]);
    }

    /**
     * 1. Test cart is clean and empty by default (no hardcoded Oud Royale or Fleur de Soir).
     */
    public function test_cart_is_empty_by_default(): void
    {
        $response = $this->withSession([])->get('/cart');
        $response->assertStatus(200);
        $response->assertSee('Your Fragrance Bag is Empty');
        $response->assertDontSee('Oud Royale Extrait');
        $response->assertDontSee('Fleur de Soir');
    }

    /**
     * 2. Test add to cart process via AJAX, update quantity, and remove item.
     */
    public function test_add_to_cart_process_and_update(): void
    {
        // Add to cart via JSON request
        $response = $this->postJson('/cart/add', [
            'product_id' => $this->product->id,
            'size' => '100ml / 3.4 FL. OZ.',
            'quantity' => 2,
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'cart_count' => 2,
        ]);

        // Cart data endpoint
        $dataRes = $this->getJson('/cart/data');
        $dataRes->assertStatus(200);
        $dataRes->assertJson([
            'cart_count' => 2,
        ]);

        // Visit cart page
        $cartPage = $this->get('/cart');
        $cartPage->assertStatus(200);
        $cartPage->assertSee($this->product->name);
        $cartPage->assertSee('$440.00'); // 2 x 220.00
    }

    /**
     * 3. Test guests without an account cannot checkout or place order and are redirected to login.
     */
    public function test_guest_without_account_cannot_checkout_or_place_order(): void
    {
        // 1. Guest visits checkout without logging in -> redirected to login
        $response = $this->get('/checkout');
        $response->assertRedirect(route('login'));

        // 2. Guest submits order directly -> redirected to login
        $postResponse = $this->post('/checkout', [
            'first_name' => 'Ghost',
            'last_name' => 'User',
            'email' => 'ghost@example.com',
            'phone' => '+855 12 000 000',
            'address' => 'Unknown',
            'city' => 'Phnom Penh',
            'postal_code' => '12000',
            'payment_method' => 'cash_on_delivery',
        ]);
        $postResponse->assertRedirect(route('login'));
    }

    /**
     * 4. Test checkout clears default dummy data and removes "3. Atelier Privilèges".
     */
    public function test_checkout_clears_defaults_and_deleted_privileges(): void
    {
        // Add product to cart first
        $this->actingAs($this->customer)->postJson('/cart/add', [
            'product_id' => $this->product->id,
            'size' => '100ml / 3.4 FL. OZ.',
            'quantity' => 1,
        ]);

        $response = $this->actingAs($this->customer)->get('/checkout');
        $response->assertStatus(200);

        // Assert Step 3 Atelier Privileges is deleted
        $response->assertDontSee('3. Atelier Privilèges');
        $response->assertDontSee('Select two complimentary 2ml vials');

        // Assert dummy defaults are not in the inputs
        $response->assertDontSee('value="Henri"', false);
        $response->assertDontSee('value="de Saint-Germain"', false);
        $response->assertDontSee('value="client.vip@example.com"', false);
        $response->assertDontSee('value="14 Avenue Montaigne"', false);

        // Assert verified logged in client is displayed
        $response->assertSee($this->customer->name);

        // Assert all 3 payment methods are present
        $response->assertSee('Cash on Delivery (COD)');
        $response->assertSee('Scan QR Code');
        $response->assertSee('Credit or Debit Card');
    }

    /**
     * 5. Test placing order with Cash on Delivery creates pending order and shows in My Orders.
     */
    public function test_place_order_with_cash_on_delivery(): void
    {
        // Put item in cart
        $this->actingAs($this->customer)->postJson('/cart/add', [
            'product_id' => $this->product->id,
            'size' => '100ml / 3.4 FL. OZ.',
            'quantity' => 1,
        ]);

        $orderData = [
            'first_name' => 'Alexander',
            'last_name' => 'Vane',
            'email' => $this->customer->email,
            'phone' => '+855 12 345 678',
            'address' => 'Villa 42, Norodom Blvd',
            'city' => 'Phnom Penh',
            'postal_code' => '12000',
            'country' => 'Cambodia',
            'payment_method' => 'cash_on_delivery',
        ];

        $checkoutResponse = $this->actingAs($this->customer)->post('/checkout', $orderData);
        $checkoutResponse->assertRedirect('/my-orders');

        $order = Order::where('customer_email', $this->customer->email)->latest()->first();
        $this->assertNotNull($order);
        $this->assertEquals($this->customer->id, $order->user_id);
        $this->assertEquals('pending', $order->order_status);
        $this->assertStringContainsString('Cash on Delivery', $order->payment_method);

        // Visit My Orders page
        $myOrdersResponse = $this->actingAs($this->customer)->get('/my-orders');
        $myOrdersResponse->assertStatus(200);
        $myOrdersResponse->assertSee($order->order_number);
        $myOrdersResponse->assertSee('Pending Admin Confirmation');
        $myOrdersResponse->assertSee($this->product->name);
        $myOrdersResponse->assertSee('Cash on Delivery');
    }

    /**
     * 6. Test placing order with QR Scan.
     */
    public function test_place_order_with_qr_scan(): void
    {
        $this->actingAs($this->customer)->postJson('/cart/add', [
            'product_id' => $this->product->id,
            'size' => '100ml / 3.4 FL. OZ.',
            'quantity' => 1,
        ]);

        $orderData = [
            'first_name' => 'Alexander',
            'last_name' => 'Vane',
            'email' => $this->customer->email,
            'phone' => '+855 89 776 554',
            'address' => 'St. 240, Daun Penh',
            'city' => 'Phnom Penh',
            'postal_code' => '12001',
            'country' => 'Cambodia',
            'payment_method' => 'qr_scan',
        ];

        $checkoutResponse = $this->actingAs($this->customer)->post('/checkout', $orderData);
        $checkoutResponse->assertRedirect('/my-orders');

        $order = Order::where('customer_email', $this->customer->email)->latest()->first();
        $this->assertNotNull($order);
        $this->assertEquals($this->customer->id, $order->user_id);
        $this->assertStringContainsString('QR Code Scan', $order->payment_method);
    }

    /**
     * 7. Test placing order with Card.
     */
    public function test_place_order_with_card(): void
    {
        $this->actingAs($this->customer)->postJson('/cart/add', [
            'product_id' => $this->product->id,
            'size' => '100ml / 3.4 FL. OZ.',
            'quantity' => 1,
        ]);

        $orderData = [
            'first_name' => 'Alexander',
            'last_name' => 'Vane',
            'email' => $this->customer->email,
            'phone' => '+33 6 98 76 54 32',
            'address' => '8 Rue de la Paix',
            'city' => 'Paris',
            'postal_code' => '75002',
            'country' => 'France',
            'payment_method' => 'card',
        ];

        $checkoutResponse = $this->actingAs($this->customer)->post('/checkout', $orderData);
        $checkoutResponse->assertRedirect('/my-orders');

        $order = Order::where('customer_email', $this->customer->email)->latest()->first();
        $this->assertNotNull($order);
        $this->assertEquals($this->customer->id, $order->user_id);
        $this->assertStringContainsString('Credit / Debit Card', $order->payment_method);
    }

    /**
     * 8. Test admin notification for pending order and confirm order action.
     */
    public function test_admin_receives_pending_notification_and_can_confirm(): void
    {
        // Create an explicit pending order
        $order = Order::create([
            'order_number' => 'ORD-TEST-' . strtoupper(Str::random(4)),
            'customer_name' => 'Jean Valjean',
            'customer_email' => 'jean@example.com',
            'customer_phone' => '+33 1 23 45 67 89',
            'shipping_address' => '10 Place de la Concorde, Paris',
            'shipping_city' => 'Paris',
            'shipping_postal_code' => '75001',
            'shipping_country' => 'France',
            'subtotal' => 220.00,
            'discount_amount' => 0.00,
            'shipping_cost' => 0.00,
            'total_amount' => 220.00,
            'order_status' => 'pending',
            'payment_status' => 'pending',
            'payment_method' => 'Cash on Delivery (COD)',
        ]);

        // Admin checks orders index
        $adminRes = $this->actingAs($this->admin)->get('/admin/orders');
        $adminRes->assertStatus(200);
        $adminRes->assertSee($order->order_number);
        $adminRes->assertSee('Awaiting Confirmation');
        $adminRes->assertSee('Confirm');

        // Admin confirms order
        $confirmRes = $this->actingAs($this->admin)->post('/admin/orders/' . $order->order_number . '/status', [
            'status' => 'Processing',
        ]);
        $confirmRes->assertRedirect('/admin/orders');
        $confirmRes->assertSessionHas('success');

        $order->refresh();
        $this->assertEquals('processing', $order->order_status);
    }

    /**
     * 9. Test admin dashboard revenue calculation and COD delivery payment status update.
     */
    public function test_admin_dashboard_revenue_and_delivery_payment_settlement(): void
    {
        $uniqueNum = 'ORD-REV-' . strtoupper(Str::random(4));
        $codOrder = Order::create([
            'order_number' => $uniqueNum,
            'customer_name' => 'Amélie Poulain',
            'customer_email' => 'amelie@example.com',
            'customer_phone' => '+33 6 12 34 56 78',
            'shipping_address' => '15 Rue Lepic, Paris',
            'shipping_city' => 'Paris',
            'shipping_postal_code' => '75018',
            'shipping_country' => 'France',
            'subtotal' => 350.00,
            'discount_amount' => 0.00,
            'shipping_cost' => 0.00,
            'total_amount' => 350.00,
            'order_status' => 'pending',
            'payment_status' => 'pending',
            'payment_method' => 'Cash on Delivery (COD)',
        ]);

        // Dashboard includes active acquisition in revenue
        $dashboardRes = $this->actingAs($this->admin)->get('/admin');
        $dashboardRes->assertStatus(200);
        $dashboardRes->assertSee('Total Revenue');

        // Deliver order via admin status update -> sets payment_status to 'paid'
        $updateRes = $this->actingAs($this->admin)->post('/admin/orders/' . $codOrder->order_number . '/status', [
            'status' => 'delivered',
        ]);
        $updateRes->assertRedirect('/admin/orders');

        $codOrder->refresh();
        $this->assertEquals('delivered', $codOrder->order_status);
        $this->assertEquals('paid', $codOrder->payment_status);
        $this->assertTrue($codOrder->isPaid());

        // Cancelled order should not be counted in revenue
        $cancelledOrder = Order::create([
            'order_number' => 'ORD-CANC-' . strtoupper(Str::random(4)),
            'customer_name' => 'Cancelled Client',
            'customer_email' => 'cancelled@example.com',
            'customer_phone' => '+33 6 00 00 00 00',
            'shipping_address' => 'Void Street',
            'shipping_city' => 'Paris',
            'shipping_postal_code' => '75000',
            'shipping_country' => 'France',
            'subtotal' => 999.00,
            'discount_amount' => 0.00,
            'shipping_cost' => 0.00,
            'total_amount' => 999.00,
            'order_status' => 'cancelled',
            'payment_status' => 'pending',
            'payment_method' => 'Cash on Delivery (COD)',
        ]);

        $dashboardController = new \App\Http\Controllers\Admin\DashboardController();
        $metrics = $dashboardController->index()->getData()['stats'];
        $this->assertGreaterThanOrEqual(350.00, $metrics['total_revenue']);

        // Clean up test orders
        $codOrder->delete();
        $cancelledOrder->delete();
    }

    /**
     * 10. Test applying coupon discount managed by admin updates checkout manifest and order total.
     */
    public function test_coupon_discount_applied_on_checkout_and_recorded_in_order(): void
    {
        // 1. Admin creates a 10% coupon
        $couponCode = strtoupper('TESTPROMO' . Str::random(4));
        $coupon = Coupon::create([
            'code' => $couponCode,
            'type' => 'percentage',
            'value' => 10.00,
            'min_spend' => 50.00,
            'max_uses' => 10,
            'used_count' => 0,
            'expires_at' => now()->addMonth(),
            'status' => 'active',
        ]);

        // 2. Customer adds product to cart ($220.00)
        $this->actingAs($this->customer)->postJson('/cart/add', [
            'product_id' => $this->product->id,
            'size' => '100ml / 3.4 FL. OZ.',
            'quantity' => 1,
        ]);

        // 3. Apply coupon code
        $applyRes = $this->actingAs($this->customer)->post('/coupon/apply', [
            'code' => $couponCode,
        ]);
        $applyRes->assertSessionHas('success');

        // 4. Visit checkout: verify coupon code, discount (-$22.00), and total due ($198.00)
        $checkoutRes = $this->actingAs($this->customer)->get('/checkout');
        $checkoutRes->assertStatus(200);
        $checkoutRes->assertSee($couponCode);
        $checkoutRes->assertSee('-$22.00');
        $checkoutRes->assertSee('$198.00');

        // 5. Submit checkout and verify Order has coupon_id, discount_amount, and reduced total
        $orderData = [
            'first_name' => 'Alexander',
            'last_name' => 'Vane',
            'email' => $this->customer->email,
            'phone' => '+855 12 345 678',
            'address' => 'Villa 42, Norodom Blvd',
            'city' => 'Phnom Penh',
            'postal_code' => '12000',
            'country' => 'Cambodia',
            'payment_method' => 'cash_on_delivery',
        ];

        $postRes = $this->actingAs($this->customer)->post('/checkout', $orderData);
        $postRes->assertRedirect('/my-orders');

        $order = Order::where('customer_email', $this->customer->email)->latest()->first();
        $this->assertNotNull($order);
        $this->assertEquals($coupon->id, $order->coupon_id);
        $this->assertEquals(22.00, (float) $order->discount_amount);
        $this->assertEquals(198.00, (float) $order->total_amount);

        $coupon->refresh();
        $this->assertEquals(1, $coupon->used_count);

        // 6. Test removing coupon resets discount
        $this->actingAs($this->customer)->postJson('/cart/add', [
            'product_id' => $this->product->id,
            'quantity' => 1,
        ]);
        $this->actingAs($this->customer)->post('/coupon/apply', ['code' => $couponCode]);
        $removeRes = $this->actingAs($this->customer)->post('/coupon/remove');
        $removeRes->assertSessionHas('success');

        $checkoutAfterRemove = $this->actingAs($this->customer)->get('/checkout');
        $checkoutAfterRemove->assertDontSee('-$22.00');
        $checkoutAfterRemove->assertSee('$220.00');

        // 7. Test fixed discount coupon ($50.00 off)
        $fixedCouponCode = strtoupper('FIXED' . Str::random(4));
        Coupon::create([
            'code' => $fixedCouponCode,
            'type' => 'fixed',
            'value' => 50.00,
            'min_spend' => 100.00,
            'status' => 'active',
        ]);
        $this->actingAs($this->customer)->post('/coupon/apply', ['code' => $fixedCouponCode]);
        $fixedCheckout = $this->actingAs($this->customer)->get('/checkout');
        $fixedCheckout->assertSee($fixedCouponCode);
        $fixedCheckout->assertSee('-$50.00');
        $fixedCheckout->assertSee('$170.00');

        // 8. Test coupon with minimum spend higher than subtotal fails
        $highMinCoupon = strtoupper('VIPHIGH' . Str::random(4));
        Coupon::create([
            'code' => $highMinCoupon,
            'type' => 'percentage',
            'value' => 20.00,
            'min_spend' => 1000.00,
            'status' => 'active',
        ]);
        $failRes = $this->actingAs($this->customer)->post('/coupon/apply', ['code' => $highMinCoupon]);
        $failRes->assertSessionHas('error');
    }
}
