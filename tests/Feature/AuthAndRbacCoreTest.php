<?php

namespace Tests\Feature;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class AuthAndRbacCoreTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_inherits_permissions_from_role_and_middleware_blocks_unauthorized_access(): void
    {
        $role = Role::create([
            'name' => 'Teknisi',
            'slug' => 'teknisi',
            'description' => 'Staff inventaris unit PS',
            'is_system' => true,
        ]);

        $permView = Permission::create([
            'name' => 'Lihat Unit PS',
            'slug' => 'consoles.view',
            'module' => 'consoles',
        ]);

        $permDelete = Permission::create([
            'name' => 'Hapus Unit PS',
            'slug' => 'consoles.delete',
            'module' => 'consoles',
        ]);

        $role->permissions()->attach($permView->id);

        $user = User::factory()->create([
            'role_id' => $role->id,
        ]);

        $this->assertTrue($user->hasPermission('consoles.view'));
        $this->assertFalse($user->hasPermission('consoles.delete'));
        $this->assertTrue($user->hasRole('teknisi'));
        $this->assertFalse($user->hasRole('super_admin'));

        Route::middleware(['web', 'auth', 'permission:consoles.view'])
            ->get('/_test/consoles-view', fn () => response('OK', 200));

        Route::middleware(['web', 'auth', 'permission:consoles.delete'])
            ->delete('/_test/consoles-delete', fn () => response('DELETED', 200));

        $this->actingAs($user)
            ->get('/_test/consoles-view')
            ->assertOk();

        $this->actingAs($user)
            ->delete('/_test/consoles-delete')
            ->assertForbidden();
    }

    public function test_customer_registration_assigns_pelanggan_role_and_demo_login_works(): void
    {
        $pelangganRole = Role::create([
            'name' => 'Pelanggan',
            'slug' => 'pelanggan',
            'is_system' => true,
        ]);

        $kasirRole = Role::create([
            'name' => 'Kasir',
            'slug' => 'kasir',
            'is_system' => true,
        ]);

        $kasirUser = User::factory()->create([
            'email' => 'kasir@rentalps.test',
            'role_id' => $kasirRole->id,
        ]);

        $response = $this->post('/register', [
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'phone' => '081234567890',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect();
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'budi@example.com',
            'role_id' => $pelangganRole->id,
        ]);

        $this->post('/logout');

        $demoResponse = $this->post('/login/demo/kasir');
        $demoResponse->assertRedirect();
        $this->assertAuthenticatedAs($kasirUser);
    }
}
