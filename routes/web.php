<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\EkstrakulikulerController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/coba', function () {
    return view('welcome');
});
Route::get('/', [EkstrakulikulerController::class, 'index'])->name('home');
Route::get('/ekstrakulikuler/{id}', [EkstrakulikulerController::class, 'show'])->name('ekskul.show');

// Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Admin Routes
    Route::middleware(['admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::resource('ekstrakulikuler', EkstrakulikulerController::class)->except(['index', 'show']);
    });
});