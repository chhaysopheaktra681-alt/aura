<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class PreventRapidRefresh
{
    /**
     * Threshold for rapid page refreshes within a window.
     */
    protected const REFRESH_THRESHOLD = 10;

    /**
     * Sliding window in seconds for counting consecutive refreshes.
     */
    protected const REFRESH_WINDOW_SECONDS = 60;

    /**
     * Handle incoming request and enforce site-wide 400 lockout on rapid refreshes.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Bypass for API, admin, livewire, health checks, or static debug
        if ($request->is('api/*', 'admin/*', 'up', '_debugbar/*')) {
            return $next($request);
        }

        $ip = $request->ip() ?? '127.0.0.1';
        $lockoutKey = "client_400_lockout:{$ip}";
        $offensesKey = "client_400_offenses:{$ip}";

        // 1. Check if client is currently under active site-wide 400 lockout
        $lockoutUntil = (int) Cache::get($lockoutKey, 0);

        if ($lockoutUntil > time()) {
            $remainingSeconds = $lockoutUntil - time();
            $offenses = (int) Cache::get($offensesKey, 1);
            $durationMinutes = max(1, (int) ceil($remainingSeconds / 60));

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'error' => 'Bad Request',
                    'message' => "Client restricted due to rapid refreshes. Remaining lockout: {$remainingSeconds}s.",
                    'remaining_seconds' => $remainingSeconds,
                ], 400);
            }

            return response()->view('front.error.400', [
                'isLocked' => true,
                'remainingSeconds' => $remainingSeconds,
                'offenses' => $offenses,
                'message' => "Your access across the entire atelier website is paused due to repeated page refreshes (Offense #{$offenses}). You cannot navigate to other pages until the restriction ends ({$durationMinutes} min remaining).",
            ], 400);
        }

        // Only monitor GET page loads for rapid refresh detection
        if (!$request->isMethod('GET')) {
            return $next($request);
        }

        // 2. Track consecutive refreshes on the exact same page
        // When user navigates from one page to another (e.g. page 1 to page 2), reset the counter.
        $currentUrl = $request->fullUrl();
        $stateKey = "client_nav_state:{$ip}";
        $state = Cache::get($stateKey);

        $now = time();
        $isSamePage = false;

        if (is_array($state) && isset($state['last_url'], $state['last_timestamp'])) {
            $isSamePage = ($state['last_url'] === $currentUrl)
                && (($now - (int) $state['last_timestamp']) <= self::REFRESH_WINDOW_SECONDS);
        }

        if ($isSamePage) {
            $refreshCount = ((int) ($state['refresh_count'] ?? 1)) + 1;
        } else {
            // Navigated to another page, pagination, or different route: reset refresh count!
            $refreshCount = 1;
        }

        Cache::put($stateKey, [
            'last_url' => $currentUrl,
            'refresh_count' => $refreshCount,
            'last_timestamp' => $now,
        ], now()->addSeconds(self::REFRESH_WINDOW_SECONDS));

        // 3. Trigger 400 site-wide ban ONLY if 10 consecutive refreshes on the same page are reached
        if ($refreshCount >= self::REFRESH_THRESHOLD) {
            $offenses = (int) Cache::get($offensesKey, 0) + 1;
            // 1st offense = 60s (1 min), 2nd = 120s (2 min, x2), 3rd = 240s (4 min, x2), etc.
            $banSeconds = 60 * (int) pow(2, $offenses - 1);

            Cache::put($offensesKey, $offenses, now()->addDay());
            Cache::put($lockoutKey, time() + $banSeconds, $banSeconds);
            Cache::forget($stateKey);

            $durationMinutes = max(1, (int) ceil($banSeconds / 60));

            return response()->view('front.error.400', [
                'isLocked' => true,
                'remainingSeconds' => $banSeconds,
                'offenses' => $offenses,
                'message' => "You have refreshed this page 10 times. You are restricted from accessing any page on this site for {$durationMinutes} minute(s) (Offense #{$offenses}). You must wait until the time limit ends.",
            ], 400);
        }

        return $next($request);
    }
}
