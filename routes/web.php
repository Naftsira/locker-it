<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\LocationController;

Route::inertia('/', 'Welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/', fn () => Inertia::render('admin/dashboard'))->name('admin.dashboard');
});

Route::middleware('auth')->get('/lokasi', [LocationController::class, 'index'])
    ->name('locations.index');

Route::middleware('auth')->get('/lokasi/{id}', [LocationController::class, 'show'])
    ->whereNumber('id')
    ->name('locations.show');

require __DIR__.'/settings.php';
