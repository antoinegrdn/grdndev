<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EquipmentController;
use App\Http\Controllers\InterventionController;
use App\Http\Controllers\MarketingController;
use App\Http\Controllers\OnboardingController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ReminderController;
use App\Http\Controllers\SettingsController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Marketing / Public routes
|--------------------------------------------------------------------------
*/
Route::get('/', [MarketingController::class, 'home'])->name('home');
Route::get('/fonctionnalites', [MarketingController::class, 'features'])->name('features');
Route::get('/tarifs', [MarketingController::class, 'pricing'])->name('pricing');
Route::get('/contact', [MarketingController::class, 'contact'])->name('contact');
Route::post('/contact', [MarketingController::class, 'sendContact'])->name('contact.send');
Route::get('/sitemap.xml', [MarketingController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [MarketingController::class, 'robots'])->name('robots');

/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/inscription', [RegisterController::class, 'create'])->name('register');
    Route::post('/inscription', [RegisterController::class, 'store']);

    Route::get('/connexion', [LoginController::class, 'create'])->name('login');
    Route::post('/connexion', [LoginController::class, 'store']);

    Route::get('/mot-de-passe-oublie', [PasswordResetController::class, 'requestForm'])->name('password.request');
    Route::post('/mot-de-passe-oublie', [PasswordResetController::class, 'sendLink'])->name('password.email');
    Route::get('/reinitialiser/{token}', [PasswordResetController::class, 'resetForm'])->name('password.reset');
    Route::post('/reinitialiser', [PasswordResetController::class, 'reset'])->name('password.update');
});

Route::post('/deconnexion', [LoginController::class, 'destroy'])->name('logout')->middleware('auth');

/*
|--------------------------------------------------------------------------
| App - Authenticated
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'ensure.organization'])->group(function () {

    Route::get('/onboarding', [OnboardingController::class, 'index'])->name('onboarding.index');
    Route::post('/onboarding', [OnboardingController::class, 'complete'])->name('onboarding.complete');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('clients', ClientController::class);
    Route::get('/api/clients/search', [ClientController::class, 'search'])->name('clients.search');

    Route::resource('interventions', InterventionController::class);
    Route::post('/interventions/{intervention}/photos', [InterventionController::class, 'uploadPhoto'])->name('interventions.photos.upload');
    Route::delete('/interventions/{intervention}/photos/{photo}', [InterventionController::class, 'deletePhoto'])->name('interventions.photos.delete');
    Route::post('/interventions/{intervention}/signature', [InterventionController::class, 'saveSignature'])->name('interventions.signature');
    Route::post('/interventions/{intervention}/rapport', [InterventionController::class, 'generateReport'])->name('interventions.generate-report');
    Route::patch('/interventions/{intervention}/statut', [InterventionController::class, 'updateStatus'])->name('interventions.status');

    Route::get('/calendrier', [CalendarController::class, 'index'])->name('calendar.index');
    Route::get('/api/calendrier/evenements', [CalendarController::class, 'events'])->name('calendar.events');
    Route::patch('/api/calendrier/deplacer/{intervention}', [CalendarController::class, 'reschedule'])->name('calendar.reschedule');

    Route::resource('equipements', EquipmentController::class)->parameters(['equipements' => 'equipment']);

    Route::get('/rapports/{report}/telecharger', [ReportController::class, 'download'])->name('reports.download');

    Route::get('/rappels', [ReminderController::class, 'index'])->name('reminders.index');
    Route::post('/rappels', [ReminderController::class, 'store'])->name('reminders.store');
    Route::patch('/rappels/{reminder}/ignorer', [ReminderController::class, 'dismiss'])->name('reminders.dismiss');
    Route::delete('/rappels/{reminder}', [ReminderController::class, 'destroy'])->name('reminders.destroy');

    Route::get('/parametres', [SettingsController::class, 'index'])->name('settings.index');
    Route::patch('/parametres/profil', [SettingsController::class, 'updateProfile'])->name('settings.profile');
    Route::patch('/parametres/mot-de-passe', [SettingsController::class, 'updatePassword'])->name('settings.password');
    Route::patch('/parametres/organisation', [SettingsController::class, 'updateOrganization'])->name('settings.organization');
    Route::post('/parametres/techniciens', [SettingsController::class, 'storeTechnician'])->name('settings.technicians.store');
    Route::delete('/parametres/techniciens/{member}', [SettingsController::class, 'destroyTechnician'])->name('settings.technicians.destroy');
});
