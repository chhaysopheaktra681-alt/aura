<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class SuperAdminProtectionTest extends TestCase
{
    use \Illuminate\Foundation\Testing\DatabaseTransactions;
    /**
     * Test that Super Admin user exists and cannot be deleted.
     */
    public function test_super_admin_cannot_be_deleted(): void
    {
        $superAdmin = User::where('role', 'super_admin')->first()
            ?? User::where('email', 'admin@aura-parfume.com')->first();

        $this->assertNotNull($superAdmin, 'Super Admin must exist in database.');
        $this->assertTrue($superAdmin->isSuperAdmin());
        $this->assertTrue($superAdmin->isAdmin());

        // 1. Attempting to delete via Eloquent throws an Exception
        $exceptionThrown = false;
        try {
            $superAdmin->delete();
        } catch (\Exception $e) {
            $exceptionThrown = true;
            $this->assertStringContainsString('cannot be deleted', $e->getMessage());
        }
        $this->assertTrue($exceptionThrown, 'Eloquent delete on Super Admin must throw an exception.');

        // Verify Super Admin is still in the database
        $this->assertDatabaseHas('users', [
            'id' => $superAdmin->id,
            'email' => $superAdmin->email,
        ]);

        // 2. Attempting to access delete confirmation page redirects with error
        $deletePageRes = $this->actingAs($superAdmin)->get('/admin/users/' . $superAdmin->id . '/delete');
        $deletePageRes->assertRedirect(route('admin.users.index'));
        $deletePageRes->assertSessionHas('error');

        // 3. Attempting to delete via DELETE route redirects with error
        $destroyRes = $this->actingAs($superAdmin)->delete('/admin/users/' . $superAdmin->id);
        $destroyRes->assertRedirect(route('admin.users.index'));
        $destroyRes->assertSessionHas('error');

        // Still in database
        $this->assertDatabaseHas('users', [
            'id' => $superAdmin->id,
            'email' => $superAdmin->email,
        ]);
    }

    /**
     * Test that Super Admin role and active status are preserved on update.
     */
    public function test_super_admin_cannot_be_demoted_or_deactivated(): void
    {
        $superAdmin = User::where('role', 'super_admin')->first()
            ?? User::where('email', 'admin@aura-parfume.com')->first();

        $this->assertNotNull($superAdmin);

        // Attempt to demote to Customer and Suspend
        $updateRes = $this->actingAs($superAdmin)->put('/admin/users/' . $superAdmin->id, [
            'name' => 'Super Admin',
            'email' => $superAdmin->email,
            'role' => 'customer',
            'status' => 'suspended',
        ]);
        $updateRes->assertRedirect(route('admin.users.index'));

        $superAdmin->refresh();
        $this->assertEquals('super_admin', $superAdmin->role);
        $this->assertEquals('active', $superAdmin->status);
    }
}

