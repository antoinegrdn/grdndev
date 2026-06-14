<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\TenantController;
use App\Http\Controllers\LeaseController;
use App\Http\Controllers\RentDueController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\ReceiptController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('properties', PropertyController::class);
    Route::resource('tenants', TenantController::class);
    Route::resource('leases', LeaseController::class);

    Route::get('rent-dues', [RentDueController::class, 'index'])->name('rent-dues.index');
    Route::get('rent-dues/export', [RentDueController::class, 'exportCsv'])->name('rent-dues.export');
    Route::get('rent-dues/{rentDue}', [RentDueController::class, 'show'])->name('rent-dues.show');
    Route::post('rent-dues/{rentDue}/receipt', [ReceiptController::class, 'generate'])->name('rent-dues.receipt.generate');

    Route::get('payments', [PaymentController::class, 'index'])->name('payments.index');
    Route::get('payments/create', [PaymentController::class, 'create'])->name('payments.create');
    Route::post('payments', [PaymentController::class, 'store'])->name('payments.store');
    Route::get('payments/{payment}', [PaymentController::class, 'show'])->name('payments.show');
    Route::delete('payments/{payment}', [PaymentController::class, 'destroy'])->name('payments.destroy');

    Route::resource('expenses', ExpenseController::class);
    Route::get('expenses/{expense}/download', [ExpenseController::class, 'download'])->name('expenses.download');

    Route::resource('documents', DocumentController::class);
    Route::get('documents/{document}/download', [DocumentController::class, 'download'])->name('documents.download');
});

require __DIR__.'/auth.php';