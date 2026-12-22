<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\LoginRateLimiter;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Tests\TestCase;

class SecurityRateLimitingAndAdminAuthTest extends TestCase
{
    use DatabaseTransactions;

    protected User $admin;
    protected User $customer;

    protected function setUp(): void
    {
        parent::setUp();

        Cache::flush();

        $this->admin = User::firstOrCreate(
            ['email' => 'admin@aura-parfume.com'],
            [
                'name' => 'Super Admin',
                'password' => bcrypt('@aura44'),
                'role' => 'super_admin',
            ]
        );

        $this->customer = User::create([
            'name' => 'Test Client ' . uniqid(),
            'email' => 'client_' . uniqid() . '@example.com',
            'password' => bcrypt('secret123'),
            'role' => 'customer',
        ]);
    }

    /**
     * 1. Test unauthenticated guests and non-admin customers are blocked from admin routes.
     */
    public function test_admin_routes_require_admin_login(): void
    {
        $protectedAdminUrls = [
            '/admin',
            '/admin/dashboard',
            '/admin/products',
            '/admin/categories',
            '/admin/brands',
            '/admin/collections',
            '/admin/orders',
            '/admin/users',
            '/admin/coupons',
            '/admin/settings',
        ];

        // A. Guest is redirected to admin.login
        foreach ($protectedAdminUrls as $url) {
            $guestRes = $this->get($url);
            $guestRes->assertRedirect(route('admin.login'));
            $guestRes->assertSessionHas('error', 'Administrator login required to access the control panel.');
        }

        // B. Non-admin customer is blocked and redirected to admin.login
        foreach ($protectedAdminUrls as $url) {
            $customerRes = $this->actingAs($this->customer)->get($url);
            $customerRes->assertRedirect(route('admin.login'));
            $customerRes->assertSessionHas('error', 'Access restricted to Maison Administrators only.');
        }

        // C. Admin is allowed
        $adminRes = $this->actingAs($this->admin)->get('/admin');
        $adminRes->assertStatus(200);
        $adminRes->assertSee('Total Revenue');

        // D. Admin login post request authenticates and redirects to dashboard
        $this->flushSession();
        $loginPostRes = $this->post('/admin/login', [
            'email' => 'admin@aura-parfume.com',
            'password' => '@aura44',
        ]);
        $loginPostRes->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($this->admin);
    }

    /**
     * 2. Test progressive login rate limiter (3 fails -> 1 min, 4 fails -> 2 min, 5 fails -> 1 day ban).
     */
    public function test_login_progressive_rate_limiting_and_ban(): void
    {
        $targetEmail = 'victim_' . uniqid() . '@example.com';
        $limiter = new LoginRateLimiter();

        // Attempt 1: Fails
        $res1 = $this->post('/login', [
            'email' => $targetEmail,
            'password' => 'wrong-pass-1',
        ]);
        $res1->assertSessionHasErrors('email');
        $this->assertStringContainsString('2 attempt(s) remaining', session('errors')->first('email'));

        // Attempt 2: Fails
        $res2 = $this->post('/login', [
            'email' => $targetEmail,
            'password' => 'wrong-pass-2',
        ]);
        $res2->assertSessionHasErrors('email');
        $this->assertStringContainsString('1 attempt(s) remaining', session('errors')->first('email'));

        // Attempt 3: Fails -> Locked for 1 minute
        $res3 = $this->post('/login', [
            'email' => $targetEmail,
            'password' => 'wrong-pass-3',
        ]);
        $res3->assertSessionHasErrors('email');
        $this->assertStringContainsString('Access is locked for 1 minute', session('errors')->first('email'));

        // Immediate subsequent attempt while locked out: Rejected by checkLockout
        $resLocked = $this->post('/login', [
            'email' => $targetEmail,
            'password' => 'any-pass',
        ]);
        $resLocked->assertSessionHasErrors('email');
        $this->assertStringContainsString('Account temporarily locked', session('errors')->first('email'));

        // Simulate 1 minute expiration (remove lockout key but preserve 3 failures)
        $clean = Str::lower(trim($targetEmail));
        $ip = '127.0.0.1';
        $lockoutKey = 'login_lockout:' . sha1("{$clean}|{$ip}");
        Cache::forget($lockoutKey);

        // Attempt 4: Fails -> Lockout grows by a minute (2 minutes)
        $res4 = $this->post('/login', [
            'email' => $targetEmail,
            'password' => 'wrong-pass-4',
        ]);
        $res4->assertSessionHasErrors('email');
        $this->assertStringContainsString('Access is locked for 2 minutes', session('errors')->first('email'));

        // Simulate 2 minutes expiration (remove lockout key, keep 4 failures)
        Cache::forget($lockoutKey);

        // Attempt 5: Fails -> Banned for 1 day (24 hours)
        $res5 = $this->post('/login', [
            'email' => $targetEmail,
            'password' => 'wrong-pass-5',
        ]);
        $res5->assertSessionHasErrors('email');
        $this->assertStringContainsString('restricted for 1 day (24 hours)', session('errors')->first('email'));

        // Subsequent attempt during 24h ban: Blocked
        $resBanned = $this->post('/login', [
            'email' => $targetEmail,
            'password' => 'any-pass',
        ]);
        $resBanned->assertSessionHasErrors('email');
        $this->assertStringContainsString('restricted for 1 day (24 hours)', session('errors')->first('email'));
    }

