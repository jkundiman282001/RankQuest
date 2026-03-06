<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SimpleAuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminController;

Route::get('/', function () {
    return view('welcome');
});

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/register', [SimpleAuthController::class, 'register'])->name('register');
    Route::post('/register', [SimpleAuthController::class, 'storeUser']);
    
    Route::get('/login', [SimpleAuthController::class, 'login'])->name('login');
    Route::post('/login', [SimpleAuthController::class, 'authenticate']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [SimpleAuthController::class, 'logout'])->name('logout');
    
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [DashboardController::class, 'profile'])->name('profile');
    Route::post('/profile/photo', [DashboardController::class, 'updateProfilePhoto'])->name('profile.photo.update');
    Route::get('/subjects/{subject}', [DashboardController::class, 'showSubject'])->name('subjects.show');
    Route::post('/modules/{module}/complete', [DashboardController::class, 'completeModule'])->name('modules.complete');
});

// Admin Routes (Publicly Accessible)
Route::get('/admin', [AdminController::class, 'index'])->name('admin.dashboard');
Route::post('/admin/ranks', [AdminController::class, 'storeRank'])->name('admin.ranks.store');
Route::post('/admin/subjects', [AdminController::class, 'storeSubject'])->name('admin.subjects.store');
Route::post('/admin/modules', [AdminController::class, 'storeModule'])->name('admin.modules.store');
