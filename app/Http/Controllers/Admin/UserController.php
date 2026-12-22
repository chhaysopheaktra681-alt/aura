<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class UserController extends Controller
{
    /**
     * Display a listing of clients directly from the database.
     */
    public function index(): View
    {
        $dbUsers = User::withCount('orders')->latest()->get();

        $users = $dbUsers->map(function (User $u): array {
            $isSuperAdmin = $u->isSuperAdmin();
            $roleLabel = $isSuperAdmin ? 'Super Admin' : ucfirst($u->role);

            return [
                'id' => $u->id,
                'name' => $u->name,
                'email' => $u->email,
                'tier' => $u->tier,
                'orders_count' => $u->orders_count,
                'total_spent' => (float) $u->total_spent,
                'role' => $roleLabel,
                'is_super_admin' => $isSuperAdmin,
                'status' => ucfirst($u->status),
                'joined_at' => $u->created_at?->format('Y-m-d') ?? '',
            ];
        });

        return view('admin.user.user', compact('users'));
    }

    /**
     * Show the form for creating a new client.
     */
    public function create(): View
    {
        return view('admin.user.create_user');
    }

    /**
     * Store a newly created client in database.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
            'phone' => ['nullable', 'string', 'max:30'],
            'role' => ['required', 'string'],
            'tier' => ['nullable', 'string'],
            'status' => ['nullable', 'string'],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'phone' => $validated['phone'] ?? null,
            'role' => strtolower($validated['role']),
            'tier' => $validated['tier'] ?? 'Privé Silver',
            'status' => strtolower($validated['status'] ?? 'active'),
            'total_spent' => 0.00,
        ]);

        return redirect()->route('admin.users.index')->with('success', 'Client member registered into the Maison directory.');
    }

    /**
     * Show the form for editing the specified user.
     */
    public function edit(string $id): View
    {
        $user = User::findOrFail($id);

        return view('admin.user.edit_user', compact('user'));
    }

    /**
     * Update the specified user in database.
     */
    public function update(Request $request, string $id): RedirectResponse
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email,' . $user->id],
            'phone' => ['nullable', 'string', 'max:30'],
            'role' => ['required', 'string'],
            'tier' => ['nullable', 'string'],
            'status' => ['nullable', 'string'],
        ]);

        $role = $user->isSuperAdmin() ? 'super_admin' : strtolower($validated['role']);
        $status = $user->isSuperAdmin() ? 'active' : strtolower($validated['status'] ?? $user->status);

        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? $user->phone,
            'role' => $role,
            'tier' => $validated['tier'] ?? $user->tier,
            'status' => $status,
        ]);

        return redirect()->route('admin.users.index')->with('success', 'Client profile updated successfully.');
    }

    /**
     * Show delete confirmation view.
     */
    public function delete(string $id): View|RedirectResponse
    {
        $user = User::findOrFail($id);

        if ($user->isSuperAdmin()) {
            return redirect()->route('admin.users.index')->with('error', 'The Super Admin account is permanently protected and cannot be deleted.');
        }

        return view('admin.user.delete_user', compact('user'));
    }

    /**
     * Remove the specified user from database.
     */
    public function destroy(string $id): RedirectResponse
    {
        $user = User::findOrFail($id);

        if ($user->isSuperAdmin()) {
            return redirect()->route('admin.users.index')->with('error', 'The Super Admin account is permanently protected and cannot be deleted.');
        }

        if ($user->isAdmin() && User::whereIn('role', ['admin', 'super_admin'])->count() <= 1) {
            return redirect()->route('admin.users.index')->with('error', 'Cannot delete the sole Maison Administrator.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'User removed from membership records.');
    }
}
