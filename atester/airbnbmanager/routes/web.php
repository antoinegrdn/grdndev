<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\IncidentController;
use App\Http\Controllers\MessageTemplateController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\RevenueController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\TeamController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::redirect('/', '/dashboard');

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/revenues', [RevenueController::class, 'index'])->name('revenues.index');
    Route::get('/tasks/planning', [TaskController::class, 'planning'])->name('tasks.planning');
    Route::post('/tasks/{task}/checklist', [TaskController::class, 'toggleChecklist'])->name('tasks.checklist');
    Route::post('/properties/{property}/checklist', [PropertyController::class, 'storeChecklistItem'])->name('properties.checklist.store');
    Route::delete('/properties/{property}/checklist/{checklistItem}', [PropertyController::class, 'destroyChecklistItem'])->name('properties.checklist.destroy');
    Route::resource('properties', PropertyController::class)->middleware('subscription.limits');
    Route::resource('reservations', ReservationController::class);
    Route::resource('tasks', TaskController::class);
    Route::resource('incidents', IncidentController::class);
    Route::resource('stocks', StockController::class);
    Route::resource('message-templates', MessageTemplateController::class);
    Route::get('/team', [TeamController::class, 'index'])->name('team.index');
    Route::post('/team', [TeamController::class, 'store'])->name('team.store');
    Route::delete('/team/{user}', [TeamController::class, 'destroy'])->name('team.destroy');
});
