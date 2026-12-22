<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\LoginRateLimiter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Show admin login screen.
     */
    public function login(): View|RedirectResponse
    {
        if (Auth::check() && Auth::user()->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.auth.login');
    }

    /**
     * Handle admin login authentication attempt with rate limiting and progressive lockout.
     */
    public function authenticate(Request $request, LoginRateLimiter $rateLimiter): RedirectResponse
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

        $loginField = filter_var($identifier, FILTER_VALIDATE_EMAIL) ? 'email' : 'name';
        $credentials = [
            $loginField => $identifier,
            'password' => $validated['password'],
        ];

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $user = Auth::user();
            if ($user && $user->isAdmin()) {
                $rateLimiter->clear($request, $identifier);
                $request->session()->regenerate();

                $intended = session()->pull('url.intended');
                if ($intended && str_contains($intended, '/admin') && !str_contains($intended, '/admin/login')) {
                    return redirect()->to($intended)->with('success', 'Welcome back, ' . $user->name . '.');
                }

                return redirect()->route('admin.dashboard')->with('success', 'Welcome back, ' . $user->name . '.');
            }

            Auth::logout();
            $errorMessage = $rateLimiter->recordFailure($request, $identifier);
            return back()->withErrors(['email' => 'Access restricted to Maison Administrators only. (' . $errorMessage . ')'])->onlyInput('email');
        }

        $errorMessage = $rateLimiter->recordFailure($request, $identifier);

        return back()->withErrors(['email' => $errorMessage])->onlyInput('email');
    }

    /**
     * Handle admin sign out.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('info', 'You have securely logged out from the Atelier terminal.');
    }
}
