<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// ──────────────────────────────────────────────
// Public Routes
// ──────────────────────────────────────────────

Route::get('/', function () {
    return view('landing/welcome');
});

// ──────────────────────────────────────────────
// Authenticated User Routes (siswa / guru)
// ──────────────────────────────────────────────

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ──────────────────────────────────────────────
// Admin Authentication Routes (no middleware)
// ──────────────────────────────────────────────

Route::prefix('admin')->name('admin.')->group(function () {

    // Guest-only admin routes
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AdminAuthController::class, 'login'])->name('login.post');
    });

    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

    // ──────────────────────────────────────────
    // Protected Admin Routes (auth + admin role)
    // ──────────────────────────────────────────
    Route::middleware(['auth', 'admin'])->group(function () {

        // Dashboard
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        // User Management
        Route::get('/users', [UserManagementController::class, 'index'])->name('users.index');
        Route::patch('/users/{user}/role', [UserManagementController::class, 'updateRole'])->name('users.updateRole');

        // Placeholder pages
        Route::get('/settings', function () {
            return view('Admin.placeholder', ['page' => 'School Settings']);
        })->name('settings');

        Route::get('/reports', function () {
            return view('Admin.placeholder', ['page' => 'Reports']);
        })->name('reports');
    });
});

// ──────────────────────────────────────────────
// Breeze Auth Routes
// ──────────────────────────────────────────────

require __DIR__.'/auth.php';
