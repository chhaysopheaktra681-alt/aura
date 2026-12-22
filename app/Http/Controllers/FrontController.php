<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Collection as CollectionModel;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Review;
use App\Models\Setting;
use App\Models\User;
use App\Services\LoginRateLimiter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class FrontController extends Controller
{
    /**
     * Home page with featured perfumes and collections from database.
     */
    public function index(): View
    {
        $perfumes = Product::with(['brand', 'category'])->active()->latest()->get()
            ->map(fn(Product $p): array => $this->formatProductForView($p));

        $featured = Product::with(['brand', 'category'])->active()->featured()->latest()->get()
            ->map(fn(Product $p): array => $this->formatProductForView($p));

        $newArrivals = Product::with(['brand', 'category'])->active()->newArrivals()->latest()->get()
            ->map(fn(Product $p): array => $this->formatProductForView($p));

        $collections = CollectionModel::withCount('products')->published()->latest()->get()
            ->map(function (CollectionModel $col): array {
                return [
                    'id' => $col->id,
                    'name' => $col->name,
                    'slug' => $col->slug,
                    'filter' => $col->slug,
                    'image' => $col->image_url,
                    'count' => "{$col->products_count} Formulations",
                    'desc' => $col->description,
                ];
            });

        return view('front.index', [
            'perfumes' => $perfumes,
            'featured' => $featured,
            'newArrivals' => $newArrivals,
            'collections' => $collections,
        ]);
    }

    /**
     * Product catalogue shop page: strictly loaded from MySQL database with filters.
     */
    public function products(Request $request): View
    {
        $category = $request->query('category');
        $collection = $request->query('collection');
        $gender = $request->query('gender');
        $family = $request->query('family');
        $search = $request->query('q');
        $sort = $request->query('sort', 'featured');

        $query = Product::with(['brand', 'category', 'collection'])->active();

        // Filter by collection
        if ($collection) {
            $query->whereHas('collection', function (Builder $q) use ($collection): void {
                $q->where('slug', $collection)
                    ->orWhere('name', 'LIKE', "%{$collection}%");
            });
        }

        // Filter by category
        if ($category) {
            $query->where(function (Builder $q) use ($category): void {
                $q->whereHas('category', fn($c) => $c->where('slug', $category)->orWhere('name', 'LIKE', "%{$category}%")->orWhere('id', $category))
                    ->orWhere('category_id', $category);
            });
        }

        // Filter by gender
        if ($gender) {
            $query->byGender($gender);
        }

        // Filter by olfactory family
        if ($family) {
            $query->byFamily($family);
        }

        // Search keyword
        if ($search) {
            $query->where(function (Builder $q) use ($search): void {
                $q->where('name', 'LIKE', "%{$search}%")
                    ->orWhere('subtitle', 'LIKE', "%{$search}%")
                    ->orWhere('family', 'LIKE', "%{$search}%")
                    ->orWhere('top_notes', 'LIKE', "%{$search}%")
                    ->orWhere('heart_notes', 'LIKE', "%{$search}%")
                    ->orWhere('base_notes', 'LIKE', "%{$search}%")
                    ->orWhereHas('brand', fn($b) => $b->where('name', 'LIKE', "%{$search}%"));
            });
        }

        // Sorting
        match ($sort) {
            'price_asc' => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            'rating' => $query->orderByDesc('rating')->orderByDesc('reviews_count'),
            'newest' => $query->latest(),
            default => $query->orderByDesc('is_featured')->latest(),
        };

        $dbProducts = $query->get();
        $perfumes = $dbProducts->map(fn(Product $p): array => $this->formatProductForView($p));

        return view('front.product', [
            'perfumes' => $perfumes,
            'totalCount' => $perfumes->count(),
            'categories' => Category::active()->withCount(['products' => fn($q) => $q->active()])->orderBy('name')->get(),
            'currentCategory' => $category,
            'currentCollection' => $collection,
            'currentGender' => $gender,
            'currentFamily' => $family,
            'currentSort' => $sort,
            'searchQuery' => $search,
        ]);
    }

    /**
     * Single product detail page strictly queried from database.
     */
    public function productDetail(int|string|null $id = null): View
    {
        $productModel = null;

        if ($id !== null) {
            if (is_numeric($id)) {
                $productModel = Product::with([
                    'brand',
                    'category',
                    'collection',
                    'variants' => fn($q) => $q->where('status', 'active'),
                    'reviews' => fn($q) => $q->approved()->latest(),
                ])->active()->find($id);
            } else {
                $productModel = Product::with([
                    'brand',
                    'category',
                    'collection',
                    'variants' => fn($q) => $q->where('status', 'active'),
                    'reviews' => fn($q) => $q->approved()->latest(),
                ])->active()->where('slug', (string) $id)->first();
            }
        }

        // If no ID provided or not found, fall back to first active product in database
        if (!$productModel) {
            $productModel = Product::with([
                'brand',
                'category',
                'collection',
                'variants' => fn($q) => $q->where('status', 'active'),
                'reviews' => fn($q) => $q->approved()->latest(),
            ])->active()->first();
        }

        $product = $productModel ? $this->formatProductForView($productModel) : null;

        $related = $productModel
            ? Product::with(['brand', 'category'])->active()->where('id', '!=', $productModel->id)->take(4)->get()
                ->map(fn(Product $p): array => $this->formatProductForView($p))
            : collect([]);

        return view('front.product-detail', [
            'product' => $product,
            'related' => $related,
        ]);
    }

    /**
     * Shopping cart view.
     */
    /**
     * Shopping cart view with real session items.
     */
    public function cart(): View
    {
        $sessionCart = session()->get('cart', []);
        $cartItems = [];
        $subtotal = 0.0;

        foreach ($sessionCart as $key => $item) {
            $product = Product::find($item['product_id']);
            if ($product) {
                $qty = (int) ($item['quantity'] ?? 1);
                $unitPrice = (float) ($item['price'] ?? $product->price);
                $lineTotal = $unitPrice * $qty;
                $subtotal += $lineTotal;

                $cartItems[$key] = [
                    'key' => $key,
                    'product_id' => $product->id,
                    'product' => $this->formatProductForView($product),
                    'size' => $item['size'] ?? ($product->default_size ?? '100ml / 3.4 FL. OZ.'),
                    'quantity' => $qty,
                    'price' => $unitPrice,
                    'total' => $lineTotal,
                ];
            }
        }

        $appliedCoupon = null;
        $discount = 0.0;
        $couponSession = session()->get('coupon');
        if ($couponSession) {
            $couponModel = Coupon::find($couponSession['id'] ?? null);
            if ($couponModel && $couponModel->isValid($subtotal)) {
                $appliedCoupon = $couponModel;
                $discount = $couponModel->calculateDiscount($subtotal);
            } else {
                session()->forget('coupon');
            }
        }

        $freeThreshold = (float) Setting::get('free_shipping_threshold', 150.00);
        $shipping = ($subtotal >= $freeThreshold || $subtotal == 0) ? 0.00 : 25.00;
        $total = max(0.00, $subtotal - $discount + $shipping);

        return view('front.cart', [
            'cartItems' => $cartItems,
            'subtotal' => $subtotal,
            'discount' => $discount,
            'appliedCoupon' => $appliedCoupon,
            'shipping' => $shipping,
            'total' => $total,
            'freeThreshold' => $freeThreshold,
        ]);
    }

    /**
     * Return JSON data of current cart for drawer & badge syncing.
     */
    public function cartData(): JsonResponse
    {
        $sessionCart = session()->get('cart', []);
        $items = [];
        $subtotal = 0.0;
        $totalCount = 0;

        foreach ($sessionCart as $key => $item) {
            $qty = (int) ($item['quantity'] ?? 1);
            $unitPrice = (float) ($item['price'] ?? 0);
            $lineTotal = $unitPrice * $qty;
            $subtotal += $lineTotal;
            $totalCount += $qty;

            $items[] = [
                'key' => $key,
                'id' => $item['product_id'],
                'name' => $item['name'] ?? 'Haute Fragrance',
                'size' => $item['size'] ?? '100ml',
                'price' => $unitPrice,
                'image' => $item['image'] ?? '',
                'quantity' => $qty,
                'line_total' => $lineTotal,
            ];
        }

        $appliedCoupon = null;
        $discount = 0.0;
        $couponSession = session()->get('coupon');
        if ($couponSession) {
            $couponModel = Coupon::find($couponSession['id'] ?? null);
            if ($couponModel && $couponModel->isValid($subtotal)) {
                $appliedCoupon = $couponModel;
                $discount = $couponModel->calculateDiscount($subtotal);
            }
        }

        return response()->json([
            'success' => true,
            'cart_count' => $totalCount,
            'subtotal' => $subtotal,
            'subtotal_formatted' => '$' . number_format($subtotal, 2),
            'discount' => $discount,
            'discount_formatted' => '$' . number_format($discount, 2),
            'items' => $items,
        ]);
    }

    /**
     * Add product to shopping cart with real-time feedback process.
     */
    public function addToCart(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'size' => ['nullable', 'string'],
            'quantity' => ['nullable', 'integer', 'min:1'],
        ]);

        $product = Product::findOrFail($validated['product_id']);
        $quantity = (int) ($validated['quantity'] ?? 1);
        $size = $validated['size'] ?? ($product->default_size ?? '100ml / 3.4 FL. OZ.');
        $cart = session()->get('cart', []);
        $cartKey = $product->id . '_' . Str::slug($size);

        if (isset($cart[$cartKey])) {
            $cart[$cartKey]['quantity'] += $quantity;
        } else {
            $cart[$cartKey] = [
                'product_id' => $product->id,
                'name' => $product->name,
                'price' => (float) $product->price,
                'size' => $size,
                'image' => $product->image_url,
                'quantity' => $quantity,
            ];
        }

        session()->put('cart', $cart);

        $totalCount = array_sum(array_column($cart, 'quantity'));
        $subtotal = 0.0;
        foreach ($cart as $item) {
            $subtotal += ((float) $item['price']) * ((int) $item['quantity']);
        }

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => "{$product->name} added to your fragrance bag.",
                'cart_count' => $totalCount,
                'subtotal' => $subtotal,
                'subtotal_formatted' => '$' . number_format($subtotal, 2),
                'cart' => array_values($cart),
            ]);
        }

        return redirect()->back()->with('success', "{$product->name} added to your fragrance bag.");
    }

    /**
     * Update quantity of an item in shopping cart.
     */
    public function updateCart(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'cart_key' => ['required', 'string'],
            'quantity' => ['required', 'integer'],
        ]);

        $cart = session()->get('cart', []);
        $key = $validated['cart_key'];
        $qty = (int) $validated['quantity'];

        if (isset($cart[$key])) {
            if ($qty <= 0) {
                unset($cart[$key]);
            } else {
                $cart[$key]['quantity'] = $qty;
            }
            session()->put('cart', $cart);
        }

        $totalCount = array_sum(array_column($cart, 'quantity'));
        $subtotal = 0.0;
        foreach ($cart as $item) {
            $subtotal += ((float) $item['price']) * ((int) $item['quantity']);
        }

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Cart updated.',
                'cart_count' => $totalCount,
                'subtotal' => $subtotal,
                'subtotal_formatted' => '$' . number_format($subtotal, 2),
                'cart' => array_values($cart),
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Fragrance bag updated.');
    }

    /**
     * Remove item from cart.
     */
    public function removeFromCart(Request $request, int|string $cartKey): JsonResponse|RedirectResponse
    {
        $cart = session()->get('cart', []);
        unset($cart[$cartKey]);
        session()->put('cart', $cart);

        $totalCount = array_sum(array_column($cart, 'quantity'));
        $subtotal = 0.0;
        foreach ($cart as $item) {
            $subtotal += ((float) $item['price']) * ((int) $item['quantity']);
        }

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Item removed from your bag.',
                'cart_count' => $totalCount,
                'subtotal' => $subtotal,
                'subtotal_formatted' => '$' . number_format($subtotal, 2),
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Item removed from your bag.');
    }

    /**
     * Checkout page (Requires authenticated customer account).
     */
    public function checkout(): View|RedirectResponse
    {
        if (!Auth::check()) {
            session()->put('url.intended', route('checkout.index'));
            return redirect()->route('login')->with('info', 'An account is required to purchase our fragrances. Please sign in or create an account to proceed with checkout.');
        }

        $sessionCart = session()->get('cart', []);
        $cartItems = [];
        $calculatedSubtotal = 0.0;

        foreach ($sessionCart as $key => $item) {
            $product = Product::find($item['product_id']);
            if ($product) {
                $qty = (int) ($item['quantity'] ?? 1);
                $unitPrice = (float) ($item['price'] ?? $product->price);
                $lineTotal = $unitPrice * $qty;
                $calculatedSubtotal += $lineTotal;

                $cartItems[$key] = [
                    'key' => $key,
                    'product' => $this->formatProductForView($product),
                    'size' => $item['size'] ?? ($product->default_size ?? '100ml / 3.4 FL. OZ.'),
                    'quantity' => $qty,
                    'price' => $unitPrice,
                    'total' => $lineTotal,
                ];
            }
        }

        $appliedCoupon = null;
        $discount = 0.0;
        $couponSession = session()->get('coupon');
        if ($couponSession) {
            $couponModel = Coupon::find($couponSession['id'] ?? null);
            if ($couponModel && $couponModel->isValid($calculatedSubtotal)) {
                $appliedCoupon = $couponModel;
                $discount = $couponModel->calculateDiscount($calculatedSubtotal);
            } else {
                session()->forget('coupon');
            }
        }

        $freeThreshold = (float) Setting::get('free_shipping_threshold', 150.00);
        $shipping = ($calculatedSubtotal >= $freeThreshold || $calculatedSubtotal == 0) ? 0.00 : 25.00;
        $total = max(0.00, $calculatedSubtotal - $discount + $shipping);

        return view('front.checkout', [
            'cartItems' => $cartItems,
            'subtotal' => $calculatedSubtotal,
            'discount' => $discount,
            'appliedCoupon' => $appliedCoupon,
            'shipping' => $shipping,
            'total' => $total,
        ]);
    }

    /**
     * Process checkout and store Order & Payment in database (Requires authenticated customer account).
     */
    public function postCheckout(Request $request): RedirectResponse
    {
        if (!Auth::check()) {
            session()->put('url.intended', route('checkout.index'));
            return redirect()->route('login')->with('error', 'You must have an account to place an order. Please sign in or register to complete your purchase.');
        }

        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email'],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'postal_code' => ['required', 'string', 'max:20'],
            'country' => ['nullable', 'string', 'max:100'],
            'payment_method' => ['required', 'string'],
            'gift_note' => ['nullable', 'string', 'max:500'],
        ]);

        $sessionCart = session()->get('cart', []);

        if (empty($sessionCart)) {
            return redirect()->route('products.index')->with('error', 'Your shopping bag is empty.');
        }

        $order = DB::transaction(function () use ($validated, $sessionCart): Order {
            $user = Auth::user();
            $fullName = trim("{$validated['first_name']} {$validated['last_name']}");

            // Update user profile info if missing
            if (empty($user->phone) && !empty($validated['phone'])) {
                $user->update(['phone' => $validated['phone']]);
            }

            $subtotal = 0.0;
            $itemsToCreate = [];

            foreach ($sessionCart as $item) {
                $product = Product::find($item['product_id']);
                if (!$product) {
                    continue;
                }

                $quantity = (int) ($item['quantity'] ?? 1);
                $unitPrice = (float) ($item['price'] ?? $product->price);
                $lineTotal = $unitPrice * $quantity;
                $subtotal += $lineTotal;

                $itemsToCreate[] = [
                    'product' => $product,
                    'size' => $item['size'] ?? ($product->default_size ?? '100ml'),
                    'quantity' => $quantity,
                    'price' => $unitPrice,
                    'total' => $lineTotal,
                ];
            }

            if (empty($itemsToCreate)) {
                throw new \InvalidArgumentException('No valid products found in bag.');
            }

            $couponId = null;
            $discountAmount = 0.00;
            $couponSession = session()->get('coupon');
            if ($couponSession) {
                $couponModel = Coupon::find($couponSession['id'] ?? null);
                if ($couponModel && $couponModel->isValid($subtotal)) {
                    $couponId = $couponModel->id;
                    $discountAmount = $couponModel->calculateDiscount($subtotal);
                    $couponModel->increment('used_count');
                }
            }

            $freeThreshold = (float) Setting::get('free_shipping_threshold', 150.00);
            $shippingCost = ($subtotal >= $freeThreshold) ? 0.00 : 25.00;
            $totalAmount = max(0.00, $subtotal - $discountAmount + $shippingCost);

            $fullAddress = implode(', ', array_filter([
                $validated['address'],
                $validated['city'],
                $validated['postal_code'],
                $validated['country'] ?? 'France',
            ]));

            // Determine formatted payment method and initial status
            $rawMethod = strtolower($validated['payment_method']);
            $paymentMethodLabel = match ($rawMethod) {
                'cash_on_delivery', 'cod' => 'Cash on Delivery (COD)',
                'qr_scan', 'qr', 'khqr' => 'QR Code Scan (KHQR / Bank Pay)',
                'card', 'credit_card' => 'Credit / Debit Card',
                default => ucwords(str_replace('_', ' ', $validated['payment_method'])),
            };

            $paymentStatus = match ($rawMethod) {
                'cash_on_delivery', 'cod' => 'pending',
                'qr_scan', 'qr', 'khqr' => 'settled',
                'card', 'credit_card' => 'settled',
                default => 'pending',
            };

            $gateway = match ($rawMethod) {
                'cash_on_delivery', 'cod' => 'cash_on_delivery',
                'qr_scan', 'qr', 'khqr' => 'qr_scan',
                'card', 'credit_card' => 'card',
                default => 'custom',
            };

            $order = Order::create([
                'order_number' => 'AUR-' . strtoupper(Str::random(8)),
                'user_id' => $user->id,
                'coupon_id' => $couponId,
                'customer_name' => $fullName,
                'customer_email' => $validated['email'],
                'customer_phone' => $validated['phone'],
                'shipping_address' => $fullAddress,
                'shipping_city' => $validated['city'],
                'shipping_postal_code' => $validated['postal_code'],
                'shipping_country' => $validated['country'] ?? 'France',
                'subtotal' => $subtotal,
                'discount_amount' => $discountAmount,
                'shipping_cost' => $shippingCost,
                'total_amount' => $totalAmount,
                'order_status' => 'pending',
                'payment_status' => $paymentStatus,
                'payment_method' => $paymentMethodLabel,
                'gift_note' => $validated['gift_note'] ?? null,
            ]);

            foreach ($itemsToCreate as $line) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $line['product']->id,
                    'product_name' => $line['product']->name,
                    'product_sku' => $line['product']->sku,
                    'size' => $line['size'],
                    'price' => $line['price'],
                    'quantity' => $line['quantity'],
                    'total' => $line['total'],
                ]);

                if ($line['product']->stock > 0) {
                    $line['product']->decrement('stock', $line['quantity']);
                }
            }

            Payment::create([
                'order_id' => $order->id,
                'transaction_id' => 'TXN-' . strtoupper(Str::random(8)),
                'gateway' => $gateway,
                'amount' => $totalAmount,
                'currency' => 'USD',
                'status' => $paymentStatus,
                'payment_method_details' => $paymentMethodLabel,
            ]);

            $user->increment('total_spent', $totalAmount);

            return $order;
        });

        // Store placed order in session
        session()->put('last_order_id', $order->id);
        $placedIds = session()->get('placed_order_ids', []);
        if (!in_array($order->id, $placedIds, true)) {
            $placedIds[] = $order->id;
            session()->put('placed_order_ids', $placedIds);
        }

        // Clear bag & coupon
        session()->forget('cart');
        session()->forget('coupon');

        return redirect()->route('orders.my')->with('success', "Order placed successfully! Your tracking reference is #{$order->order_number}. The atelier has received your order for confirmation.");
    }

    /**
     * Client My Orders sanctuary and receipt history.
     */
    public function myOrders(Request $request): View
    {
        $placedIds = session()->get('placed_order_ids', []);
        $lastOrderId = session()->get('last_order_id');

        $query = Order::with(['items', 'payment'])->latest();

        if (Auth::check()) {
            $query->where(function (Builder $q) use ($placedIds): void {
                $q->where('user_id', Auth::id())
                  ->orWhere('customer_email', Auth::user()->email);
                if (!empty($placedIds)) {
                    $q->orWhereIn('id', $placedIds);
                }
            });
        } else {
            if (!empty($placedIds)) {
                $query->whereIn('id', $placedIds);
            } else {
                $query->whereRaw('1 = 0');
            }
        }

        $orders = $query->get();
        $latestOrder = $lastOrderId ? $orders->firstWhere('id', $lastOrderId) : $orders->first();

        return view('front.my_orders', compact('orders', 'latestOrder'));
    }

    /**
     * Dedicated Order Receipt view.
     */
    public function orderReceipt(string $orderNumber): View
    {
        $order = Order::with(['items', 'payment', 'user'])
            ->where('order_number', $orderNumber)
            ->firstOrFail();

        return view('front.order_receipt', compact('order'));
    }

    /**
     * Submit customer fragrance review and store in database.
     */
    public function storeReview(Request $request, int|string $id): RedirectResponse
    {
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'customer_name' => ['required', 'string', 'max:255'],
            'headline' => ['nullable', 'string', 'max:255'],
            'comment' => ['required', 'string', 'min:5', 'max:2000'],
        ]);

        Review::create([
            'product_id' => $product->id,
            'user_id' => Auth::id(),
            'customer_name' => $validated['customer_name'],
            'rating' => $validated['rating'],
            'headline' => $validated['headline'] ?? null,
            'comment' => $validated['comment'],
            'is_verified_purchase' => true,
            'status' => 'approved',
        ]);

        $avg = $product->reviews()->approved()->avg('rating') ?: 5.0;
        $count = $product->reviews()->approved()->count();
        $product->update([
            'rating' => round($avg, 2),
            'reviews_count' => $count,
        ]);

        return redirect()->back()->with('success', 'Thank you for your fragrance impression.');
    }

    /**
     * Client login view.
     */
    public function login(): View
    {
        return view('front.login');
    }

    /**
     * Handle client login with progressive rate limiting and lockout.
     */
    public function postLogin(Request $request, LoginRateLimiter $rateLimiter): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $identifier = $validated['email'];

        // 1. Check if user or IP is currently locked out
        $lockout = $rateLimiter->checkLockout($request, $identifier);
        if ($lockout) {
            return back()->withErrors(['email' => $lockout['message']])->onlyInput('email');
        }

        // 2. Allow login via either email or username/name
        $loginField = filter_var($identifier, FILTER_VALIDATE_EMAIL) ? 'email' : 'name';
        $credentials = [
            $loginField => $identifier,
            'password' => $validated['password'],
        ];

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $rateLimiter->clear($request, $identifier);
            $request->session()->regenerate();

            if (Auth::user()->isAdmin()) {
                return redirect()->route('admin.dashboard')->with('success', 'Welcome to the Maison Administration Studio.');
            }

            return redirect()->intended(route('home'))->with('success', 'Welcome back to AURA Paris.');
        }

        // 3. Record failure and compute progressive lockout
        $errorMessage = $rateLimiter->recordFailure($request, $identifier);

        return back()->withErrors([
            'email' => $errorMessage,
        ])->onlyInput('email');
    }

    /**
     * Client register view.
     */
    public function register(): View
    {
        return view('front.register');
    }

    /**
     * Handle client registration and store in database.
     */
    public function postRegister(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'phone' => ['nullable', 'string', 'max:30'],
            'preferred_family' => ['nullable', 'string', 'max:100'],
        ]);

        $fullName = trim("{$validated['first_name']} {$validated['last_name']}");

        $user = User::create([
            'name' => $fullName,
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'phone' => $validated['phone'] ?? null,
            'preferred_family' => $validated['preferred_family'] ?? null,
            'role' => 'customer',
            'tier' => 'Privé Silver',
            'status' => 'active',
            'total_spent' => 0.00,
        ]);

        Auth::login($user);

        return redirect()->intended(route('home'))->with('success', 'Your client account has been created. Welcome to AURA Paris.');
    }

    /**
     * Handle logout.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('info', 'You have been signed out.');
    }

    /**
     * About page.
     */
    public function about(): View
    {
        return view('front.about');
    }

    /**
     * Contact page.
     */
    public function contact(): View
    {
        return view('front.contact');
    }

    /**
     * Collections page: queries collections and active products from database.
     */
    public function collections(): View
    {
        $collections = CollectionModel::withCount('products')->published()->latest()->get();

        return view('front.collections', compact('collections'));
    }

    /**
     * Dedicated collection page displaying only products under this collection.
     */
    public function collectionDetail(string $slug): View
    {
        $collection = CollectionModel::where('slug', $slug)
            ->orWhere('id', is_numeric($slug) ? (int) $slug : 0)
            ->firstOrFail();

        $dbProducts = Product::with(['brand', 'category', 'collection'])
            ->where('collection_id', $collection->id)
            ->active()
            ->latest()
            ->get();

        $perfumes = $dbProducts->map(fn(Product $p): array => $this->formatProductForView($p));

        return view('front.collection_detail', [
            'collection' => $collection,
            'perfumes' => $perfumes,
            'totalCount' => $perfumes->count(),
        ]);
    }

    /**
     * Apply a coupon promotional code to the session.
     */
    public function applyCoupon(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string'],
        ]);

        $code = strtoupper(trim($validated['code']));
        $coupon = Coupon::where('code', $code)->first();

        if (!$coupon) {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Privé promotional code not found.'], 404);
            }
            return redirect()->back()->with('error', "Promotional code '{$code}' not found.");
        }

        // Calculate current subtotal
        $sessionCart = session()->get('cart', []);
        $subtotal = 0.0;
        foreach ($sessionCart as $item) {
            $product = Product::find($item['product_id'] ?? null);
            $price = (float) ($item['price'] ?? ($product ? $product->price : 0));
            $qty = (int) ($item['quantity'] ?? 1);
            $subtotal += $price * $qty;
        }

        if ($subtotal <= 0) {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Please add fragrances to your bag first.'], 422);
            }
            return redirect()->back()->with('error', 'Please add fragrances to your bag before applying a code.');
        }

        if (!$coupon->isValid($subtotal)) {
            $msg = 'This promotional code is not valid.';
            if ($coupon->status !== 'active') {
                $msg = 'This promotional code is inactive.';
            } elseif ($coupon->expires_at && $coupon->expires_at->isPast()) {
                $msg = 'This promotional code has expired.';
            } elseif ($coupon->max_uses !== null && $coupon->used_count >= $coupon->max_uses) {
                $msg = 'This promotional code has reached its maximum usage limit.';
            } elseif ($subtotal < (float) $coupon->min_spend) {
                $msg = 'A minimum spend of $' . number_format((float) $coupon->min_spend, 2) . ' is required for this code.';
            }

            if ($request->wantsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => $msg], 422);
            }
            return redirect()->back()->with('error', $msg);
        }

        session()->put('coupon', [
            'id' => $coupon->id,
            'code' => $coupon->code,
            'type' => $coupon->type,
            'value' => (float) $coupon->value,
        ]);

        $discount = $coupon->calculateDiscount($subtotal);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => "Promotional code {$coupon->code} applied successfully!",
                'code' => $coupon->code,
                'discount' => $discount,
                'discount_formatted' => '$' . number_format($discount, 2),
            ]);
        }

        return redirect()->back()->with('success', "Privé promotional code {$coupon->code} applied successfully ({$coupon->formattedDiscount()} off).");
    }

    /**
     * Remove active coupon from the session.
     */
    public function removeCoupon(Request $request): JsonResponse|RedirectResponse
    {
        session()->forget('coupon');

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Promotional code removed.']);
        }

        return redirect()->back()->with('success', 'Promotional code removed.');
    }

    /**
     * Format Eloquent Product model into presentation shape matching Blade templates.
     */
    private function formatProductForView(Product $p): array
    {
        return [
            'id' => $p->id,
            'name' => $p->name,
            'slug' => $p->slug,
            'brand' => is_string($p->brand) ? $p->brand : ($p->brand?->name ?? 'AURA Paris'),
            'subtitle' => $p->subtitle ?? $p->family ?? 'Haute Parfumerie Paris',
            'category' => is_string($p->category) ? $p->category : ($p->category?->name ?? 'Les Extraits de Parfum'),
            'concentration' => $p->concentration ?? '32% Extrait',
            'family' => $p->family ?? 'Woody & Oud',
            'gender' => $p->gender ?? 'Unisex',
            'price' => (float) $p->price,
            'original_price' => $p->original_price ? (float) $p->original_price : null,
            'rating' => (float) ($p->rating ?? 5.0),
            'reviews_count' => (int) ($p->reviews_count ?? 0),
            'badge' => $p->badge ?? ($p->is_featured ? 'Maison Exclusive' : ($p->is_new ? 'New Arrival' : 'Best Seller')),
            'badge_class' => $p->badge_class ?? 'badge-gold',
            'size' => $p->default_size ?? '100ml / 3.4 FL. OZ.',
            'sizes' => $p->getAvailableSizes(),
            'image' => $p->image_url,
            'gallery' => $p->gallery_urls,
            'all_images' => $p->all_images,
            'description' => $p->description ?? 'Artisanal haute fragrance crafted with rare botanical extracts.',
            'top_notes' => $p->top_notes ?? 'Saffron, Calabrian Bergamot, Green Cardamom',
            'heart_notes' => $p->heart_notes ?? 'Grasse Damask Rose, Nocturnal Jasmine',
            'base_notes' => $p->base_notes ?? 'Smoked Cambodian Agarwood, Mysore Sandalwood',
            'is_featured' => (bool) $p->is_featured,
            'is_new_arrival' => (bool) $p->is_new,
            'stock' => (int) $p->stock,
            'reviews' => $p->relationLoaded('reviews') ? $p->reviews : [],
        ];
    }
}
