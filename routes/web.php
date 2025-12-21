<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\User\EventController;
use App\Http\Controllers\Admin\EventController as AdminEventController;


// Route Homepage (Landing Page)
Route::get('/', [EventController::class, 'landing'])->name('home');

//mengembalikan view login dan register
Route::get('/login', [LoginController::class, 'showLoginForm'])
    ->name('login');

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])
    ->name('register');

//mengembalikan post login dan register
Route::post('/login', [App\Http\Controllers\Auth\LoginController::class, 'login'])->name('login.post');
Route::post('/register', [App\Http\Controllers\Auth\RegisterController::class, 'register'])->name('register.post');
Route::post('/logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout')->middleware('auth');

//route untuk public
Route::get('/category/{slug}', [EventController::class, 'byCategory'])
    ->name('events.byCategory');
Route::get('/event/{id}', [App\Http\Controllers\User\EventController::class, 'show']);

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





