<?php

namespace Tests\Feature;

use App\Models\FnbItem;
use App\Models\Game;
use App\Models\Permission;
use App\Models\PlaystationUnit;
use App\Models\Rental;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RentalBillingAndBookingTest extends TestCase
{
    use RefreshDatabase;

    private function createCashierUser(): User
    {
        $role = Role::create(['name' => 'Kasir', 'slug' => 'kasir', 'is_system' => true]);
        foreach (['rentals.view', 'rentals.create', 'rentals.edit', 'rentals.delete', 'rentals.verify', 'consoles.view', 'fnb.view'] as $slug) {
            $p = Permission::create(['name' => $slug, 'slug' => $slug, 'module' => explode('.', $slug)[0]]);
            $role->permissions()->attach($p->id);
        }

        return User::factory()->create(['role_id' => $role->id]);
    }

    public function test_onsite_package_and_open_bill_lifecycle_with_fnb_order_and_extend(): void
    {
        $cashier = $this->createCashierUser();

        $unit = PlaystationUnit::create([
            'code' => 'BOOTH-VIP-01',
            'name' => 'Booth VIP PS5 #1',
            'console_type' => 'PS5',
            'service_mode' => 'onsite',
            'room_category' => 'VIP',
            'hourly_rate' => 25000,
            'daily_rate' => 200000,
            'controllers_count' => 2,
            'status' => 'available',
        ]);

        $indomie = FnbItem::create([
            'name' => 'Indomie Goreng Telur',
            'category' => 'Makanan',
            'price' => 15000,
            'stock' => 20,
            'is_available' => true,
        ]);

        // 1. Start On-Site Package (2 hours) -> 2 * 25.000 = 50.000
        $this->actingAs($cashier)->post('/admin/rentals', [
            'playstation_unit_id' => $unit->id,
            'rental_type' => 'onsite_package',
            'customer_name' => 'Rizky Pratama',
            'customer_phone' => '081234560001',
            'duration_hours' => 2,
            'extra_controllers' => 0,
            'payment_method' => 'cash',
        ])->assertRedirect();

        $rental = Rental::firstOrFail();
        $this->assertEquals('active', $rental->status);
        $this->assertEquals(50000, (float) $rental->base_amount);
        $this->assertEquals('in_use', $unit->fresh()->status);

        // 2. Add F&B order (2x Indomie = 30.000) to active booth bill
        $this->actingAs($cashier)->post("/admin/rentals/{$rental->id}/fnb", [
            'fnb_item_id' => $indomie->id,
            'qty' => 2,
        ])->assertRedirect();

        $rental->refresh();
        $this->assertEquals(30000, (float) $rental->fnb_amount);
        $this->assertEquals(80000, (float) $rental->total_amount);
        $this->assertEquals(18, $indomie->fresh()->stock);

        // 3. Extend session by 1 hour (+25.000 -> total 105.000)
        $this->actingAs($cashier)->post("/admin/rentals/{$rental->id}/extend", [
            'add_hours' => 1,
        ])->assertRedirect();

        $rental->refresh();
        $this->assertEquals(3, $rental->duration_hours);
        $this->assertEquals(75000, (float) $rental->base_amount);
        $this->assertEquals(105000, (float) $rental->total_amount);

        // 4. Complete session & mark paid -> releases unit back to 'available'
        $this->actingAs($cashier)->post("/admin/rentals/{$rental->id}/complete", [
            'payment_method' => 'cash',
        ])->assertRedirect();

        $rental->refresh();
        $this->assertEquals('completed', $rental->status);
        $this->assertEquals('paid', $rental->payment_status);
        $this->assertEquals('available', $unit->fresh()->status);
    }

    public function test_schedule_conflict_is_rejected_and_take_home_overdue_calculates_late_fee(): void
    {
        $cashier = $this->createCashierUser();

        $unit = PlaystationUnit::create([
            'code' => 'TH-PS5-01',
            'name' => 'Paket Sewa Bawa Pulang PS5 #1',
            'console_type' => 'PS5',
            'service_mode' => 'both',
            'room_category' => 'Take Home',
            'hourly_rate' => 25000,
            'daily_rate' => 200000,
            'controllers_count' => 2,
            'status' => 'available',
        ]);

        $start1 = now()->addHours(2)->setMinute(0)->setSecond(0);

        // 1. Create first booking for 3 hours (e.g., 14:00 to 17:00)
        $this->actingAs($cashier)->post('/admin/rentals', [
            'playstation_unit_id' => $unit->id,
            'rental_type' => 'online_booking_onsite',
            'customer_name' => 'Dimas Anggara',
            'customer_phone' => '081277778888',
            'start_time' => $start1->format('Y-m-d H:i:s'),
            'duration_hours' => 3,
            'payment_method' => 'qris',
        ])->assertRedirect();

        $this->assertEquals(1, Rental::count());

        // 2. Attempt overlapping booking (start1 + 1 hour for 2 hours) on same unit -> MUST BE REJECTED
        $overlappingStart = $start1->copy()->addHour();
        $this->actingAs($cashier)->post('/admin/rentals', [
            'playstation_unit_id' => $unit->id,
            'rental_type' => 'online_booking_onsite',
            'customer_name' => 'Bentrokan Jadwal',
            'customer_phone' => '081200001111',
            'start_time' => $overlappingStart->format('Y-m-d H:i:s'),
            'duration_hours' => 2,
            'payment_method' => 'cash',
        ])->assertSessionHas('error');

        $this->assertEquals(1, Rental::count());

        // 3. Create overdue Take-Home rental that ended 4 hours ago
        $takeHomeRental = Rental::create([
            'invoice_number' => 'INV-OVERDUE-001',
            'customer_name' => 'Fajar Nugraha',
            'customer_phone' => '081355556666',
            'customer_nik' => '3201012000000009',
            'collateral_type' => 'KTP',
            'playstation_unit_id' => $unit->id,
            'handled_by' => $cashier->id,
            'rental_type' => 'take_home',
            'start_time' => now()->subDays(2)->subHours(4),
            'end_time' => now()->subHours(4),
            'duration_days' => 2,
            'base_amount' => 400000,
            'fnb_amount' => 0,
            'extra_amount' => 0,
            'late_fee' => 0,
            'discount_amount' => 0,
            'total_amount' => 400000,
            'payment_method' => 'transfer',
            'payment_status' => 'paid',
            'status' => 'active',
        ]);

        // 4. Process return/complete on overdue Take-Home -> calculates late fee (> 0)
        $this->actingAs($cashier)->post("/admin/rentals/{$takeHomeRental->id}/complete", [
            'payment_method' => 'cash',
        ])->assertRedirect();

        $takeHomeRental->refresh();
        $this->assertEquals('completed', $takeHomeRental->status);
        $this->assertGreaterThan(0, (float) $takeHomeRental->late_fee);
        $this->assertEquals(400000 + (float) $takeHomeRental->late_fee, (float) $takeHomeRental->total_amount);
    }
}
