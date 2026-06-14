<?php

use App\Http\Controllers\BuildingController;
use App\Http\Controllers\FarmController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Accueil → redirige vers la carte si connecté
Route::get('/', function () {
    return auth()->check() ? redirect()->route('game.map') : redirect()->route('login');
});

// Profil (Breeze)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Jeu
Route::middleware(['auth'])->group(function () {

    // Carte principale
    Route::get('/game/map', [FarmController::class, 'map'])->name('game.map');

    // Farm manuel (legacy V1)
    Route::post('/game/nodes/{node}/farm', [FarmController::class, 'farm'])->name('game.farm');

    // Bâtiments
    Route::get('/game/nodes/{node}/buildings',        [BuildingController::class, 'index'])->name('game.buildings.index');
    Route::post('/game/nodes/{node}/buildings',       [BuildingController::class, 'store'])->name('game.buildings.store');
    Route::post('/game/buildings/{building}/collect', [BuildingController::class, 'collect'])->name('game.buildings.collect');

    // Inventaire
    Route::get('/game/inventory', [InventoryController::class, 'index'])->name('game.inventory');
});

require __DIR__.'/auth.php';
