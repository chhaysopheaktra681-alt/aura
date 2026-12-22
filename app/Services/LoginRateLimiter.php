<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class LoginRateLimiter
{
    /**
     * Check if the client is currently locked out from attempting to sign in.
     * Returns null if not locked out, or an array with lockout details.
     *
     * @param Request $request
     * @param string $identifier
     * @return array{is_locked: bool, message: string, remaining_seconds: int}|null
     */
    public function checkLockout(Request $request, string $identifier): ?array
    {
        $lockoutKey = $this->resolveLockoutKey($request, $identifier);
        $lockoutUntil = (int) Cache::get($lockoutKey, 0);

        if ($lockoutUntil > time()) {
            $remaining = $lockoutUntil - time();

            if ($remaining > 3600) {
                $hours = max(1, (int) ceil($remaining / 3600));
                $message = "Your access has been restricted for 1 day (24 hours) due to 5 consecutive failed login attempts. Please try again in {$hours} hour(s).";
            } else {
                $minutes = max(1, (int) ceil($remaining / 60));
                $message = "Account temporarily locked due to repeated failed login attempts. Please wait {$minutes} minute(s) before trying again.";
            }

            return [
                'is_locked' => true,
                'message' => $message,
                'remaining_seconds' => $remaining,
            ];
        }

        return null;
    }

    /**
     * Record a failed login attempt and apply progressive lockout rules.
     * 3 failures -> 1 minute lockout
     * 4 failures -> 2 minutes lockout (grows by minute)
     * 5+ failures -> 1 day (24 hours) ban
     *
     * @param Request $request
     * @param string $identifier
     * @return string Detailed error message
     */
    public function recordFailure(Request $request, string $identifier): string
    {
        $failuresKey = $this->resolveFailuresKey($request, $identifier);
        $lockoutKey = $this->resolveLockoutKey($request, $identifier);

        $failures = (int) Cache::get($failuresKey, 0) + 1;
        Cache::put($failuresKey, $failures, 86400);

        if ($failures >= 5) {
            // Banned for 1 day (86,400 seconds)
            $lockoutSeconds = 86400;
            Cache::put($lockoutKey, time() + $lockoutSeconds, $lockoutSeconds);

            return "Incorrect credentials. You have failed 5 times. Your access has been restricted for 1 day (24 hours).";
        }

        if ($failures === 4) {
            // 4th failure: 2 minutes lockout (growing by 1 minute)
            $lockoutSeconds = 120;
            Cache::put($lockoutKey, time() + $lockoutSeconds, $lockoutSeconds);

            return "Incorrect credentials. You have failed 4 times. Access is locked for 2 minutes.";
        }

        if ($failures === 3) {
            // 3rd failure: 1 minute lockout
            $lockoutSeconds = 60;
            Cache::put($lockoutKey, time() + $lockoutSeconds, $lockoutSeconds);

            return "Incorrect credentials. You have reached 3 failed attempts. Access is locked for 1 minute.";
        }

        $remaining = 3 - $failures;
        return "The provided credentials do not match our records. ({$remaining} attempt(s) remaining before temporary lockout).";
    }

    /**
     * Clear failed attempts and lockouts upon successful authentication.
     *
     * @param Request $request
     * @param string $identifier
     * @return void
     */
    public function clear(Request $request, string $identifier): void
    {
        Cache::forget($this->resolveFailuresKey($request, $identifier));
        Cache::forget($this->resolveLockoutKey($request, $identifier));
    }

    /**
     * Get the current count of failed attempts.
     *
     * @param Request $request
     * @param string $identifier
     * @return int
     */
    public function getFailures(Request $request, string $identifier): int
    {
        return (int) Cache::get($this->resolveFailuresKey($request, $identifier), 0);
    }

    /**
     * Resolve unique cache key for failure counting.
     *
     * @param Request $request
     * @param string $identifier
     * @return string
     */
    protected function resolveFailuresKey(Request $request, string $identifier): string
    {
        $clean = Str::lower(trim($identifier));
        $ip = $request->ip() ?? 'unknown_ip';

        return 'login_failures:' . sha1("{$clean}|{$ip}");
    }

    /**
     * Resolve unique cache key for lockout timestamp.
     *
     * @param Request $request
     * @param string $identifier
     * @return string
     */
    protected function resolveLockoutKey(Request $request, string $identifier): string
    {
        $clean = Str::lower(trim($identifier));
        $ip = $request->ip() ?? 'unknown_ip';

        return 'login_lockout:' . sha1("{$clean}|{$ip}");
    }
}
