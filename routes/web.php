<?php

use App\Http\Controllers\Admin\AdminPatientController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AdminVisitController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\User\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Landing Page
Route::get('/', function () {
    return view('welcome');
});

// ===============================
// AUTH
// ===============================
Route::get('login', [AuthController::class, 'login'])->name('login');
Route::post('login-proses', [AuthController::class, 'loginProses'])->name('loginProses');
Route::get('logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// ===============================
// Protected Routes (auth)
// ===============================
Route::middleware(['auth'])->group(function () {

    // Dashboard redirect berdasarkan role
    Route::get('dashboard', [DashboardController::class, 'redirectBasedOnRole'])->name('dashboard');

    // -------------------------------
    // Admin Routes (role_id = 1)
    // -------------------------------
    Route::middleware(['role:1'])->prefix('admin')->name('admin.')->group(function () {

        // Admin Dashboard
        Route::get('dashboard', [DashboardController::class, 'admin'])->name('dashboard');

        Route::resource('users', AdminUserController::class);

        Route::resource('patients', AdminPatientController::class);
        // Tambahan: Increment visit count
        Route::post('patients/{patient}/increment-visit', [AdminPatientController::class, 'incrementVisit'])
        ->name('patients.incrementVisit');

        Route::resource('visits', AdminVisitController::class);
    });

    // -------------------------------
    // User Routes (role_id = 2)
    // -------------------------------
    Route::middleware(['role:2'])->prefix('user')->name('user.')->group(function () {

        // User Dashboard
        Route::get('dashboard', [DashboardController::class, 'user'])->name('dashboard');

        // Users CRUD khusus User (hanya index, create, store, show)
        Route::resource('users', UserController::class)->only(['index','create','store','show']);
    });
});

require __DIR__.'/auth.php';