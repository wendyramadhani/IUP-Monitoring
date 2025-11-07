<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RekapDataController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\UserController;

// Public routes (accessible to guests only)
Route::middleware('guest')->group(function () {
    Route::get('/', function () {
        return view('index');
    });
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login.show');
    Route::post('/login', [AuthController::class, 'login'])->name('login');
});

// Protected routes (accessible to authenticated users only)
Route::middleware('auth')->group(function () {
    // Dashboard route - show dashboard page
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/rekap', [RekapDataController::class, 'index'])->name('rekap');
    Route::get('/rekap/{id}/view', [RekapDataController::class, 'show'])->name('rekap.view');
    Route::get('/rekap/{id}/edit', [RekapDataController::class, 'edit'])->name('rekap.edit');

    // Super Admin only routes
    Route::middleware('super_admin')->group(function () {
        Route::resource('users', UserController::class)->except(['show']);
    });

    Route::get('/profile', function () {
        return '<h1>testing authenticated users</h1><p>Welcome, ' . Auth::user()->name . '!</p><a href="/rekap">Back to Rekap</a>';
    })->name('profile');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
