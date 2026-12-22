<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdmin
{
    /**
     * Handle an incoming request and enforce admin authentication.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthenticated: Maison Administrator authentication required.',
                ], 401);
            }

            session()->put('url.intended', $request->fullUrl());

            return redirect()->route('admin.login')->with('error', 'Administrator login required to access the control panel.');
        }

        if (!$user->isAdmin()) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Forbidden: Maison Administrator privileges required.',
                ], 403);
            }

            return redirect()->route('admin.login')->with('error', 'Access restricted to Maison Administrators only.');
        }

        return $next($request);
    }
}
