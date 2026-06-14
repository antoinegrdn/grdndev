<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\WarehouseController;
use App\Http\Controllers\WarehouseStockController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\MeterController;
use App\Http\Controllers\MeterReadingController;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
})->name('home');

/*
|--------------------------------------------------------------------------
| App routes (auth)
|--------------------------------------------------------------------------
| Important :
| - dashboard doit pointer sur DashboardController@index (pas une vue)
| - on met tout dans un seul group auth+verified (+ has_org si activé)
*/

Route::middleware(['auth', 'verified'/*, 'has_org'*/])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile (Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Warehouses (stocks)
    Route::get('/warehouses', [WarehouseController::class,'index'])->name('warehouses.index');
    Route::get('/warehouses/create', [WarehouseController::class,'create'])->name('warehouses.create');
    Route::post('/warehouses', [WarehouseController::class,'store'])->name('warehouses.store');
    Route::get('/warehouses/{warehouse}/edit', [WarehouseController::class,'edit'])->name('warehouses.edit');
    Route::put('/warehouses/{warehouse}', [WarehouseController::class,'update'])->name('warehouses.update');
    Route::delete('/warehouses/{warehouse}', [WarehouseController::class,'destroy'])->name('warehouses.destroy');

    // Warehouse stock detail + movements
    Route::get('/warehouses/{warehouse}', [WarehouseStockController::class,'show'])->name('warehouses.show');
    Route::post('/warehouses/{warehouse}/move', [WarehouseStockController::class,'move'])->name('warehouses.move');

    // Items
    Route::resource('items', ItemController::class)->except(['show']);

    // Meters
    Route::resource('meters', MeterController::class)->except(['show']);

    // Meter readings
    Route::get('/meters/{meter}/readings', [MeterReadingController::class,'index'])->name('meters.readings.index');
    Route::post('/meters/{meter}/readings', [MeterReadingController::class,'store'])->name('meters.readings.store');
    Route::delete('/meters/{meter}/readings/{reading}', [MeterReadingController::class,'destroy'])->name('meters.readings.destroy');
});

require __DIR__.'/auth.php';
