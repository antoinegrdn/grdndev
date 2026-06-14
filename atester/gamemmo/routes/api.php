<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\GameController;
use App\Http\Controllers\Api\MapController;
use Illuminate\Support\Facades\Route;

// Auth (public)
Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login',    [AuthController::class, 'login']);
});

// Game (authentifié)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('auth/logout', [AuthController::class, 'logout']);

    // État du personnage (polling principal)
    Route::get('game/state', [GameController::class, 'state']);

    // Actions
    Route::post('game/move',    [GameController::class, 'move']);
    Route::post('game/harvest', [GameController::class, 'harvest']);
    Route::post('game/build',   [GameController::class, 'build']);

    // Carte (viewport)
    Route::get('map', [MapController::class, 'data']);
});
