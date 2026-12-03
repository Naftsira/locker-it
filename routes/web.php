<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\Admin\LockerController as AdminLockerController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\CityController;
use App\Http\Controllers\Admin\LocationController as AdminLocationController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LockerCommandController;
use App\Http\Controllers\SimulController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ReportController;

Route::inertia('/', 'Welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/bookings', [AdminBookingController::class, 'index'])->name('bookings.index');

    Route::get('/lockers', [AdminLockerController::class, 'index'])->name('lockers.index');
    Route::post('/lockers', [AdminLockerController::class, 'store'])->name('lockers.store');
    Route::post('/lockers/{id}/maintenance', [AdminLockerController::class, 'maintenance'])
        ->whereNumber('id')->name('lockers.maintenance');

    Route::get('/settings', [SettingController::class, 'edit'])->name('settings.edit');
    Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');
    Route::get('/cities', [CityController::class, 'index'])->name('cities.index');
    Route::post('/cities', [CityController::class, 'store'])->name('cities.store');
    Route::post('/cities/{id}/toggle', [CityController::class, 'toggle'])
        ->whereNumber('id')->name('cities.toggle');

    Route::get('/locations', [AdminLocationController::class, 'index'])->name('locations.index');
    Route::post('/locations', [AdminLocationController::class, 'store'])->name('locations.store');
    Route::put('/locations/{id}', [AdminLocationController::class, 'update'])
        ->whereNumber('id')->name('locations.update');
    Route::post('/locations/{id}/toggle', [AdminLocationController::class, 'toggle'])
        ->whereNumber('id')->name('locations.toggle');
    Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');
    Route::get('/payments/{id}/proof', [PaymentController::class, 'proof'])
        ->whereNumber('id')->name('payments.proof');
    Route::post('/payments/{id}/review', [PaymentController::class, 'review'])
        ->whereNumber('id')->name('payments.review');
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::post('/reports/refresh', [ReportController::class, 'refreshNow'])->name('reports.refresh');
});

Route::middleware('auth')->get('/lokasi', [LocationController::class, 'index'])
    ->name('locations.index');

Route::middleware('auth')->group(function () {
    Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');
    Route::get('/bookings/{id}', [BookingController::class, 'show'])
        ->whereNumber('id')->name('bookings.show');
    Route::post('/bookings/{id}/payment', [BookingController::class, 'submitPayment'])
        ->whereNumber('id')->middleware('throttle:10,1')->name('bookings.payment');
    Route::post('/bookings/{id}/command', LockerCommandController::class)
        ->whereNumber('id')->middleware('throttle:30,1')->name('bookings.command');
    Route::get('/simul', SimulController::class)->name('simul');
});

Route::middleware('auth')->get('/lokasi/{id}', [LocationController::class, 'show'])
    ->whereNumber('id')
    ->name('locations.show');

require __DIR__.'/settings.php';
