<?php

namespace Tests\Feature;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RbacAndUserCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_super_admin_can_crud_roles_sync_permission_matrix_and_system_role_cannot_be_deleted(): void
    {
        $superAdminRole = Role::create([
            'name' => 'Super Admin',
            'slug' => 'super_admin',
            'description' => 'Owner & Administrator Penuh',
            'is_system' => true,
        ]);

        $teknisiRole = Role::create([
            'name' => 'Teknisi',
            'slug' => 'teknisi',
            'description' => 'Staff Inventaris',
            'is_system' => true,
        ]);

        $permRbac = Permission::create([
            'name' => 'Kelola RBAC',
            'slug' => 'rbac.manage',
            'module' => 'rbac',
        ]);

        $permConsoleView = Permission::create([
            'name' => 'Lihat Unit PS',
            'slug' => 'consoles.view',
            'module' => 'consoles',
        ]);

        $permConsoleCreate = Permission::create([
            'name' => 'Tambah Unit PS',
            'slug' => 'consoles.create',
            'module' => 'consoles',
        ]);

        $superAdminRole->permissions()->attach([$permRbac->id, $permConsoleView->id, $permConsoleCreate->id]);
        $teknisiRole->permissions()->attach([$permConsoleView->id, $permConsoleCreate->id]);

        $admin = User::factory()->create(['role_id' => $superAdminRole->id]);
        $teknisi = User::factory()->create(['role_id' => $teknisiRole->id]);

        $this->assertTrue($teknisi->hasPermission('consoles.create'));

        // 1. Read RBAC page
        $this->actingAs($admin)->get('/admin/rbac')->assertOk();

        // 2. Create custom role
        $this->actingAs($admin)->post('/admin/rbac/roles', [
            'name' => 'Supervisor Shift',
            'slug' => 'supervisor_shift',
            'description' => 'Pengawas operasional malam',
            'permissions' => [$permConsoleView->id],
        ])->assertRedirect('/admin/rbac');

        $customRole = Role::where('slug', 'supervisor_shift')->firstOrFail();
        $this->assertFalse($customRole->is_system);
        $this->assertTrue($customRole->permissions->contains('id', $permConsoleView->id));

        // 3. Update custom role metadata
        $this->actingAs($admin)->put("/admin/rbac/roles/{$customRole->id}", [
            'name' => 'Supervisor Utama',
            'description' => 'Pengawas seluruh shift',
        ])->assertRedirect('/admin/rbac');

        $this->assertDatabaseHas('roles', [
            'id' => $customRole->id,
            'name' => 'Supervisor Utama',
        ]);

        // 4. Dynamically revoke 'consoles.create' from Teknisi via Permission Matrix sync
        $this->actingAs($admin)->put("/admin/rbac/roles/{$teknisiRole->id}/permissions", [
            'permissions' => [$permConsoleView->id],
        ])->assertRedirect('/admin/rbac');

        $this->assertFalse($teknisi->fresh()->hasPermission('consoles.create'));
        $this->assertTrue($teknisi->fresh()->hasPermission('consoles.view'));

        // 5. System role cannot be deleted
        $this->actingAs($admin)->delete("/admin/rbac/roles/{$superAdminRole->id}")
            ->assertRedirect('/admin/rbac')
            ->assertSessionHas('error');

        $this->assertDatabaseHas('roles', ['id' => $superAdminRole->id]);

        // 6. Custom role without users can be deleted
        $this->actingAs($admin)->delete("/admin/rbac/roles/{$customRole->id}")
            ->assertRedirect('/admin/rbac');

        $this->assertDatabaseMissing('roles', ['id' => $customRole->id]);
    }

    public function test_user_crud_creates_updates_role_and_deletes_user(): void
    {
        $adminRole = Role::create(['name' => 'Super Admin', 'slug' => 'super_admin', 'is_system' => true]);
        $kasirRole = Role::create(['name' => 'Kasir', 'slug' => 'kasir', 'is_system' => true]);
        $teknisiRole = Role::create(['name' => 'Teknisi', 'slug' => 'teknisi', 'is_system' => true]);

        foreach (['users.view', 'users.create', 'users.edit', 'users.delete'] as $slug) {
            $p = Permission::create(['name' => $slug, 'slug' => $slug, 'module' => 'users']);
            $adminRole->permissions()->attach($p->id);
        }

        $admin = User::factory()->create(['role_id' => $adminRole->id]);

        // 1. Create User
        $this->actingAs($admin)->post('/admin/users', [
            'name' => 'Andi Kasir',
            'email' => 'andi.kasir@rentalps.test',
            'phone' => '081299998888',
            'role_id' => $kasirRole->id,
            'identity_number' => '3273010101000002',
            'address' => 'Jl. Merdeka No. 10',
            'password' => 'rahasia123',
        ])->assertRedirect('/admin/users');

        $createdUser = User::where('email', 'andi.kasir@rentalps.test')->firstOrFail();
        $this->assertEquals($kasirRole->id, $createdUser->role_id);

        // 2. Read Users list
        $this->actingAs($admin)->get('/admin/users')
            ->assertOk()
            ->assertSee('Andi Kasir');

        // 3. Update User & reassign role to Teknisi
        $this->actingAs($admin)->put("/admin/users/{$createdUser->id}", [
            'name' => 'Andi Teknisi Senior',
            'email' => 'andi.kasir@rentalps.test',
            'phone' => '081299997777',
            'role_id' => $teknisiRole->id,
            'identity_number' => '3273010101000002',
            'address' => 'Jl. Merdeka No. 12',
        ])->assertRedirect('/admin/users');

        $this->assertDatabaseHas('users', [
            'id' => $createdUser->id,
            'name' => 'Andi Teknisi Senior',
            'role_id' => $teknisiRole->id,
        ]);

        // 4. Delete User
        $this->actingAs($admin)->delete("/admin/users/{$createdUser->id}")
            ->assertRedirect('/admin/users');

        $this->assertDatabaseMissing('users', ['id' => $createdUser->id]);
    }
}
