<?php

use App\Http\Controllers\Api\AuthController;
//use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    // public endpoints
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);

    // protected customer routes
    Route::middleware(['auth:sanctum', 'role:customer'])->group(function () {
        Route::get('customer/profile', [AuthController::class, 'profile']);
        Route::patch('customer/profile', [AuthController::class, 'updateProfile']);
        Route::post('logout', [AuthController::class, 'logout']);

        // account delete request
        Route::post('customer/delete-request', [\App\Http\Controllers\Api\CustomerController::class, 'requestDeletion']);
    });

    // customer CRUD via admin and self
    Route::get('customers', [\App\Http\Controllers\Api\CustomerController::class, 'index'])
        ->middleware(['auth:sanctum','role:admin']);
    Route::post('customers', [\App\Http\Controllers\Api\CustomerController::class, 'store'])
        ->middleware(['auth:sanctum','role:admin']);
    Route::get('customers/{id}', [\App\Http\Controllers\Api\CustomerController::class, 'show'])
        ->middleware(['auth:sanctum','role:admin,customer']);
    Route::put('customers/{id}', [\App\Http\Controllers\Api\CustomerController::class, 'update'])
        ->middleware(['auth:sanctum','role:admin,customer']);
    Route::delete('customers/{id}', [\App\Http\Controllers\Api\CustomerController::class, 'destroy'])
        ->middleware(['auth:sanctum','role:admin']);

    // admin-only actions
    Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
        Route::get('admin/delete-requests', [\App\Http\Controllers\Api\AdminController::class, 'listDeleteRequests']);
        Route::post('admin/delete-requests/{id}/approve', [\App\Http\Controllers\Api\AdminController::class, 'approveDelete']);
        Route::post('admin/delete-requests/{id}/reject', [\App\Http\Controllers\Api\AdminController::class, 'rejectDelete']);

        // user management CRUD
        Route::get('admin/users', [\App\Http\Controllers\Api\AdminController::class, 'listUsers']);
        Route::post('admin/users', [\App\Http\Controllers\Api\AdminController::class, 'createUser']);
        Route::get('admin/users/{id}', [\App\Http\Controllers\Api\AdminController::class, 'showUser']);
        Route::put('admin/users/{id}', [\App\Http\Controllers\Api\AdminController::class, 'updateUser']);
        Route::patch('admin/users/{id}', [\App\Http\Controllers\Api\AdminController::class, 'updateUser']);
        Route::delete('admin/users/{id}', [\App\Http\Controllers\Api\AdminController::class, 'deleteUser']);
    });
});
