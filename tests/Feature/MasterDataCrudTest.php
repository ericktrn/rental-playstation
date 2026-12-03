<?php

namespace Tests\Feature;

use App\Models\FnbItem;
use App\Models\Game;
use App\Models\Permission;
use App\Models\PlaystationUnit;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MasterDataCrudTest extends TestCase
{
    use RefreshDatabase;

    private function createAuthorizedStaff(): User
    {
        $role = Role::create(['name' => 'Teknisi & Inventaris', 'slug' => 'teknisi', 'is_system' => true]);
        $slugs = [
            'consoles.view', 'consoles.create', 'consoles.edit', 'consoles.delete',
            'games.view', 'games.create', 'games.edit', 'games.delete',
            'fnb.view', 'fnb.create', 'fnb.edit', 'fnb.delete',
        ];

        foreach ($slugs as $slug) {
            $perm = Permission::create([
                'name' => $slug,
                'slug' => $slug,
                'module' => explode('.', $slug)[0],
            ]);
            $role->permissions()->attach($perm->id);
        }

        return User::factory()->create(['role_id' => $role->id]);
    }

    public function test_authorized_staff_can_crud_playstation_units_games_and_fnb_items(): void
    {
        $staff = $this->createAuthorizedStaff();

        // === CRUD #1: PlayStation Units ===
        $this->actingAs($staff)->post('/admin/consoles', [
            'code' => 'BOOTH-VIP-01',
            'name' => 'Booth VIP PS5 #1',
            'console_type' => 'PS5',
            'service_mode' => 'both',
            'room_category' => 'VIP',
            'hourly_rate' => 25000,
            'daily_rate' => 200000,
            'controllers_count' => 2,
            'tv_spec' => 'LG OLED 55 Inch 4K 120Hz',
            'status' => 'available',
            'notes' => 'Kondisi prima',
        ])->assertRedirect('/admin/consoles');

        $unit = PlaystationUnit::where('code', 'BOOTH-VIP-01')->firstOrFail();

        $this->actingAs($staff)->get('/admin/consoles')
            ->assertOk()
            ->assertSee('Booth VIP PS5 #1');

        $this->actingAs($staff)->put("/admin/consoles/{$unit->id}", [
            'code' => 'BOOTH-VIP-01',
            'name' => 'Booth VVIP PS5 Pro #1',
            'console_type' => 'PS5',
            'service_mode' => 'both',
            'room_category' => 'VVIP',
            'hourly_rate' => 30000,
            'daily_rate' => 240000,
            'controllers_count' => 4,
            'tv_spec' => 'LG OLED 65 Inch 4K 120Hz',
            'status' => 'available',
            'notes' => 'Upgrade 4 stik DualSense',
        ])->assertRedirect('/admin/consoles');

        $this->assertDatabaseHas('playstation_units', [
            'id' => $unit->id,
            'name' => 'Booth VVIP PS5 Pro #1',
            'hourly_rate' => 30000,
        ]);

        // === CRUD #2: Games ===
        $this->actingAs($staff)->post('/admin/games', [
            'title' => 'EA Sports FC 25',
            'platform' => 'PS5',
            'genre' => 'Sports / Football',
            'publisher' => 'EA Sports',
            'release_year' => 2024,
            'stock_total' => 5,
            'stock_available' => 5,
            'is_featured' => true,
            'description' => 'Update skuad terbaru musim 2025/2026',
        ])->assertRedirect('/admin/games');

        $game = Game::where('title', 'EA Sports FC 25')->firstOrFail();

        $this->actingAs($staff)->get('/admin/games')
            ->assertOk()
            ->assertSee('EA Sports FC 25');

        $this->actingAs($staff)->put("/admin/games/{$game->id}", [
            'title' => 'EA Sports FC 25 Ultimate Edition',
            'platform' => 'PS4/PS5',
            'genre' => 'Sports / Football',
            'publisher' => 'EA Sports',
            'release_year' => 2024,
            'stock_total' => 8,
            'stock_available' => 7,
            'is_featured' => true,
            'description' => 'Edisi Ultimate PS4 & PS5',
        ])->assertRedirect('/admin/games');

        $this->assertDatabaseHas('games', [
            'id' => $game->id,
            'title' => 'EA Sports FC 25 Ultimate Edition',
            'stock_total' => 8,
        ]);

        // === CRUD #3: F&B Items ===
        $this->actingAs($staff)->post('/admin/fnb', [
            'name' => 'Indomie Goreng Double Telur',
            'category' => 'Makanan',
            'price' => 15000,
            'stock' => 40,
            'is_available' => true,
            'description' => 'Indomie goreng spesial pakai telur',
        ])->assertRedirect('/admin/fnb');

        $fnb = FnbItem::where('name', 'Indomie Goreng Double Telur')->firstOrFail();

        $this->actingAs($staff)->get('/admin/fnb')
            ->assertOk()
            ->assertSee('Indomie Goreng Double Telur');

        $this->actingAs($staff)->put("/admin/fnb/{$fnb->id}", [
            'name' => 'Indomie Goreng Spesial Telur Kornet',
            'category' => 'Makanan',
            'price' => 18000,
            'stock' => 35,
            'is_available' => true,
            'description' => 'Tambah kornet sapi',
        ])->assertRedirect('/admin/fnb');

        $this->assertDatabaseHas('fnb_items', [
            'id' => $fnb->id,
            'name' => 'Indomie Goreng Spesial Telur Kornet',
            'price' => 18000,
        ]);

        // Delete Game, F&B, and available PS Unit
        $this->actingAs($staff)->delete("/admin/games/{$game->id}")->assertRedirect('/admin/games');
        $this->assertDatabaseMissing('games', ['id' => $game->id]);

        $this->actingAs($staff)->delete("/admin/fnb/{$fnb->id}")->assertRedirect('/admin/fnb');
        $this->assertDatabaseMissing('fnb_items', ['id' => $fnb->id]);

        $this->actingAs($staff)->delete("/admin/consoles/{$unit->id}")->assertRedirect('/admin/consoles');
        $this->assertDatabaseMissing('playstation_units', ['id' => $unit->id]);
    }

    public function test_cannot_delete_playstation_unit_that_is_currently_in_use_or_booked(): void
    {
        $staff = $this->createAuthorizedStaff();

        $busyUnit = PlaystationUnit::create([
            'code' => 'BOOTH-REG-01',
            'name' => 'Booth Reguler PS4 #1',
            'console_type' => 'PS4',
            'service_mode' => 'onsite',
            'room_category' => 'Reguler',
            'hourly_rate' => 12000,
            'daily_rate' => 100000,
            'controllers_count' => 2,
            'status' => 'in_use',
        ]);

        $this->actingAs($staff)->delete("/admin/consoles/{$busyUnit->id}")
            ->assertRedirect('/admin/consoles')
            ->assertSessionHas('error');

        $this->assertDatabaseHas('playstation_units', ['id' => $busyUnit->id]);
    }
}
