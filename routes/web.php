<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\User\EventController;
use App\Http\Controllers\Admin\EventController as AdminEventController;

// Halaman depan & list event
Route::get('/', [EventController::class, 'index'])->name('home');

// Detail event
Route::get('/event/{id}', [EventController::class, 'show'])->name('events.show');

// route kategori
Route::get('/category/{slug}', [EventController::class, 'byCategory'])->name('events.byCategory');

// Auth 
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register'])->name('register.post');

Route::post('/logout', [LoginController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');

// Group admin dashboard
Route::middleware(['auth', 'isAdmin'])
    ->prefix('dashboard')
    ->name('dashboard.')
    ->group(function () {
        Route::get('/', [AdminEventController::class, 'index'])->name('index');
        Route::get('/create', [AdminEventController::class, 'create'])->name('create');
        Route::post('/', [AdminEventController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [AdminEventController::class, 'edit'])->name('edit');
        Route::put('/{id}', [AdminEventController::class, 'update'])->name('update');
        Route::delete('/{id}', [AdminEventController::class, 'destroy'])->name('destroy');
});
