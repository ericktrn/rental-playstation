<?php

namespace Database\Seeders;

use App\Models\FnbItem;
use App\Models\Game;
use App\Models\Permission;
use App\Models\PlaystationUnit;
use App\Models\Rental;
use App\Models\RentalFnbItem;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed 4 Roles (Super Admin, Kasir, Teknisi, Pelanggan)
        $rolesData = [
            'super_admin' => [
                'name' => 'Super Admin / Owner',
                'description' => 'Akses penuh ke seluruh fitur CRUD, laporan omzet, dan pengelolaan RBAC Permission Matrix.',
                'is_system' => true,
            ],
            'kasir' => [
                'name' => 'Kasir / Operator',
                'description' => 'Mengelola Live Booth Timer, Billing Di Tempat, Pesanan F&B, Verifikasi Booking Online & Pengembalian.',
                'is_system' => true,
            ],
            'teknisi' => [
                'name' => 'Teknisi / Staff Inventaris',
                'description' => 'Mengelola CRUD Unit & Konsol PS, jadwal Maintenance, Katalog Game, dan stok menu F&B.',
                'is_system' => true,
            ],
            'pelanggan' => [
                'name' => 'Pelanggan / Member',
                'description' => 'Melakukan booking booth online, sewa PS dibawa pulang, dan memantau riwayat transaksi.',
                'is_system' => true,
            ],
        ];

        $roles = [];
        foreach ($rolesData as $slug => $data) {
            $roles[$slug] = Role::updateOrCreate(['slug' => $slug], $data);
        }

        // 2. Seed 22 RBAC Permissions across 6 modules
        $permissionsConfig = [
            // CRUD #1: Consoles
            ['slug' => 'consoles.view', 'name' => 'Lihat Inventaris Unit PS', 'module' => 'consoles'],
            ['slug' => 'consoles.create', 'name' => 'Tambah Unit PS Baru', 'module' => 'consoles'],
            ['slug' => 'consoles.edit', 'name' => 'Edit Tarif & Status Unit PS', 'module' => 'consoles'],
            ['slug' => 'consoles.delete', 'name' => 'Hapus Unit PS', 'module' => 'consoles'],
            // CRUD #2: Games
            ['slug' => 'games.view', 'name' => 'Lihat Katalog Game', 'module' => 'games'],
            ['slug' => 'games.create', 'name' => 'Tambah Judul Game', 'module' => 'games'],
            ['slug' => 'games.edit', 'name' => 'Edit Data & Stok Game', 'module' => 'games'],
            ['slug' => 'games.delete', 'name' => 'Hapus Game', 'module' => 'games'],
            // CRUD #3: F&B
            ['slug' => 'fnb.view', 'name' => 'Lihat Menu F&B', 'module' => 'fnb'],
            ['slug' => 'fnb.create', 'name' => 'Tambah Menu F&B', 'module' => 'fnb'],
            ['slug' => 'fnb.edit', 'name' => 'Edit Harga & Stok F&B', 'module' => 'fnb'],
            ['slug' => 'fnb.delete', 'name' => 'Hapus Menu F&B', 'module' => 'fnb'],
            // CRUD #4: Rentals & Billing
            ['slug' => 'rentals.view', 'name' => 'Lihat Transaksi & Live Timer', 'module' => 'rentals'],
            ['slug' => 'rentals.create', 'name' => 'Mulai Sesi Billing & Buat Transaksi', 'module' => 'rentals'],
            ['slug' => 'rentals.edit', 'name' => 'Tambah F&B, Perpanjang Jam & Selesaikan Tagihan', 'module' => 'rentals'],
            ['slug' => 'rentals.verify', 'name' => 'Verifikasi Booking Online & Jaminan KTP', 'module' => 'rentals'],
            ['slug' => 'rentals.delete', 'name' => 'Hapus Data Transaksi', 'module' => 'rentals'],
            // CRUD #5: Users
            ['slug' => 'users.view', 'name' => 'Lihat Daftar Pengguna', 'module' => 'users'],
            ['slug' => 'users.create', 'name' => 'Tambah Pengguna Baru', 'module' => 'users'],
            ['slug' => 'users.edit', 'name' => 'Edit Pengguna & Assign Role', 'module' => 'users'],
            ['slug' => 'users.delete', 'name' => 'Hapus Pengguna', 'module' => 'users'],
            // CRUD #6: RBAC & Reports
            ['slug' => 'rbac.manage', 'name' => 'Kelola Role & Matriks Permission RBAC', 'module' => 'rbac'],
            ['slug' => 'reports.view', 'name' => 'Lihat Ringkasan Omzet & Laporan', 'module' => 'rbac'],
        ];

        $permMap = [];
        foreach ($permissionsConfig as $p) {
            $perm = Permission::updateOrCreate(['slug' => $p['slug']], $p);
            $permMap[$p['slug']] = $perm->id;
        }

        // Assign permissions per role
        $roles['super_admin']->permissions()->sync(array_values($permMap));

        $kasirSlugs = [
            'consoles.view', 'games.view', 'fnb.view', 'fnb.edit',
            'rentals.view', 'rentals.create', 'rentals.edit', 'rentals.verify',
            'users.view', 'reports.view',
        ];
        $roles['kasir']->permissions()->sync(array_map(fn ($s) => $permMap[$s], $kasirSlugs));

        $teknisiSlugs = [
            'consoles.view', 'consoles.create', 'consoles.edit', 'consoles.delete',
            'games.view', 'games.create', 'games.edit', 'games.delete',
            'fnb.view', 'fnb.create', 'fnb.edit',
        ];
        $roles['teknisi']->permissions()->sync(array_map(fn ($s) => $permMap[$s], $teknisiSlugs));

        // 3. Seed 4 Default Demo Accounts
        $adminUser = User::updateOrCreate(
            ['email' => 'admin@rentalps.test'],
            [
                'name' => 'Hendra Wijaya (Owner)',
                'phone' => '081122334455',
                'role_id' => $roles['super_admin']->id,
                'password' => Hash::make('password'),
            ]
        );

        $kasirUser = User::updateOrCreate(
            ['email' => 'kasir@rentalps.test'],
            [
                'name' => 'Nadia Putri (Kasir Shift Pagi)',
                'phone' => '081233445566',
                'role_id' => $roles['kasir']->id,
                'password' => Hash::make('password'),
            ]
        );

        User::updateOrCreate(
            ['email' => 'teknisi@rentalps.test'],
            [
                'name' => 'Arif Pratama (Teknisi Konsol)',
                'phone' => '081344556677',
                'role_id' => $roles['teknisi']->id,
                'password' => Hash::make('password'),
            ]
        );

        $pelangganUser = User::updateOrCreate(
            ['email' => 'pelanggan@rentalps.test'],
            [
                'name' => 'Raka Aditya (Member)',
                'phone' => '081298765432',
                'identity_number' => '3273011505990001',
                'address' => 'Jl. Dago Asri No. 24, Bandung',
                'role_id' => $roles['pelanggan']->id,
                'password' => Hash::make('password'),
            ]
        );

        // 4. Seed PlayStation Units (9 Units: Booth Reguler, Booth VIP, VVIP, Take-Home)
        $unitsData = [
            ['code' => 'BOOTH-VVIP-01', 'name' => 'Room VVIP PS5 Pro #1 (Sofa Recliner)', 'console_type' => 'PS5', 'service_mode' => 'onsite', 'room_category' => 'VVIP', 'hourly_rate' => 35000, 'daily_rate' => 280000, 'controllers_count' => 4, 'tv_spec' => 'LG OLED 65" 4K 120Hz + Soundbar', 'status' => 'in_use'],
            ['code' => 'BOOTH-VIP-01', 'name' => 'Booth VIP PS5 #1', 'console_type' => 'PS5', 'service_mode' => 'onsite', 'room_category' => 'VIP', 'hourly_rate' => 25000, 'daily_rate' => 220000, 'controllers_count' => 2, 'tv_spec' => 'Samsung QLED 55" 4K 120Hz', 'status' => 'in_use'],
            ['code' => 'BOOTH-VIP-02', 'name' => 'Booth VIP PS5 #2', 'console_type' => 'PS5', 'service_mode' => 'onsite', 'room_category' => 'VIP', 'hourly_rate' => 25000, 'daily_rate' => 220000, 'controllers_count' => 2, 'tv_spec' => 'Samsung QLED 55" 4K 120Hz', 'status' => 'available'],
            ['code' => 'BOOTH-REG-01', 'name' => 'Booth Reguler PS4 Pro #1', 'console_type' => 'PS4', 'service_mode' => 'onsite', 'room_category' => 'Reguler', 'hourly_rate' => 15000, 'daily_rate' => 140000, 'controllers_count' => 2, 'tv_spec' => 'Sony Bravia 43" Full HD', 'status' => 'available'],
            ['code' => 'BOOTH-REG-02', 'name' => 'Booth Reguler PS4 Pro #2', 'console_type' => 'PS4', 'service_mode' => 'onsite', 'room_category' => 'Reguler', 'hourly_rate' => 15000, 'daily_rate' => 140000, 'controllers_count' => 2, 'tv_spec' => 'Sony Bravia 43" Full HD', 'status' => 'booked'],
            ['code' => 'BOOTH-REG-03', 'name' => 'Booth Reguler PS3 Classic #3', 'console_type' => 'PS3', 'service_mode' => 'onsite', 'room_category' => 'Reguler', 'hourly_rate' => 10000, 'daily_rate' => 90000, 'controllers_count' => 2, 'tv_spec' => 'Sharp LED 40" Full HD', 'status' => 'available'],
            ['code' => 'TH-PS5-01', 'name' => 'Paket Bawa Pulang PS5 Digital #1', 'console_type' => 'PS5', 'service_mode' => 'both', 'room_category' => 'Take Home', 'hourly_rate' => 25000, 'daily_rate' => 200000, 'controllers_count' => 2, 'tv_spec' => 'Tas Travel Hardcase + HDMI 2.1 + 2 DualSense', 'status' => 'available'],
            ['code' => 'TH-PS5-02', 'name' => 'Paket Bawa Pulang PS5 Disc Edition #2', 'console_type' => 'PS5', 'service_mode' => 'take_home', 'room_category' => 'Take Home', 'hourly_rate' => 25000, 'daily_rate' => 210000, 'controllers_count' => 2, 'tv_spec' => 'Tas Travel Hardcase + HDMI 2.1 + 2 DualSense', 'status' => 'available'],
            ['code' => 'TH-PS4-01', 'name' => 'Paket Bawa Pulang PS4 Slim 1TB #1', 'console_type' => 'PS4', 'service_mode' => 'both', 'room_category' => 'Take Home', 'hourly_rate' => 15000, 'daily_rate' => 130000, 'controllers_count' => 2, 'tv_spec' => 'Tas Travel + Kabel Lengkap + 2 DualShock 4', 'status' => 'available'],
        ];

        $units = [];
        foreach ($unitsData as $u) {
            $units[$u['code']] = PlaystationUnit::updateOrCreate(['code' => $u['code']], $u);
        }

        // 5. Seed Games Catalog (10 Popular Titles)
        $gamesData = [
            ['title' => 'EA Sports FC 25', 'platform' => 'PS4/PS5', 'genre' => 'Sports / Football', 'publisher' => 'EA Sports', 'release_year' => 2024, 'stock_total' => 10, 'stock_available' => 9, 'is_featured' => true, 'description' => 'Update klub & timnas terbaru, mendukung 4 pemain lokal.'],
            ['title' => 'eFootball 2025 (PES Update)', 'platform' => 'PS4/PS5', 'genre' => 'Sports / Football', 'publisher' => 'Konami', 'release_year' => 2024, 'stock_total' => 8, 'stock_available' => 8, 'is_featured' => true, 'description' => 'Turnamen lokal favorit dengan patch Liga Inggris & Liga 1.'],
            ['title' => 'Tekken 8', 'platform' => 'PS5', 'genre' => 'Fighting', 'publisher' => 'Bandai Namco', 'release_year' => 2024, 'stock_total' => 6, 'stock_available' => 6, 'is_featured' => true, 'description' => 'Roster petarung lengkap, duel 1v1 kompetitif 60fps.'],
            ['title' => 'Grand Theft Auto V (Expanded & Enhanced)', 'platform' => 'PS4/PS5', 'genre' => 'Open World / Action', 'publisher' => 'Rockstar Games', 'release_year' => 2022, 'stock_total' => 8, 'stock_available' => 7, 'is_featured' => true, 'description' => 'Petualangan Los Santos dengan mode performa 60fps.'],
            ['title' => 'Marvel\'s Spider-Man 2', 'platform' => 'PS5', 'genre' => 'Action Adventure', 'publisher' => 'Sony Interactive Entertainment', 'release_year' => 2023, 'stock_total' => 5, 'stock_available' => 5, 'is_featured' => true, 'description' => 'Peter Parker & Miles Morales melawan Venom di New York.'],
            ['title' => 'God of War Ragnarök', 'platform' => 'PS4/PS5', 'genre' => 'Action RPG', 'publisher' => 'Sony Santa Monica', 'release_year' => 2022, 'stock_total' => 5, 'stock_available' => 5, 'is_featured' => true, 'description' => 'Kisah epik Kratos dan Atreus di sembilan alam Nordik.'],
            ['title' => 'NBA 2K25', 'platform' => 'PS4/PS5', 'genre' => 'Sports / Basketball', 'publisher' => '2K Sports', 'release_year' => 2024, 'stock_total' => 6, 'stock_available' => 6, 'is_featured' => true, 'description' => 'Simulasi basket NBA dengan mode Play Now & Blacktop.'],
            ['title' => 'It Takes Two', 'platform' => 'PS4/PS5', 'genre' => 'Co-op Adventure', 'publisher' => 'EA Originals', 'release_year' => 2021, 'stock_total' => 5, 'stock_available' => 5, 'is_featured' => true, 'description' => 'Game khusus 2 pemain split-screen terbaik (Game of the Year).'],
            ['title' => 'Mortal Kombat 1', 'platform' => 'PS5', 'genre' => 'Fighting', 'publisher' => 'WB Games', 'release_year' => 2023, 'stock_total' => 4, 'stock_available' => 4, 'is_featured' => false, 'description' => 'Sistem Kameo Fighter dengan visual sinematik 4K.'],
            ['title' => 'Gran Turismo 7', 'platform' => 'PS4/PS5', 'genre' => 'Racing Simulation', 'publisher' => 'Polyphony Digital', 'release_year' => 2022, 'stock_total' => 5, 'stock_available' => 5, 'is_featured' => false, 'description' => 'Balapan sirkuit realistis dengan mode split-screen 2 pemain.'],
        ];

        foreach ($gamesData as $g) {
            $g['slug'] = Str::slug($g['title']);
            Game::updateOrCreate(['slug' => $g['slug']], $g);
        }

        // 6. Seed F&B Menu Items
        $fnbData = [
            ['name' => 'Indomie Goreng Spesial Telur Kornet', 'category' => 'Makanan', 'price' => 18000, 'stock' => 45, 'is_available' => true, 'description' => 'Menu favorit teman mabar FIFA/PES'],
            ['name' => 'Indomie Kuah Soto + Telur', 'category' => 'Makanan', 'price' => 15000, 'stock' => 40, 'is_available' => true, 'description' => 'Hangat dengan irisan cabai rawit'],
            ['name' => 'Kentang Goreng Crispy (French Fries)', 'category' => 'Snack', 'price' => 15000, 'stock' => 30, 'is_available' => true, 'description' => 'Disajikan dengan saus sambal & keju'],
            ['name' => 'Mix Platter (Sosis, Nugget, Kentang)', 'category' => 'Snack', 'price' => 25000, 'stock' => 25, 'is_available' => true, 'description' => 'Porsi sharing untuk 2-4 pemain'],
            ['name' => 'Roti Bakar Cokelat Keju Lumer', 'category' => 'Snack', 'price' => 16000, 'stock' => 20, 'is_available' => true, 'description' => 'Roti bakar tebal topping melimpah'],
            ['name' => 'Es Teh Manis Jumbo', 'category' => 'Minuman', 'price' => 7000, 'stock' => 80, 'is_available' => true, 'description' => 'Cup besar 22oz segar'],
            ['name' => 'Es Kopi Susu Gula Aren', 'category' => 'Minuman', 'price' => 15000, 'stock' => 35, 'is_available' => true, 'description' => 'Espresso arabika dengan susu segar'],
            ['name' => 'Joshua / Extra Joss Susu Dingin', 'category' => 'Minuman', 'price' => 10000, 'stock' => 50, 'is_available' => true, 'description' => 'Penambah stamina mabar malam'],
            ['name' => 'Paket Mabar Hemat (2 Indomie + 2 Es Teh)', 'category' => 'Paket', 'price' => 38000, 'stock' => 25, 'is_available' => true, 'description' => 'Lebih hemat untuk 2 orang'],
        ];

        $fnbModels = [];
        foreach ($fnbData as $f) {
            $fnbModels[$f['name']] = FnbItem::updateOrCreate(['name' => $f['name']], $f);
        }

        // 7. Seed Realistic Sample Rentals (Active Timer, Open Bill, Booked Online, Completed)
        if (Rental::count() === 0) {
            // Active Package Timer on BOOTH-VVIP-01 (45 minutes remaining)
            $r1 = Rental::create([
                'invoice_number' => 'INV-' . now()->format('Ymd') . '-0101',
                'customer_name' => 'Bagas & Tim Mabar',
                'customer_phone' => '081211112222',
                'collateral_type' => 'None',
                'playstation_unit_id' => $units['BOOTH-VVIP-01']->id,
                'handled_by' => $kasirUser->id,
                'rental_type' => 'onsite_package',
                'start_time' => now()->subMinutes(75),
                'end_time' => now()->addMinutes(45),
                'duration_hours' => 2,
                'extra_controllers' => 0,
                'base_amount' => 70000,
                'fnb_amount' => 38000,
                'extra_amount' => 0,
                'total_amount' => 108000,
                'payment_method' => 'qris',
                'payment_status' => 'paid',
                'status' => 'active',
                'notes' => 'Main FC 25 2v2',
            ]);

            RentalFnbItem::create([
                'rental_id' => $r1->id,
                'fnb_item_id' => $fnbModels['Paket Mabar Hemat (2 Indomie + 2 Es Teh)']->id,
                'qty' => 1,
                'price' => 38000,
                'subtotal' => 38000,
            ]);

            // Active Open Bill on BOOTH-VIP-01 (running stopwatch)
            Rental::create([
                'invoice_number' => 'INV-' . now()->format('Ymd') . '-0102',
                'customer_name' => 'Kevin Sanjaya',
                'customer_phone' => '081322223333',
                'collateral_type' => 'None',
                'playstation_unit_id' => $units['BOOTH-VIP-01']->id,
                'handled_by' => $kasirUser->id,
                'rental_type' => 'onsite_open',
                'start_time' => now()->subMinutes(52),
                'end_time' => null,
                'base_amount' => 25000,
                'fnb_amount' => 0,
                'extra_amount' => 0,
                'total_amount' => 25000,
                'payment_method' => 'cash',
                'payment_status' => 'unpaid',
                'status' => 'active',
                'notes' => 'Open bill bayar selesai main',
            ]);

            // Booked Online Session on BOOTH-REG-02 by Pelanggan Demo
            Rental::create([
                'invoice_number' => 'INV-' . now()->format('Ymd') . '-0103',
                'user_id' => $pelangganUser->id,
                'customer_name' => $pelangganUser->name,
                'customer_phone' => $pelangganUser->phone,
                'collateral_type' => 'None',
                'playstation_unit_id' => $units['BOOTH-REG-02']->id,
                'handled_by' => $kasirUser->id,
                'rental_type' => 'online_booking_onsite',
                'start_time' => now()->addHours(2)->setMinute(0)->setSecond(0),
                'end_time' => now()->addHours(4)->setMinute(0)->setSecond(0),
                'duration_hours' => 2,
                'base_amount' => 30000,
                'total_amount' => 30000,
                'payment_method' => 'qris',
                'payment_status' => 'paid',
                'status' => 'booked',
                'notes' => 'Booking online sudah lunas QRIS',
            ]);
        }
    }
}
