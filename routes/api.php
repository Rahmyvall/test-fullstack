<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Admin\AdminUserController as AdminApiUserController;
use App\Http\Controllers\Api\User\UserController as UserApiUserController;

// ===========================
// Admin API (role_id = 1)
// ===========================
Route::middleware(['auth:sanctum', 'role:1'])->prefix('admin')->group(function () {
    Route::get('users', [AdminApiUserController::class, 'index']);        // List all users
    Route::post('users', [AdminApiUserController::class, 'store']);       // Create user
    Route::get('users/{user}', [AdminApiUserController::class, 'show']);  // Show single user
    Route::put('users/{user}', [AdminApiUserController::class, 'update']); // Update user
    Route::delete('users/{user}', [AdminApiUserController::class, 'destroy']); // Delete user
});

// ===========================
// User API (role_id = 2) - hanya profile sendiri
// ===========================
Route::middleware(['auth:sanctum', 'role:2'])->prefix('user')->group(function () {
    Route::get('profile', [UserApiUserController::class, 'show']);        // Profile
    Route::put('profile', [UserApiUserController::class, 'update']);      // Update profile
});