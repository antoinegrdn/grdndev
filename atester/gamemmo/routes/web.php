<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BudgetController;
use App\Http\Controllers\CharacterController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\EmergencyContactController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\HealthController;
use App\Http\Controllers\HouseholdController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\MealController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReminderController;
use App\Http\Controllers\RewardController;
use App\Http\Controllers\SchoolController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\ShoppingController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\VehicleController;
use Illuminate\Support\Facades\Route;

// Auth – invités uniquement
Route::middleware('guest')->group(function () {
    Route::get('/login',    [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',   [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register',[AuthController::class, 'register']);

    // Mot de passe oublié
    Route::get('/forgot-password',  [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password',        [AuthController::class, 'resetPassword'])->name('password.update');
});

// Auth – connectés uniquement
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Vérification email
    Route::get('/email/verify',                [AuthController::class, 'verificationNotice'])->name('verification.notice');
    Route::get('/email/verify/{id}/{hash}',    [AuthController::class, 'verificationVerify'])->name('verification.verify')->middleware('signed');
    Route::post('/email/verification-notification', [AuthController::class, 'verificationSend'])->name('verification.send')->middleware('throttle:6,1');

    // Changement de mot de passe
    Route::get('/password/change',  [AuthController::class, 'showChangePassword'])->name('password.change');
    Route::put('/password/change',  [AuthController::class, 'changePassword'])->name('password.change.update');
});

// App (auth + email vérifié requis)
Route::middleware(['auth', 'verified'])->group(function () {

    // Création du héros (avant tout le reste)
    Route::get('/character/create', [CharacterController::class, 'create'])->name('character.create');
    Route::post('/character',       [CharacterController::class, 'store'])->name('character.store');

    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Household (sans foyer requis — permettre la création/jointure)
    Route::get('/household/create',  [HouseholdController::class, 'create'])->name('household.create');
    Route::post('/household',        [HouseholdController::class, 'store'])->name('household.store');
    Route::get('/household/join',    [HouseholdController::class, 'join'])->name('household.join');
    Route::post('/household/join',   [HouseholdController::class, 'joinStore'])->name('household.join.store');

    // Profil (accessible sans foyer)
    Route::get('/profile',  [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile',  [ProfileController::class, 'update'])->name('profile.update');

    // Routes nécessitant un héros + un foyer
    Route::middleware(['requires_character', 'requires_household'])->group(function () {

        // Household settings
        Route::get('/household/settings',         [HouseholdController::class, 'settings'])->name('household.settings');
        Route::put('/household/member/{user}',    [HouseholdController::class, 'updateMember'])->name('household.member.update');
        Route::delete('/household/member/{user}', [HouseholdController::class, 'removeMember'])->name('household.member.remove');

        // Documents
        Route::get('/documents',                      [DocumentController::class, 'index'])->name('documents.index');
        Route::get('/documents/create',               [DocumentController::class, 'create'])->name('documents.create');
        Route::post('/documents',                     [DocumentController::class, 'store'])->name('documents.store');
        Route::get('/documents/{document}',           [DocumentController::class, 'show'])->name('documents.show');
        Route::get('/documents/{document}/edit',      [DocumentController::class, 'edit'])->name('documents.edit');
        Route::put('/documents/{document}',           [DocumentController::class, 'update'])->name('documents.update');
        Route::delete('/documents/{document}',        [DocumentController::class, 'destroy'])->name('documents.destroy');
        Route::get('/documents/{document}/download',  [DocumentController::class, 'download'])->name('documents.download');

        // Calendar
        Route::get('/calendar',            [CalendarController::class, 'index'])->name('calendar.index');
        Route::post('/calendar',           [CalendarController::class, 'store'])->name('calendar.store');
        Route::put('/calendar/{event}',    [CalendarController::class, 'update'])->name('calendar.update');
        Route::delete('/calendar/{event}', [CalendarController::class, 'destroy'])->name('calendar.destroy');
        Route::get('/api/calendar/events', [CalendarController::class, 'apiEvents'])->name('calendar.api');

        // Tasks
        Route::get('/tasks/export',                               [TaskController::class, 'export'])->name('tasks.export');
        Route::get('/tasks',                                       [TaskController::class, 'index'])->name('tasks.index');
        Route::post('/tasks',                                      [TaskController::class, 'store'])->name('tasks.store');
        Route::get('/tasks/{task}',                                [TaskController::class, 'show'])->name('tasks.show');
        Route::patch('/tasks/{task}/toggle',                       [TaskController::class, 'toggleStatus'])->name('tasks.toggle');
        Route::post('/tasks/{task}/claim',                         [TaskController::class, 'claim'])->name('tasks.claim');
        Route::put('/tasks/{task}',                                [TaskController::class, 'update'])->name('tasks.update');
        Route::delete('/tasks/{task}',                             [TaskController::class, 'destroy'])->name('tasks.destroy');
        // Sous-tâches
        Route::post('/tasks/{task}/subtasks',                      [TaskController::class, 'storeSubtask'])->name('tasks.subtasks.store');
        Route::patch('/tasks/{task}/subtasks/{subtask}/toggle',    [TaskController::class, 'toggleSubtask'])->name('tasks.subtasks.toggle');
        Route::delete('/tasks/{task}/subtasks/{subtask}',          [TaskController::class, 'destroySubtask'])->name('tasks.subtasks.destroy');
        // Commentaires
        Route::post('/tasks/{task}/comments',                      [TaskController::class, 'storeComment'])->name('tasks.comments.store');
        Route::delete('/tasks/{task}/comments/{comment}',          [TaskController::class, 'destroyComment'])->name('tasks.comments.destroy');

        // Expenses
        Route::get('/expenses',                    [ExpenseController::class, 'index'])->name('expenses.index');
        Route::post('/expenses',                   [ExpenseController::class, 'store'])->name('expenses.store');
        Route::delete('/expenses/{expense}',       [ExpenseController::class, 'destroy'])->name('expenses.destroy');
        Route::post('/expenses/{expense}/settle',  [ExpenseController::class, 'settle'])->name('expenses.settle');
        Route::get('/expenses/export',             [ExpenseController::class, 'export'])->name('expenses.export');

        // Budgets
        Route::post('/budgets', [BudgetController::class, 'upsert'])->name('budgets.upsert');

        // Planificateur de repas
        Route::get('/meals',                  [MealController::class, 'index'])->name('meals.index');
        Route::post('/meals',                 [MealController::class, 'store'])->name('meals.store');
        Route::delete('/meals/{meal}',        [MealController::class, 'destroy'])->name('meals.destroy');
        Route::post('/meals/shopping',        [MealController::class, 'addToShopping'])->name('meals.shopping');

        // Reminders
        Route::get('/reminders',                         [ReminderController::class, 'index'])->name('reminders.index');
        Route::post('/reminders',                        [ReminderController::class, 'store'])->name('reminders.store');
        Route::patch('/reminders/{reminder}/toggle',     [ReminderController::class, 'toggle'])->name('reminders.toggle');
        Route::delete('/reminders/{reminder}',           [ReminderController::class, 'destroy'])->name('reminders.destroy');

        // Recherche globale
        Route::get('/search', [SearchController::class, 'index'])->name('search');

        // Liste de courses
        Route::get('/shopping',                        [ShoppingController::class, 'index'])->name('shopping.index');
        Route::post('/shopping/items',                 [ShoppingController::class, 'store'])->name('shopping.store');
        Route::patch('/shopping/items/{item}/toggle',  [ShoppingController::class, 'toggle'])->name('shopping.toggle');
        Route::delete('/shopping/items/{item}',        [ShoppingController::class, 'destroy'])->name('shopping.destroy');
        Route::post('/shopping/clear',                 [ShoppingController::class, 'clearChecked'])->name('shopping.clear');
        Route::post('/shopping/reset',                 [ShoppingController::class, 'resetList'])->name('shopping.reset');

        // Santé
        Route::get('/health',                                             [HealthController::class, 'index'])->name('health.index');
        Route::post('/health/records',                                    [HealthController::class, 'storeRecord'])->name('health.records.store');
        Route::post('/health/records/{record}/vaccinations',              [HealthController::class, 'storeVaccination'])->name('health.vaccinations.store');
        Route::delete('/health/vaccinations/{vaccination}',               [HealthController::class, 'destroyVaccination'])->name('health.vaccinations.destroy');
        Route::post('/health/doctors',                                    [HealthController::class, 'storeDoctor'])->name('health.doctors.store');
        Route::delete('/health/doctors/{doctor}',                         [HealthController::class, 'destroyDoctor'])->name('health.doctors.destroy');

        // Véhicules
        Route::get('/vehicles',                                           [VehicleController::class, 'index'])->name('vehicles.index');
        Route::post('/vehicles',                                          [VehicleController::class, 'store'])->name('vehicles.store');
        Route::get('/vehicles/{vehicle}',                                 [VehicleController::class, 'show'])->name('vehicles.show');
        Route::put('/vehicles/{vehicle}',                                 [VehicleController::class, 'update'])->name('vehicles.update');
        Route::delete('/vehicles/{vehicle}',                              [VehicleController::class, 'destroy'])->name('vehicles.destroy');
        Route::post('/vehicles/{vehicle}/maintenances',                   [VehicleController::class, 'storeMaintenance'])->name('vehicles.maintenances.store');
        Route::delete('/vehicles/{vehicle}/maintenances/{maintenance}',   [VehicleController::class, 'destroyMaintenance'])->name('vehicles.maintenances.destroy');

        // Notes
        Route::get('/notes',               [NoteController::class, 'index'])->name('notes.index');
        Route::post('/notes',              [NoteController::class, 'store'])->name('notes.store');
        Route::put('/notes/{note}',        [NoteController::class, 'update'])->name('notes.update');
        Route::delete('/notes/{note}',     [NoteController::class, 'destroy'])->name('notes.destroy');
        Route::patch('/notes/{note}/pin',  [NoteController::class, 'togglePin'])->name('notes.pin');

        // Contacts d'urgence
        Route::get('/contacts',                [EmergencyContactController::class, 'index'])->name('contacts.index');
        Route::post('/contacts',               [EmergencyContactController::class, 'store'])->name('contacts.store');
        Route::put('/contacts/{contact}',      [EmergencyContactController::class, 'update'])->name('contacts.update');
        Route::delete('/contacts/{contact}',   [EmergencyContactController::class, 'destroy'])->name('contacts.destroy');

        // Suivi scolaire
        Route::get('/school',                                              [SchoolController::class, 'index'])->name('school.index');
        Route::post('/school/profiles',                                    [SchoolController::class, 'storeProfile'])->name('school.profiles.store');
        Route::post('/school/profiles/{profile}/grades',                   [SchoolController::class, 'storeGrade'])->name('school.grades.store');
        Route::delete('/school/profiles/{profile}/grades/{grade}',         [SchoolController::class, 'destroyGrade'])->name('school.grades.destroy');
        Route::post('/school/profiles/{profile}/teachers',                 [SchoolController::class, 'storeTeacher'])->name('school.teachers.store');
        Route::delete('/school/profiles/{profile}/teachers/{teacher}',     [SchoolController::class, 'destroyTeacher'])->name('school.teachers.destroy');
        Route::post('/school/profiles/{profile}/homeworks',                [SchoolController::class, 'storeHomework'])->name('school.homeworks.store');
        Route::patch('/school/profiles/{profile}/homeworks/{homework}',    [SchoolController::class, 'toggleHomework'])->name('school.homeworks.toggle');
        Route::delete('/school/profiles/{profile}/homeworks/{homework}',   [SchoolController::class, 'destroyHomework'])->name('school.homeworks.destroy');

        // Inventaire
        Route::get('/inventory',               [InventoryController::class, 'index'])->name('inventory.index');
        Route::post('/inventory',              [InventoryController::class, 'store'])->name('inventory.store');
        Route::put('/inventory/{item}',        [InventoryController::class, 'update'])->name('inventory.update');
        Route::delete('/inventory/{item}',     [InventoryController::class, 'destroy'])->name('inventory.destroy');

        // Récompenses (vue enfant)
        Route::get('/rewards',                           [RewardController::class, 'index'])->name('rewards.index');
        Route::post('/rewards/{reward}/claim',           [RewardController::class, 'claim'])->name('rewards.claim');
        // Récompenses (vue parent - gestion)
        Route::get('/rewards/manage',                    [RewardController::class, 'manage'])->name('rewards.manage');
        Route::post('/rewards',                          [RewardController::class, 'store'])->name('rewards.store');
        Route::put('/rewards/{reward}',                  [RewardController::class, 'update'])->name('rewards.update');
        Route::delete('/rewards/{reward}',               [RewardController::class, 'destroy'])->name('rewards.destroy');
        Route::post('/rewards/claims/{claim}/approve',   [RewardController::class, 'approveClaim'])->name('rewards.claims.approve');
        Route::post('/rewards/points/{user}',            [RewardController::class, 'adjustPoints'])->name('rewards.points.adjust');
    });
});
