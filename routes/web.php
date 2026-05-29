<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LaptopController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;

Route::get('/', [HomeController::class, 'index']);

Route::get('/katalog', [CatalogController::class, 'index']);

Route::get('/kontak', function () {
    return view('contact');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard/catalog', [LaptopController::class, 'index'])->name('dashboard.catalog');
    Route::get('/dashboard/catalog/create', [LaptopController::class, 'create'])->name('dashboard.catalog.create');
    Route::post('/dashboard/catalog', [LaptopController::class, 'store'])->name('dashboard.catalog.store');

    Route::patch('/dashboard/catalog/{laptop}/increase', [LaptopController::class, 'increaseStock'])
        ->name('dashboard.catalog.increase');

    Route::patch('/dashboard/catalog/{laptop}/decrease', [LaptopController::class, 'decreaseStock'])
        ->name('dashboard.catalog.decrease');

    Route::get('/dashboard/catalog/{id}/edit', [LaptopController::class, 'edit'])->name('dashboard.catalog.edit');
    Route::put('/dashboard/catalog/{id}', [LaptopController::class, 'update'])->name('dashboard.catalog.update');
    Route::delete('/dashboard/catalog/{id}', [LaptopController::class, 'destroy'])->name('dashboard.catalog.destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
