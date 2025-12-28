<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\User\EventController;
use App\Http\Controllers\Admin\EventController as AdminEventController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\Admin\UserRoleController;

// Public Routes

// Halaman depan
Route::get('/', [EventController::class, 'index'])->name('home');
// Detail & Kategori Event
Route::get('/event/{id}', [EventController::class, 'show'])->name('events.show');
Route::get('/category/{slug}', [EventController::class, 'byCategory'])->name('events.byCategory');
// Route View Statis (Jika masih diperlukan)
Route::view('/events', 'events.index');
Route::view('/events/create', 'events.create');
Route::view('/events/1/edit', 'events.edit');


// Authentication Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register'])->name('register.post');

Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// Admin Routes
Route::middleware(['auth', 'isAdmin'])
    ->prefix('dashboard')
    ->name('dashboard.')
    ->group(function () {
        
        // Dashboard Home / Index
        Route::get('/', [AdminEventController::class, 'index'])->name('index');
        
        // CRUD Event
        Route::get('/create', [AdminEventController::class, 'create'])->name('create');
        Route::post('/', [AdminEventController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [AdminEventController::class, 'edit'])->name('edit');
        Route::put('/{id}', [AdminEventController::class, 'update'])->name('update');
        Route::delete('/{id}', [AdminEventController::class, 'destroy'])->name('destroy');
        
        // Fitur Tambahan Admin
        Route::get('/events/download-pdf', [AdminEventController::class, 'downloadPdf'])
            ->name('events.download-pdf'); // Mengikuti struktur name dashboard.
        
        // Manajemen User
        Route::get('/users', [UserRoleController::class, 'index'])->name('users.index');
        Route::put('/users/{id}/role', [UserRoleController::class, 'updateRole'])->name('users.update-role');
});

// AJAX Routes

Route::prefix('ajax')->group(function () {
    Route::get('/search', [SearchController::class, 'searchPublic'])->name('ajax.search.public');
    
    Route::middleware(['auth', 'isAdmin'])->prefix('admin')->group(function () {
        Route::get('/search', [SearchController::class, 'searchAdmin'])->name('ajax.search.admin');
    });
});