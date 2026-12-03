# Rental PlayStation Terpadu Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Membangun aplikasi web Rental PlayStation Terpadu (On-Site Live Billing + Online Booking & Take-Home Rental) dengan PHP Laravel & MySQL (XAMPP), dilengkapi 6 modul CRUD penuh, 4 Role pengguna, dan pengelolaan RBAC (Role-Based Access Control) dinamis.

**Architecture:** Aplikasi monolitik Laravel 11/12 menggunakan Blade Components, Tailwind CSS, dan Alpine.js untuk *client-side synchronized live countdown/stopwatch timers*. Mesin RBAC dinamis dibangun di atas tabel MySQL (`roles`, `permissions`, `role_permission`), diekspos melalui `User::hasPermission(string $slug)`, diamankan di tingkat route dengan middleware `permission:<slug>`, dan diintegrasikan dengan Laravel `Gate` (`@can('<slug>')`) serta halaman UI **RBAC Permission Matrix**.

**Tech Stack:** PHP 8.2 (XAMPP), Laravel, MySQL (`127.0.0.1:3306`, database `rental_playstation`), Blade, Tailwind CSS, Alpine.js, PHPUnit.

**Spec:** [docs/superpowers/specs/2026-11-22-rental-playstation-design.md](file:///d:/ALL%20PROJECT/Rental-playstation/docs/superpowers/specs/2026-11-22-rental-playstation-design.md)

## Global Constraints

- Runtime wajib berjalan di Windows XAMPP (`C:\xampp\php\php.exe` PHP 8.2.12, Composer 2.9.5, MySQL `127.0.0.1:3306` database `rental_playstation`).
- Minimal 3 fitur CRUD lengkap (diimplementasikan **6 modul CRUD lengkap**: `playstation_units`, `games`, `fnb_items`, `rentals`, `users`, dan `roles`/`permissions`).
- Minimal 3 role pengguna (diimplementasikan **4 role**: `super_admin`, `kasir`, `teknisi`, `pelanggan`).
- Wajib memiliki pengelolaan RBAC dinamis berbasis database (bukan sekadar *hardcode* nama role) beserta UI Matrix Checklist Hak Akses.
- Tidak boleh ada *placeholder* palsu (*lorem ipsum*, metrik palsu) atau tombol mati (*dead-end UI*); mengikuti *Hard Gates* `ryux` dan prinsip interaksi `emil-design-eng` (`scale(0.97)` pada `:active`, *custom ease-out* `< 300ms`).

## Review Focus

1. **Penghapusan Unit PS yang Sedang Aktif Dipakai/Dibooking (`consoles.delete`):** Menghapus `PlaystationUnit` yang memiliki transaksi berstatus `active` atau `booked` harus ditolak dengan pesan error validasi (HTTP 422/302 dengan session error), bukan menghapus paksa atau memicu *foreign key crash*. (Diuji di Task 3)
2. **Bentrok Jadwal Booking & Sesi Main pada Unit PS yang Sama (`rentals.create`):** Membuat booking atau sesi main baru pada `playstation_unit_id` yang memiliki irisan waktu (`start_time < existing.end_time AND end_time > existing.start_time`) pada status `pending_approval`, `booked`, atau `active` harus ditolak. (Diuji di Task 5)
3. **Pencabutan Permission RBAC secara Dinamis (`rbac.manage`):** Ketika permission `consoles.create` dicabut dari role `teknisi` melalui RBAC Matrix, request `POST /admin/consoles` oleh user ber-role `teknisi` harus langsung ditolak dengan HTTP 403 tanpa perlu restart server. (Diuji di Task 2)
4. **Penghapusan Role Sistem Utama (`super_admin`) atau Role yang Masih Dipakai User:** Menghapus role dengan `is_system = true` harus ditolak (HTTP 403/422) agar sistem tidak kehilangan administrator utama. (Diuji di Task 2)
5. **Perhitungan Denda Keterlambatan Sewa Bawa Pulang (`take_home` return):** Mengembalikan unit *Take-Home* sebelum atau tepat pada `end_time` menghasilkan `late_fee = 0`, sedangkan pengembalian melewati `end_time` otomatis menghitung denda proporsional per jam/hari keterlambatan dan mengembalikan status unit ke `available`. (Diuji di Task 5)

---

### File Structure Map

- **Bootstrap & Config:** `.env` (`DB_CONNECTION=mysql`, `DB_DATABASE=rental_playstation`), `app/Providers/AppServiceProvider.php` (registrasi `Gate::before` / `Gate::define` dinamis dari tabel `permissions`), `bootstrap/app.php` (alias middleware `permission` -> `App\Http\Middleware\CheckPermission`).
- **Migrations (`database/migrations/`):**
  - `0001_01_01_000000_create_users_and_rbac_tables.php` (`roles`, `permissions`, `role_permission`, `users` dengan `role_id`, `phone`, `address`, `identity_number`)
  - `2026_11_22_000001_create_playstation_units_table.php`
  - `2026_11_22_000002_create_games_table.php`
  - `2026_11_22_000003_create_fnb_items_table.php`
  - `2026_11_22_000004_create_rentals_tables.php` (`rentals`, `rental_fnb_items`, `rental_games`)
- **Models (`app/Models/`):** `Role.php`, `Permission.php`, `User.php`, `PlaystationUnit.php`, `Game.php`, `FnbItem.php`, `Rental.php`, `RentalFnbItem.php`.
- **Services (`app/Services/`):**
  - `RentalPricingService.php` (kalkulasi tarif paket jam, *open bill*, sewa harian *take-home*, subtotal F&B, deteksi bentrok jadwal, dan denda keterlambatan).
- **Controllers (`app/Http/Controllers/`):**
  - `AuthController.php` (login, register pelanggan, quick demo login, logout)
  - `DashboardController.php` (ringkasan metrik operasional, status booth *real-time*, laporan omzet)
  - `RbacController.php` (CRUD #6: Role & Permission Matrix)
  - `UserController.php` (CRUD #5: Manajemen Pengguna & Assignment Role)
  - `PlaystationUnitController.php` (CRUD #1: Unit & Konsol PS)
  - `GameController.php` (CRUD #2: Katalog Game)
  - `FnbItemController.php` (CRUD #3: Menu Makanan & Minuman)
  - `RentalController.php` (CRUD #4: Live Billing di Tempat, Tambah F&B/Durasi, Verifikasi Booking, Pengembalian & Denda)
  - `CustomerPortalController.php` (Landing page katalog, form Booking Main di Tempat & Sewa Bawa Pulang, upload bukti bayar/KTP, riwayat pesanan pelanggan)
- **Views (`resources/views/`):**
  - `layouts/app.blade.php` (Sidebar dashboard RBAC-aware, topbar, toast feedback, custom CSS easing tokens)
  - `layouts/public.blade.php` (Navbar katalog pelanggan)
  - `auth/login.blade.php`, `auth/register.blade.php`
  - `dashboard/index.blade.php` (Live Booth Monitor & Statistik)
  - `rbac/index.blade.php` (CRUD Role & Tabel Matrix Checklist Permission)
  - `users/index.blade.php`, `consoles/index.blade.php`, `games/index.blade.php`, `fnb/index.blade.php`
  - `rentals/index.blade.php`, `rentals/show.blade.php`, `rentals/receipt.blade.php`
  - `portal/index.blade.php`, `portal/booking.blade.php`, `portal/my-rentals.blade.php`

---

### Task 1: Bootstrap Laravel Project, XAMPP MySQL Setup, Authentication & Dynamic RBAC Core

**Files:**
- Create: Laravel skeleton in `d:\ALL PROJECT\Rental-playstation` (preserving `.agents/` and `docs/`)
- Create: `app/Models/Role.php`, `app/Models/Permission.php`, `app/Http/Middleware/CheckPermission.php`, `app/Http/Controllers/AuthController.php`
- Modify: `database/migrations/0001_01_01_000000_create_users_table.php`, `app/Models/User.php`, `bootstrap/app.php`, `app/Providers/AppServiceProvider.php`, `routes/web.php`
- Test: `tests/Feature/AuthAndRbacCoreTest.php`

**Interfaces:**
- Produces:
  - `Role` model (`id`, `name`, `slug`, `description`, `is_system`, `permissions(): BelongsToMany`, `users(): HasMany`)
  - `Permission` model (`id`, `name`, `slug`, `module`, `description`, `roles(): BelongsToMany`)
  - `User::hasPermission(string $permissionSlug): bool` and `User::hasRole(string|array $roleSlugs): bool`
  - Middleware alias `permission` (`CheckPermission`: checks `$request->user()?->hasPermission($slug)`, aborts 403 if false)
  - Auth routes: `GET /login`, `POST /login`, `POST /login/demo/{roleSlug}`, `GET /register`, `POST /register`, `POST /logout`

- [ ] **Step 1: Scaffold Laravel into workspace & configure XAMPP MySQL**
  Start XAMPP MySQL service (`C:\xampp\mysql\bin\mysqld.exe` if not running), create database `rental_playstation`, install Laravel skeleton while keeping `.agents/` and `docs/`, and configure `.env` & `phpunit.xml`.

- [ ] **Step 2: Write the failing test in `tests/Feature/AuthAndRbacCoreTest.php`**
  ```php
  public function test_user_inherits_permissions_from_role_and_middleware_blocks_unauthorized_access(): void
  {
      $role = Role::create(['name' => 'Teknisi', 'slug' => 'teknisi', 'is_system' => true]);
      $permView = Permission::create(['name' => 'Lihat Unit', 'slug' => 'consoles.view', 'module' => 'consoles']);
      $permDelete = Permission::create(['name' => 'Hapus Unit', 'slug' => 'consoles.delete', 'module' => 'consoles']);
      $role->permissions()->attach($permView->id);

      $user = User::factory()->create(['role_id' => $role->id]);

      $this->assertTrue($user->hasPermission('consoles.view'));
      $this->assertFalse($user->hasPermission('consoles.delete'));
  }
  ```

- [ ] **Step 3: Run test to verify it fails**
  Run: `php artisan test --filter=AuthAndRbacCoreTest`
  Expected: FAIL (`Class "App\Models\Role" not found`)

- [ ] **Step 4: Implement RBAC migrations, `Role`, `Permission`, `User::hasPermission()`, `CheckPermission` middleware, `Gate` registration, and `AuthController`**
  - In `AppServiceProvider::boot()`, register `Gate::before(fn (User $user, string $ability) => $user->hasPermission($ability) ?: null)`.
  - Implement `AuthController` supporting standard login, customer registration (default role `pelanggan`), and quick demo login (`POST /login/demo/{roleSlug}`).

- [ ] **Step 5: Run test to verify it passes**
  Run: `php artisan test --filter=AuthAndRbacCoreTest`
  Expected: PASS

---

### Task 2: CRUD #5 (Manajemen User) & CRUD #6 (Manajemen Role & RBAC Permission Matrix)

**Files:**
- Create: `app/Http/Controllers/RbacController.php`, `app/Http/Controllers/UserController.php`
- Create: `resources/views/rbac/index.blade.php`, `resources/views/users/index.blade.php`
- Modify: `routes/web.php`
- Test: `tests/Feature/RbacAndUserCrudTest.php`

**Interfaces:**
- Consumes: `Role`, `Permission`, `User`, `permission:rbac.manage`, `permission:users.view|create|edit|delete`
- Produces:
  - Routes:
    - `GET /admin/rbac` (`rbac.index`), `POST /admin/rbac/roles` (`rbac.roles.store`), `PUT /admin/rbac/roles/{role}` (`rbac.roles.update`), `PUT /admin/rbac/roles/{role}/permissions` (`rbac.roles.permissions.sync`), `DELETE /admin/rbac/roles/{role}` (`rbac.roles.destroy`)
    - `GET /admin/users` (`users.index`), `POST /admin/users` (`users.store`), `PUT /admin/users/{user}` (`users.update`), `DELETE /admin/users/{user}` (`users.destroy`)

- [ ] **Step 1: Write the failing test in `tests/Feature/RbacAndUserCrudTest.php`**
  ```php
  public function test_super_admin_can_crud_roles_sync_permission_matrix_and_system_role_cannot_be_deleted(): void
  {
      // Seeds super_admin with rbac.manage and teknisi with consoles.create
      // 1. POST /admin/rbac/roles creates new custom role 'supervisor'
      // 2. PUT /admin/rbac/roles/{teknisi}/permissions revokes 'consoles.create'
      // 3. Assert $teknisiUser->fresh()->hasPermission('consoles.create') is false
      // 4. DELETE /admin/rbac/roles/{superAdminRole} returns 422/403 and role remains in DB
  }

  public function test_user_crud_creates_updates_role_and_deletes_user(): void
  {
      // Tests POST /admin/users, PUT /admin/users/{user}, DELETE /admin/users/{user}
  }
  ```

- [ ] **Step 2: Run test to verify it fails**
  Run: `php artisan test --filter=RbacAndUserCrudTest`
  Expected: FAIL (404 / controller missing)

- [ ] **Step 3: Implement `RbacController`, `UserController`, and Blade views (`rbac/index.blade.php`, `users/index.blade.php`)**
  - Prevent deleting roles where `is_system === true` or where `users()->count() > 0`.
  - Prevent a logged-in user from deleting their own account.

- [ ] **Step 4: Run test to verify it passes**
  Run: `php artisan test --filter=RbacAndUserCrudTest`
  Expected: PASS

---

### Task 3: Master Data CRUDs — CRUD #1 (`PlaystationUnit`), CRUD #2 (`Game`), & CRUD #3 (`FnbItem`)

**Files:**
- Create: `database/migrations/2026_11_22_000001_create_playstation_units_table.php`, `database/migrations/2026_11_22_000002_create_games_table.php`, `database/migrations/2026_11_22_000003_create_fnb_items_table.php`
- Create: `app/Models/PlaystationUnit.php`, `app/Models/Game.php`, `app/Models/FnbItem.php`
- Create: `app/Http/Controllers/PlaystationUnitController.php`, `app/Http/Controllers/GameController.php`, `app/Http/Controllers/FnbItemController.php`
- Create: `resources/views/consoles/index.blade.php`, `resources/views/games/index.blade.php`, `resources/views/fnb/index.blade.php`
- Modify: `routes/web.php`
- Test: `tests/Feature/MasterDataCrudTest.php`

**Interfaces:**
- Consumes: `permission:consoles.*`, `permission:games.*`, `permission:fnb.*`
- Produces:
  - `PlaystationUnit` (`code`, `name`, `console_type`, `service_mode`, `room_category`, `hourly_rate`, `daily_rate`, `controllers_count`, `tv_spec`, `status`, `notes`)
  - `Game` (`title`, `slug`, `platform`, `genre`, `publisher`, `release_year`, `stock_total`, `stock_available`, `is_featured`, `cover_url`, `description`)
  - `FnbItem` (`name`, `category`, `price`, `stock`, `is_available`, `description`)
  - Resource routes under `/admin/consoles`, `/admin/games`, `/admin/fnb`

- [ ] **Step 1: Write the failing test in `tests/Feature/MasterDataCrudTest.php`**
  ```php
  public function test_authorized_staff_can_crud_playstation_units_games_and_fnb_items(): void
  {
      // Full Create, Read, Update, Delete assertions for /admin/consoles, /admin/games, /admin/fnb
  }

  public function test_cannot_delete_playstation_unit_with_active_or_booked_rental(): void
  {
      // Creates unit with status 'in_use' or active rental, sends DELETE /admin/consoles/{unit}, asserts unit still exists
  }
  ```

- [ ] **Step 2: Run test to verify it fails**
  Run: `php artisan test --filter=MasterDataCrudTest`
  Expected: FAIL

- [ ] **Step 3: Implement migrations, models, controllers, and Blade views for Units, Games, and F&B**
  - Gate each action with its exact RBAC permission (`consoles.view`, `consoles.create`, `consoles.edit`, `consoles.delete`, etc.).
  - Block deletion of `PlaystationUnit` if `status === 'in_use'` or if it has any rental in `['pending_approval', 'booked', 'active', 'overdue']`.

- [ ] **Step 4: Run test to verify it passes**
  Run: `php artisan test --filter=MasterDataCrudTest`
  Expected: PASS

---

### Task 4: CRUD #4 — Rental Pricing Engine, On-Site Live Billing/Timer, F&B Add-ons, & Take-Home Return/Late Fee

**Files:**
- Create: `database/migrations/2026_11_22_000004_create_rentals_tables.php`
- Create: `app/Models/Rental.php`, `app/Models/RentalFnbItem.php`, `app/Services/RentalPricingService.php`
- Create: `app/Http/Controllers/RentalController.php`, `app/Http/Controllers/DashboardController.php`
- Create: `resources/views/dashboard/index.blade.php`, `resources/views/rentals/index.blade.php`, `resources/views/rentals/show.blade.php`, `resources/views/rentals/receipt.blade.php`
- Modify: `routes/web.php`
- Test: `tests/Feature/RentalBillingAndBookingTest.php`

**Interfaces:**
- Consumes: `PlaystationUnit`, `Game`, `FnbItem`, `User`
- Produces:
  - `RentalPricingService`:
    - `hasScheduleConflict(int $unitId, Carbon $start, Carbon $end, ?int $ignoreRentalId = null): bool`
    - `calculateBaseAmount(PlaystationUnit $unit, string $rentalType, ?int $hours, ?int $days, int $extraControllers = 0): float`
    - `calculateOpenBillAmount(PlaystationUnit $unit, Carbon $start, Carbon $actualEnd): array{hours_billed: float, amount: float}`
    - `calculateLateFee(Rental $rental, Carbon $returnedAt): float`
  - `RentalController` routes:
    - `GET /admin/rentals`, `POST /admin/rentals`, `GET /admin/rentals/{rental}`, `PUT /admin/rentals/{rental}`, `DELETE /admin/rentals/{rental}`
    - `POST /admin/rentals/{rental}/fnb` (add F&B to active bill & deduct `FnbItem::stock`)
    - `POST /admin/rentals/{rental}/extend` (add hours/days to active session)
    - `POST /admin/rentals/{rental}/verify` (approve online booking / payment proof)
    - `POST /admin/rentals/{rental}/complete` (stop timer / return take-home console, compute late fee or open bill total, mark paid, release unit to `available`)
    - `GET /admin/rentals/{rental}/receipt` (printable invoice/receipt)

- [ ] **Step 1: Write the failing test in `tests/Feature/RentalBillingAndBookingTest.php`**
  ```php
  public function test_onsite_package_and_open_bill_lifecycle_with_fnb_order(): void
  {
      // 1. Start onsite_package (2 hours) on PS5 VIP Booth -> unit status becomes 'in_use'
      // 2. Add 2x Indomie + 2x Es Teh to rental -> fnb_amount updates, FnbItem stock decreases by 2
      // 3. Complete session -> payment_status 'paid', status 'completed', unit status 'available'
  }

  public function test_schedule_conflict_is_rejected_and_take_home_overdue_calculates_late_fee(): void
  {
      // 1. Create booked rental 14:00-16:00 on Unit 1
      // 2. Attempt overlapping booking 15:00-17:00 on Unit 1 -> fails with validation error
      // 3. Complete a take_home rental 5 hours after end_time -> late_fee > 0
  }
  ```

- [ ] **Step 2: Run test to verify it fails**
  Run: `php artisan test --filter=RentalBillingAndBookingTest`
  Expected: FAIL

- [ ] **Step 3: Implement `rentals` migrations, `Rental`, `RentalFnbItem`, `RentalPricingService`, `RentalController`, and `DashboardController`**
  - Build the **Live Booth Monitor** on `dashboard/index.blade.php` with Alpine.js timers synced to ISO-8601 `start_time` and `end_time` timestamps so every active booth shows a real-time countdown (for packages) or elapsed timer + running Rupiah cost (for open bill).

- [ ] **Step 4: Run test to verify it passes**
  Run: `php artisan test --filter=RentalBillingAndBookingTest`
  Expected: PASS

---

### Task 5: Customer Portal (Online Booking Main di Tempat & Sewa Bawa Pulang) & Comprehensive Seeder

**Files:**
- Create: `app/Http/Controllers/CustomerPortalController.php`
- Create: `resources/views/layouts/public.blade.php`, `resources/views/portal/index.blade.php`, `resources/views/portal/booking.blade.php`, `resources/views/portal/my-rentals.blade.php`
- Modify: `database/seeders/DatabaseSeeder.php`, `routes/web.php`
- Test: `tests/Feature/CustomerPortalAndSeederTest.php`

**Interfaces:**
- Consumes: `PlaystationUnit`, `Game`, `FnbItem`, `Rental`, `RentalPricingService`
- Produces:
  - Public & customer routes:
    - `GET /` (`portal.index` — live unit availability catalog, game library showcase, pricing tiers)
    - `GET /booking` (`portal.booking` — interactive booking & take-home rental form with live price estimator)
    - `POST /booking` (`portal.booking.store` — creates `online_booking_onsite` or `take_home` rental with collateral & optional payment proof upload)
    - `GET /my-rentals` (`portal.my-rentals` — customer's bookings, payment upload, status tracker)
  - `DatabaseSeeder` populating 4 roles, 22 permissions, 4 demo users, 10 PlayStation units, 12 popular PS4/PS5 games, 10 F&B items, and sample active/completed rentals.

- [ ] **Step 1: Write the failing test in `tests/Feature/CustomerPortalAndSeederTest.php`**
  ```php
  public function test_database_seeder_populates_all_roles_permissions_and_master_data_and_customer_can_submit_take_home_booking(): void
  {
      $this->seed();
      $this->assertGreaterThanOrEqual(4, Role::count());
      $this->assertGreaterThanOrEqual(20, Permission::count());

      $customer = User::where('email', 'pelanggan@rentalps.test')->firstOrFail();
      $takeHomeUnit = PlaystationUnit::whereIn('service_mode', ['take_home', 'both'])->firstOrFail();

      $response = $this->actingAs($customer)->post('/booking', [
          'playstation_unit_id' => $takeHomeUnit->id,
          'rental_type' => 'take_home',
          'start_time' => now()->addDay()->format('Y-m-d H:i:s'),
          'duration_days' => 2,
          'customer_nik' => '3201012211000001',
          'collateral_type' => 'KTP',
          'payment_method' => 'qris',
      ]);

      $response->assertRedirect('/my-rentals');
      $this->assertDatabaseHas('rentals', [
          'user_id' => $customer->id,
          'playstation_unit_id' => $takeHomeUnit->id,
          'rental_type' => 'take_home',
          'status' => 'pending_approval',
      ]);
  }
  ```

- [ ] **Step 2: Run test to verify it fails**
  Run: `php artisan test --filter=CustomerPortalAndSeederTest`
  Expected: FAIL

- [ ] **Step 3: Implement `CustomerPortalController`, public/customer Blade views, and `DatabaseSeeder`**
  - Apply `ryux` & `emil-design-eng` design standards: clear visual hierarchy, responsive mobile/desktop layouts, high-contrast status badges, custom `--ease-out: cubic-bezier(0.23, 1, 0.32, 1)` transitions, and `:active { transform: scale(0.97); }` button feedback.

- [ ] **Step 4: Run full test suite & seed XAMPP MySQL database**
  Run: `php artisan migrate:fresh --seed && php artisan test`
  Expected: All feature tests PASS and `rental_playstation` MySQL database is populated.
