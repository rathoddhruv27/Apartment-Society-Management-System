<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BuildingController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RolePermissionController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VisitorController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AgentController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Redirect root to dashboard or login
Route::get('/', function () {
    return auth()->check() ? redirect()->route('dashboard') : redirect()->route('login');
});

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::post('/switch-role', [AuthController::class, 'switchRole'])->name('switch-role');

    // User Profile Routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');

    // AI Assistant module
    Route::prefix('ai')->name('ai.')->group(function () {
        // The assistant is exposed through the floating ASMS widget, not as a separate page.
        Route::get('/', fn () => redirect()->route('dashboard'))->name('agent');
        Route::get('/conversation/{id}', fn () => redirect()->route('dashboard'))->name('conversation');
        Route::post('/ask', [AgentController::class, 'ask'])->name('ask');
        Route::post('/stop', [AgentController::class, 'stop'])->name('stop');
        Route::get('/history', [AgentController::class, 'history'])->name('history');
        Route::get('/history/prompts', [AgentController::class, 'prompts'])->name('prompts');
        Route::patch('/history/{id}', [AgentController::class, 'renameHistory'])->name('history.rename');
        Route::delete('/history/{id}', [AgentController::class, 'deleteHistory'])->name('history.delete');
    });

    // Role-aware Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Master Admin Only: Roles & Permissions Matrix
    Route::middleware('role:master-admin')->group(function () {
        Route::get('/roles', [RolePermissionController::class, 'index'])->name('roles.index');
        Route::post('/roles/{role}/permissions', [RolePermissionController::class, 'updatePermissions'])->name('roles.permissions.update');
    });

    // Admin & Master Admin: User Management & Society Config
    Route::middleware('role:master-admin,admin')->group(function () {
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

        Route::get('/buildings', [BuildingController::class, 'index'])->name('buildings.index');
        Route::post('/buildings', [BuildingController::class, 'store'])->name('buildings.store');
        Route::put('/buildings/{building}', [BuildingController::class, 'update'])->name('buildings.update');
        Route::delete('/buildings/{building}', [BuildingController::class, 'destroy'])->name('buildings.destroy');
    });

    // Visitor Desk (Security Guard, Admin, Master Admin & Resident Invites)
    Route::middleware('permission:view-visitors,view-own-visitors')->group(function () {
        Route::get('/visitors', [VisitorController::class, 'index'])->name('visitors.index');
        Route::post('/visitors', [VisitorController::class, 'store'])->name('visitors.store');
    });

    Route::middleware('permission:checkin-visitors,manage-visitors')->group(function () {
        Route::put('/visitors/{visitor}/status', [VisitorController::class, 'updateStatus'])->name('visitors.status.update');
    });

    // Complaints Module
    Route::middleware('permission:view-complaints,view-own-complaints')->group(function () {
        Route::get('/complaints', [ComplaintController::class, 'index'])->name('complaints.index');
        Route::post('/complaints', [ComplaintController::class, 'store'])->name('complaints.store');
    });

    Route::middleware('permission:manage-complaints')->group(function () {
        Route::put('/complaints/{complaint}', [ComplaintController::class, 'update'])->name('complaints.update');
    });
});
