<?php

namespace Tests\Feature;

use App\Models\Permission;
use App\Models\PlaystationUnit;
use App\Models\Rental;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerPortalAndSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seeder_populates_all_roles_permissions_and_master_data_and_customer_can_submit_take_home_booking(): void
    {
        $this->seed();

        $this->assertGreaterThanOrEqual(4, Role::count());
        $this->assertGreaterThanOrEqual(20, Permission::count());
        $this->assertGreaterThanOrEqual(6, PlaystationUnit::count());

        // Public portal catalog loads
        $this->get('/')->assertOk()->assertSee('PS Rental Hub');
        $this->get('/booking')->assertOk();

        $customer = User::where('email', 'pelanggan@rentalps.test')->firstOrFail();
        $takeHomeUnit = PlaystationUnit::whereIn('service_mode', ['take_home', 'both'])
            ->where('status', 'available')
            ->firstOrFail();

        $startTime = now()->addDays(2)->setHour(10)->setMinute(0)->setSecond(0);

        $response = $this->actingAs($customer)->post('/booking', [
            'playstation_unit_id' => $takeHomeUnit->id,
            'rental_type' => 'take_home',
            'start_time' => $startTime->format('Y-m-d H:i:s'),
            'duration_days' => 2,
            'extra_controllers' => 1,
            'customer_name' => $customer->name,
            'customer_phone' => '081288889999',
            'customer_nik' => '3201012211000001',
            'collateral_type' => 'KTP',
            'payment_method' => 'qris',
            'notes' => 'Mohon siapkan game FC 25 dan GTA V',
        ]);

        $response->assertRedirect('/my-rentals');

        $this->assertDatabaseHas('rentals', [
            'user_id' => $customer->id,
            'playstation_unit_id' => $takeHomeUnit->id,
            'rental_type' => 'take_home',
            'duration_days' => 2,
            'status' => 'pending_approval',
        ]);

        // Customer can view their own rentals page
        $this->actingAs($customer)->get('/my-rentals')
            ->assertOk()
            ->assertSee($takeHomeUnit->name);
    }
}
