<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourrierController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\PositionController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\HistoriqueController;
use App\Http\Controllers\ArchivageController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\PositionPermissionController;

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

Route::middleware(['auth'])->group(function () {
    Route::get('/', function () {
         return view('dashboard.index'); })->name('dashboard');
    Route::resource('courriers', App\Http\Controllers\CourrierController::class);
    Route::resource('users', App\Http\Controllers\UserController::class);
    Route::resource('services', App\Http\Controllers\ServiceController::class);
    Route::resource('positions', App\Http\Controllers\PositionController::class);
    Route::resource('notifications', App\Http\Controllers\NotificationController::class);
    Route::resource('notes', App\Http\Controllers\NoteController::class);
    
    // Routes API pour les notifications
    Route::get('notifications/api/list', [App\Http\Controllers\NotificationController::class, 'getNotifications'])->name('notifications.api.list');
    Route::post('notifications/api/mark-read/{id?}', [App\Http\Controllers\NotificationController::class, 'markAsRead'])->name('notifications.api.markRead');
    Route::delete('notifications/api/delete/{id?}', [App\Http\Controllers\NotificationController::class, 'delete'])->name('notifications.api.delete');
    Route::get('notifications/api/stats', [App\Http\Controllers\NotificationController::class, 'getStats'])->name('notifications.api.stats');
    Route::post('notifications/api/create', [App\Http\Controllers\NotificationController::class, 'createNotification'])->name('notifications.api.create');
    Route::get('historique', [App\Http\Controllers\HistoriqueController::class, 'index'])->name('historique.index');
    Route::get('historique/{id}', [App\Http\Controllers\HistoriqueController::class, 'show'])->name('historique.show');
    Route::post('historique/export', [App\Http\Controllers\HistoriqueController::class, 'export'])->name('historique.export');
    Route::get('historique/stats', [App\Http\Controllers\HistoriqueController::class, 'getStats'])->name('historique.stats');
    Route::post('historique/clear', [App\Http\Controllers\HistoriqueController::class, 'clearOldEntries'])->name('historique.clear');
    Route::get('historique/courrier/{courrierId}', [App\Http\Controllers\HistoriqueController::class, 'getCourrierHistorique'])->name('historique.courrier');
    Route::get('historique/user/{userId}', [App\Http\Controllers\HistoriqueController::class, 'getUserHistorique'])->name('historique.user');
    Route::get('archivage', [App\Http\Controllers\ArchivageController::class, 'index'])->name('archivage.index');
    Route::get('archivage/{id}', [App\Http\Controllers\ArchivageController::class, 'show'])->name('archivage.show');
    Route::post('archivage/{id}/restore', [App\Http\Controllers\ArchivageController::class, 'restore'])->name('archivage.restore');
    Route::delete('archivage/{id}', [App\Http\Controllers\ArchivageController::class, 'destroy'])->name('archivage.destroy');
    Route::post('archivage/export', [App\Http\Controllers\ArchivageController::class, 'export'])->name('archivage.export');
    Route::post('archivage/bulk-action', [App\Http\Controllers\ArchivageController::class, 'bulkAction'])->name('archivage.bulkAction');
    Route::get('archivage/stats', [App\Http\Controllers\ArchivageController::class, 'getStats'])->name('archivage.stats');
    Route::get('dashboard', [App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard.index');
    Route::get('dashboard/stats/status', [App\Http\Controllers\DashboardController::class, 'getCourriersByStatus'])->name('dashboard.stats.status');
    Route::get('dashboard/stats/service', [App\Http\Controllers\DashboardController::class, 'getCourriersByService'])->name('dashboard.stats.service');
    Route::get('dashboard/stats/type', [App\Http\Controllers\DashboardController::class, 'getCourriersByType'])->name('dashboard.stats.type');
    Route::get('roles', [App\Http\Controllers\RoleController::class, 'index'])->name('roles.index');
    Route::get('roles/{role}/permissions', [App\Http\Controllers\RoleController::class, 'editPermissions'])->name('roles.editPermissions');
    Route::put('roles/{role}/permissions', [App\Http\Controllers\RoleController::class, 'updatePermissions'])->name('roles.updatePermissions');
    Route::get('roles/create', [App\Http\Controllers\RoleController::class, 'create'])->name('roles.create');
    Route::post('roles', [App\Http\Controllers\RoleController::class, 'store'])->name('roles.store');
    Route::get('roles/{role}/edit', [App\Http\Controllers\RoleController::class, 'edit'])->name('roles.edit');
    Route::put('roles/{role}', [App\Http\Controllers\RoleController::class, 'update'])->name('roles.update');
    Route::delete('roles/{role}', [App\Http\Controllers\RoleController::class, 'destroy'])->name('roles.destroy');
    Route::get('users/{user}/roles', [App\Http\Controllers\UserController::class, 'editRoles'])->name('users.editRoles');
    Route::put('users/{user}/roles', [App\Http\Controllers\UserController::class, 'updateRoles'])->name('users.updateRoles');
    Route::post('users/export', [App\Http\Controllers\UserController::class, 'export'])->name('users.export');
    Route::post('users/bulk-action', [App\Http\Controllers\UserController::class, 'bulkAction'])->name('users.bulkAction');
    Route::post('users/{user}/change-password', [App\Http\Controllers\UserController::class, 'changePassword'])->name('users.changePassword');
    Route::post('courriers/{courrier}/transition', [App\Http\Controllers\CourrierController::class, 'appliquerTransition'])->name('courriers.transition');
    Route::post('courriers/{courrier}/assign', [App\Http\Controllers\CourrierController::class, 'assign'])->name('courriers.assign');
    Route::post('courriers/{courrier}/assign-service', [App\Http\Controllers\CourrierController::class, 'assignService'])->name('courriers.assignService');
    Route::post('courriers/{courrier}/change-status', [App\Http\Controllers\CourrierController::class, 'changeStatus'])->name('courriers.changeStatus');
    Route::post('courriers/export', [App\Http\Controllers\CourrierController::class, 'export'])->name('courriers.export');
    Route::post('courriers/bulk-action', [App\Http\Controllers\CourrierController::class, 'bulkAction'])->name('courriers.bulkAction');
    
    // Routes pour les délais et biosurveillance
    Route::get('courriers/stats/delais', [App\Http\Controllers\CourrierController::class, 'getDelaisStats'])->name('courriers.delaisStats');

    // Routes pour les positions (déjà définies plus haut avec Route::resource)

    // Routes pour les utilisateurs (sans gestion des rôles multiples)
    Route::resource('users', UserController::class);
    Route::get('users/{user}/positions', [UserController::class, 'editPositions'])->name('users.editPositions');
    Route::put('users/{user}/positions', [UserController::class, 'updatePositions'])->name('users.updatePositions');
    Route::get('users/{user}/permissions', [UserController::class, 'showPermissions'])->name('users.permissions');
    
    // Routes pour la gestion des permissions par position
    Route::get('positions/permissions', [App\Http\Controllers\PositionPermissionController::class, 'index'])->name('positions.permissions.index');
    Route::get('test-permissions', function() {
        return 'Test route fonctionne !';
    })->name('test.permissions');
    
    Route::get('test-dashboard', function() {
        return view('dashboard.test');
    })->name('test.dashboard');
    Route::get('positions/{position}/permissions', [App\Http\Controllers\PositionPermissionController::class, 'show'])->name('positions.permissions.show');
    Route::put('positions/{position}/permissions', [App\Http\Controllers\PositionPermissionController::class, 'update'])->name('positions.permissions.update');
    Route::post('positions/permissions/update-all', [App\Http\Controllers\PositionPermissionController::class, 'updateAll'])->name('positions.permissions.updateAll');
    Route::get('positions/{position}/permissions/json', [App\Http\Controllers\PositionPermissionController::class, 'getPermissions'])->name('positions.permissions.json');
});

Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('login', [AuthController::class, 'login']);
Route::post('logout', [AuthController::class, 'logout'])->name('logout');
Route::get('register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('register', [AuthController::class, 'register']);
Route::get('password/reset', [AuthController::class, 'showPasswordResetForm'])->name('password.request');
Route::post('password/email', [AuthController::class, 'sendPasswordResetLink'])->name('password.email');
Route::get('password/reset/{token}', [AuthController::class, 'showPasswordResetFormWithToken'])->name('password.reset');
Route::post('password/reset', [AuthController::class, 'resetPassword'])->name('password.update');
