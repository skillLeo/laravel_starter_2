<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\PermissionController;

Auth::routes();

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::middleware(['permission:manage users'])->group(function () {
        Route::resource('users', UserController::class);
    });

    Route::middleware(['permission:manage roles'])->group(function () {
        Route::resource('roles', RoleController::class);
    });

    Route::middleware(['permission:manage permissions'])->group(function () {
        Route::resource('permissions', PermissionController::class)->only(['index','create','store','destroy']);
    });

});

Route::get('/', fn() => redirect()->route('login'));