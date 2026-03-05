<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SimpleAuthController;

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
    
    Route::get('/dashboard', function () {
        /** @var \App\Models\User $user */
        $user = auth()->user();
        $user->load('ranks', 'completedSubjects');

        $currentRank = $user->ranks->sortByDesc('sequence')->first();
        
        // If user has no rank, assign Nursery (fallback if seeder missed or new user logic changed)
        if (!$currentRank) {
            $nursery = \App\Models\Rank::where('name', 'Nursery')->first();
            if ($nursery) {
                $user->ranks()->attach($nursery->id);
                $currentRank = $nursery;
            }
        }
        
        // Get subjects for current rank
        $subjects = $currentRank ? $currentRank->subjects : collect();
        
        return view('dashboard', compact('user', 'currentRank', 'subjects'));
    })->name('dashboard');
});
