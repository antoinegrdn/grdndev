<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\IncidentController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\MeterController;
use App\Http\Controllers\MeterReadingController;

use App\Http\Controllers\WarehouseController;
use App\Http\Controllers\WarehouseStockController;

use App\Http\Controllers\ItemController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\InvitationController;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
})->name('home');

Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Sinistres
    Route::get('/sinistres', [IncidentController::class, 'index'])->name('incidents.index');
    Route::get('/sinistres/creer', [IncidentController::class, 'create'])->name('incidents.create');
    Route::post('/sinistres', [IncidentController::class, 'store'])->name('incidents.store');
    Route::get('/sinistres/{incident}', [IncidentController::class, 'show'])->name('incidents.show');
    Route::get('/sinistres/{incident}/modifier', [IncidentController::class, 'edit'])->name('incidents.edit');
    Route::put('/sinistres/{incident}', [IncidentController::class, 'update'])->name('incidents.update');
    Route::patch('/sinistres/{incident}/statut', [IncidentController::class, 'updateStatus'])->name('incidents.status');

    // Statut d'une observation
    Route::patch('/sinistres/{incident}/observations/{task}/statut', [IncidentController::class, 'updateTaskStatus'])
        ->name('incidents.tasks.status');

    // Localisations (admin)
    Route::get('/localisations', [LocationController::class, 'index'])->name('locations.index');
    Route::get('/localisations/creer', [LocationController::class, 'create'])->name('locations.create');
    Route::post('/localisations', [LocationController::class, 'store'])->name('locations.store');
    Route::get('/localisations/{location}/modifier', [LocationController::class, 'edit'])->name('locations.edit');
    Route::put('/localisations/{location}', [LocationController::class, 'update'])->name('locations.update');

    // Compteurs (admin)
    Route::get('/compteurs', [MeterController::class, 'index'])->name('meters.index');
    Route::get('/compteurs/creer', [MeterController::class, 'create'])->name('meters.create');
    Route::post('/compteurs', [MeterController::class, 'store'])->name('meters.store');
    Route::get('/compteurs/{meter}/modifier', [MeterController::class, 'edit'])->name('meters.edit');
    Route::put('/compteurs/{meter}', [MeterController::class, 'update'])->name('meters.update');
    Route::delete('/compteurs/{meter}', [MeterController::class, 'destroy'])->name('meters.destroy');

    // Relevés
    Route::get('/compteurs/{meter}/releves', [MeterReadingController::class, 'index'])->name('meters.readings.index');
    Route::post('/compteurs/{meter}/releves', [MeterReadingController::class, 'store'])->name('meters.readings.store');

    // ✅ Stocks (warehouses)
    Route::get('/stocks', [WarehouseController::class, 'index'])->name('warehouses.index');
    Route::get('/stocks/creer', [WarehouseController::class, 'create'])->name('warehouses.create');
    Route::post('/stocks', [WarehouseController::class, 'store'])->name('warehouses.store');

    // ✅ show + move => WarehouseStockController (c’est là que sont tes méthodes)
    Route::get('/stocks/{warehouse}', [WarehouseStockController::class, 'show'])->name('warehouses.show');
    Route::post('/stocks/{warehouse}/move', [WarehouseStockController::class, 'move'])->name('warehouses.move');

    Route::get('/stocks/{warehouse}/modifier', [WarehouseController::class, 'edit'])->name('warehouses.edit');
    Route::put('/stocks/{warehouse}', [WarehouseController::class, 'update'])->name('warehouses.update');
    Route::delete('/stocks/{warehouse}', [WarehouseController::class, 'destroy'])->name('warehouses.destroy');

    // Profile (Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/articles', [ItemController::class, 'index'])->name('items.index');
    Route::get('/articles/creer', [ItemController::class, 'create'])->name('items.create');
    Route::post('/articles', [ItemController::class, 'store'])->name('items.store');
    Route::get('/articles/{item}/modifier', [ItemController::class, 'edit'])->name('items.edit');
    Route::put('/articles/{item}', [ItemController::class, 'update'])->name('items.update');
    Route::delete('/articles/{item}', [ItemController::class, 'destroy'])->name('items.destroy');

    // Entreprises
    Route::get('/entreprises', [CompanyController::class, 'index'])->name('companies.index');
    Route::get('/entreprises/creer', [CompanyController::class, 'create'])->name('companies.create');
    Route::post('/entreprises', [CompanyController::class, 'store'])->name('companies.store');
    Route::get('/entreprises/{company}', [CompanyController::class, 'show'])->name('companies.show');
    Route::get('/entreprises/{company}/modifier', [CompanyController::class, 'edit'])->name('companies.edit');
    Route::put('/entreprises/{company}', [CompanyController::class, 'update'])->name('companies.update');
    Route::delete('/entreprises/{company}', [CompanyController::class, 'destroy'])->name('companies.destroy');

    // Factures d'entreprise (PDF — disk local)
    Route::post('/entreprises/{company}/factures', [CompanyController::class, 'storeInvoice'])
        ->name('companies.invoices.store');
    Route::get('/entreprises/{company}/factures/{invoice}/telecharger', [CompanyController::class, 'downloadInvoice'])
        ->name('companies.invoices.download');
    Route::delete('/entreprises/{company}/factures/{invoice}', [CompanyController::class, 'destroyInvoice'])
        ->name('companies.invoices.destroy');

    // Calendrier / Rendez-vous
    Route::get('/calendrier', [AppointmentController::class, 'index'])->name('appointments.index');
    Route::get('/calendrier/creer', [AppointmentController::class, 'create'])->name('appointments.create');
    Route::post('/calendrier', [AppointmentController::class, 'store'])->name('appointments.store');
    Route::get('/calendrier/{appointment}', [AppointmentController::class, 'show'])->name('appointments.show');
    Route::get('/calendrier/{appointment}/modifier', [AppointmentController::class, 'edit'])->name('appointments.edit');
    Route::put('/calendrier/{appointment}', [AppointmentController::class, 'update'])->name('appointments.update');
    Route::delete('/calendrier/{appointment}', [AppointmentController::class, 'destroy'])->name('appointments.destroy');

    // Invitations (admin)
    Route::get('/invitations', [InvitationController::class, 'create'])->name('invitations.create');
    Route::post('/invitations', [InvitationController::class, 'store'])->name('invitations.store');

    // Admin — Gestion des utilisateurs
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/utilisateurs', [AdminUserController::class, 'index'])->name('users.index');
        Route::get('/utilisateurs/creer', [AdminUserController::class, 'create'])->name('users.create');
        Route::post('/utilisateurs', [AdminUserController::class, 'store'])->name('users.store');
        Route::get('/utilisateurs/{user}/modifier', [AdminUserController::class, 'edit'])->name('users.edit');
        Route::put('/utilisateurs/{user}', [AdminUserController::class, 'update'])->name('users.update');
        Route::delete('/utilisateurs/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');
    });

});

// Invitation publique (lien email)
Route::get('/invitations/{token}', [InvitationController::class, 'accept'])->name('invitations.accept');
Route::post('/invitations/{token}', [InvitationController::class, 'register'])->name('invitations.register');

require __DIR__ . '/auth.php';
