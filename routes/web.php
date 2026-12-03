<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerPortalController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FnbItemController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\PlaystationUnitController;
use App\Http\Controllers\RbacController;
use App\Http\Controllers\RentalController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Public & Customer Portal Routes
Route::get('/', [CustomerPortalController::class, 'index'])->name('portal.index');
Route::get('/booking', [CustomerPortalController::class, 'booking'])->name('portal.booking');
Route::post('/booking', [CustomerPortalController::class, 'storeBooking'])->middleware('auth')->name('portal.booking.store');
Route::get('/my-rentals', [CustomerPortalController::class, 'myRentals'])->middleware('auth')->name('portal.my-rentals');
Route::post('/my-rentals/{rental}/cancel', [CustomerPortalController::class, 'cancelMyRental'])->middleware('auth')->name('portal.my-rentals.cancel');

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
});

Route::post('/login/demo/{roleSlug}', [AuthController::class, 'demoLogin'])->name('login.demo');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Operational & RBAC Admin Panel
Route::middleware('auth')->prefix('admin')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // CRUD #1: Unit & Konsol PlayStation
    Route::get('/consoles', [PlaystationUnitController::class, 'index'])->middleware('permission:consoles.view')->name('consoles.index');
    Route::post('/consoles', [PlaystationUnitController::class, 'store'])->middleware('permission:consoles.create')->name('consoles.store');
    Route::put('/consoles/{console}', [PlaystationUnitController::class, 'update'])->middleware('permission:consoles.edit')->name('consoles.update');
    Route::delete('/consoles/{console}', [PlaystationUnitController::class, 'destroy'])->middleware('permission:consoles.delete')->name('consoles.destroy');

    // CRUD #2: Katalog Game
    Route::get('/games', [GameController::class, 'index'])->middleware('permission:games.view')->name('games.index');
    Route::post('/games', [GameController::class, 'store'])->middleware('permission:games.create')->name('games.store');
    Route::put('/games/{game}', [GameController::class, 'update'])->middleware('permission:games.edit')->name('games.update');
    Route::delete('/games/{game}', [GameController::class, 'destroy'])->middleware('permission:games.delete')->name('games.destroy');

    // CRUD #3: Menu Makanan & Minuman (F&B)
    Route::get('/fnb', [FnbItemController::class, 'index'])->middleware('permission:fnb.view')->name('fnb.index');
    Route::post('/fnb', [FnbItemController::class, 'store'])->middleware('permission:fnb.create')->name('fnb.store');
    Route::put('/fnb/{fnb}', [FnbItemController::class, 'update'])->middleware('permission:fnb.edit')->name('fnb.update');
    Route::delete('/fnb/{fnb}', [FnbItemController::class, 'destroy'])->middleware('permission:fnb.delete')->name('fnb.destroy');

    // CRUD #4: Transaksi Rental, Live Billing, Booking & Take-Home
    Route::get('/rentals', [RentalController::class, 'index'])->middleware('permission:rentals.view')->name('rentals.index');
    Route::post('/rentals', [RentalController::class, 'store'])->middleware('permission:rentals.create')->name('rentals.store');
    Route::get('/rentals/{rental}', [RentalController::class, 'show'])->middleware('permission:rentals.view')->name('rentals.show');
    Route::put('/rentals/{rental}', [RentalController::class, 'update'])->middleware('permission:rentals.edit')->name('rentals.update');
    Route::delete('/rentals/{rental}', [RentalController::class, 'destroy'])->middleware('permission:rentals.delete')->name('rentals.destroy');
    Route::post('/rentals/{rental}/fnb', [RentalController::class, 'addFnb'])->middleware('permission:rentals.edit')->name('rentals.fnb.add');
    Route::post('/rentals/{rental}/extend', [RentalController::class, 'extendSession'])->middleware('permission:rentals.edit')->name('rentals.extend');
    Route::post('/rentals/{rental}/verify', [RentalController::class, 'verifyBooking'])->middleware('permission:rentals.verify|rentals.edit')->name('rentals.verify');
    Route::post('/rentals/{rental}/complete', [RentalController::class, 'completeSession'])->middleware('permission:rentals.edit')->name('rentals.complete');
    Route::get('/rentals/{rental}/receipt', [RentalController::class, 'receipt'])->middleware('permission:rentals.view')->name('rentals.receipt');

    // CRUD #6: Pengelolaan RBAC (Role & Permission Matrix)
    Route::middleware('permission:rbac.manage')->group(function () {
        Route::get('/rbac', [RbacController::class, 'index'])->name('rbac.index');
        Route::post('/rbac/roles', [RbacController::class, 'storeRole'])->name('rbac.roles.store');
        Route::put('/rbac/roles/{role}', [RbacController::class, 'updateRole'])->name('rbac.roles.update');
        Route::put('/rbac/roles/{role}/permissions', [RbacController::class, 'syncPermissions'])->name('rbac.roles.permissions.sync');
        Route::delete('/rbac/roles/{role}', [RbacController::class, 'destroyRole'])->name('rbac.roles.destroy');
    });

    // CRUD #5: Manajemen Pengguna
    Route::get('/users', [UserController::class, 'index'])->middleware('permission:users.view')->name('users.index');
    Route::post('/users', [UserController::class, 'store'])->middleware('permission:users.create')->name('users.store');
    Route::put('/users/{user}', [UserController::class, 'update'])->middleware('permission:users.edit')->name('users.update');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->middleware('permission:users.delete')->name('users.destroy');
});
