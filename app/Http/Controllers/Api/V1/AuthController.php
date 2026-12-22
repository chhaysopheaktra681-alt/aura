<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Api\ApiController;
use App\Http\Resources\Api\V1\UserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class AuthController extends ApiController
{
    /**
     * Register a new client account into the Maison Privé.
     */
    public function register(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', Password::defaults()],
            'phone' => ['nullable', 'string', 'max:30'],
            'preferred_family' => ['nullable', 'string', 'max:100'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'phone' => $validated['phone'] ?? null,
            'preferred_family' => $validated['preferred_family'] ?? null,
            'role' => 'customer',
            'tier' => 'Privé Silver',
            'status' => 'active',
            'total_spent' => 0.00,
        ]);

        $token = $user->createToken('auth-token')->plainTextToken;

        return $this->respondCreated([
            'user' => new UserResource($user),
            'token' => $token,
            'token_type' => 'Bearer',
        ], 'Welcome to the AURA Haute Parfumerie membership.');
    }

    /**
     * Authenticate a client or maison administrator.
     */
    public function login(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (!$user || !Hash::check($validated['password'], $user->password)) {
            return $this->respondWithError('Invalid email or password credentials.', 401);
        }

        if ($user->status !== 'active') {
            return $this->respondForbidden('Your account has been deactivated. Please contact the concierge.');
        }

        // Revoke previous tokens if single-session is preferred or create fresh token
        $token = $user->createToken('auth-token')->plainTextToken;

        return $this->respondWithSuccess([
            'user' => new UserResource($user),
            'token' => $token,
            'token_type' => 'Bearer',
        ], 'Authentication successful.');
    }

    /**
     * Get the authenticated user's profile.
     */
    public function me(Request $request): JsonResponse
    {
        $user = $request->user()->load(['defaultAddress', 'orders' => fn($q) => $q->latest()->limit(5)]);
        $user->loadCount('orders');

        return $this->respondWithSuccess(new UserResource($user));
    }

    /**
     * Update client profile details.
     */
    public function updateProfile(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'preferred_family' => ['nullable', 'string', 'max:100'],
            'current_password' => ['required_with:new_password', 'string'],
            'new_password' => ['nullable', 'string', Password::defaults()],
        ]);

        if (!empty($validated['new_password'])) {
            if (!Hash::check($validated['current_password'], $user->password)) {
                return $this->respondWithError('Current password verification failed.', 422);
            }
            $user->password = Hash::make($validated['new_password']);
        }

        $user->fill(array_filter([
            'name' => $validated['name'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'preferred_family' => $validated['preferred_family'] ?? null,
        ]));

        $user->save();

        return $this->respondWithSuccess(new UserResource($user), 'Profile updated successfully.');
    }

    /**
     * Revoke client's current authentication token.
     */
    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return $this->respondWithSuccess(null, 'Session closed. Token successfully revoked.');
    }
}