    /**
     * 3. Test successful login clears failed attempts.
     */
    public function test_successful_login_clears_failed_attempts(): void
    {
        $limiter = new LoginRateLimiter();

        // 1 failure
        $this->post('/login', [
            'email' => $this->customer->email,
            'password' => 'wrong-pass',
        ]);

        // Next attempt is correct
        $successRes = $this->post('/login', [
            'email' => $this->customer->email,
            'password' => 'secret123',
        ]);
        $successRes->assertRedirect(route('home'));

        // Failure count is cleared to 0
        $request = request();
        $this->assertEquals(0, $limiter->getFailures($request, $this->customer->email));
    }

    /**
     * 4. Test 10 rapid page refreshes trigger site-wide 400 ban (1 min 1st time, x2 2nd time, cannot visit other pages).
     */
    public function test_ten_rapid_refreshes_triggers_bad_request_page(): void
    {
        $testUrl = '/about';

        // Hits 1 to 9 pass with 200 OK
        for ($i = 1; $i <= 9; $i++) {
            $res = $this->get($testUrl);
            $res->assertStatus(200);
        }

        // 10th refresh triggers HTTP 400 Bad Request (1st offense = 1 minute lockout)
        $res10 = $this->get($testUrl);
        $res10->assertStatus(400);
        $res10->assertSee('HTTP 400');
        $res10->assertSee('Atelier Perimeter Notice');
        $res10->assertSee('Offense #1');
        $res10->assertSee('Site-Wide Access Restricted');
        $res10->assertViewIs('front.error.400');

        // While locked out, client CANNOT go to OTHER pages (e.g. /products, /collections, /contact)
        $otherPages = ['/products', '/collections', '/contact', '/cart'];
        foreach ($otherPages as $otherUrl) {
            $blockedRes = $this->get($otherUrl);
            $blockedRes->assertStatus(400);
            $blockedRes->assertSee('Site-Wide Access Restricted');
            $blockedRes->assertSee('Offense #1');
        }

        // Simulate expiration of 1st lockout (clear lockout timestamp, keep offenses = 1)
        $ip = '127.0.0.1';
        Cache::forget("client_400_lockout:{$ip}");

        // Client can now access pages again after limit ends
        $recoveredRes = $this->get('/about');
        $recoveredRes->assertStatus(200);

        // Client triggers 10 refreshes again -> 2nd offense (x2 ban = 2 minutes)
        for ($i = 1; $i <= 9; $i++) {
            $this->get('/products');
        }
        $res2ndOffense = $this->get('/products');
        $res2ndOffense->assertStatus(400);
        $res2ndOffense->assertSee('Offense #2');
        $res2ndOffense->assertSee('1st: 1 min');
        $res2ndOffense->assertSee('2nd: x2 (2 min)');

        // Still blocked from going to other pages during 2nd offense
        $blockedAgain = $this->get('/contact');
        $blockedAgain->assertStatus(400);
        $blockedAgain->assertSee('Offense #2');
    }

    /**
     * 5. Test 404 page renders the custom luxury error view.
     */
    public function test_not_found_page_renders_custom_view(): void
    {
        $response = $this->get('/non-existent-fragrance-archive-' . uniqid());
        $response->assertStatus(404);
        $response->assertSee('HTTP 404');
        $response->assertSee('This Essence Has Evaporated');
        $response->assertSee('Grasse');
    }

    /**
     * 6. Test navigating between different pages (e.g. from page 1 to page 2 or across different URLs)
     * does NOT trigger the rate limit. Only rapid reloads on the same page do.
     */
    public function test_navigating_between_pages_does_not_trigger_rate_limit(): void
    {
        $ip = '127.0.0.1';
        Cache::forget("client_400_lockout:{$ip}");
        Cache::forget("client_400_offenses:{$ip}");
        Cache::forget("client_nav_state:{$ip}");

        $urls = [
            '/',
            '/products',
            '/products?page=2',
            '/products?page=1',
            '/about',
            '/collections',
            '/contact',
            '/products?page=2',
            '/cart',
            '/products?page=1',
            '/about',
            '/contact',
            '/products',
            '/collections',
            '/',
        ];

        foreach ($urls as $url) {
            $response = $this->get($url);
            $response->assertStatus(200);
            $response->assertDontSee('Site-Wide Access Restricted');
        }
    }
}

