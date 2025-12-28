<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\User\EventController;
use App\Http\Controllers\Admin\EventController as AdminEventController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\Admin\UserRoleController;


// Route lainnya (Create Event)
Route::view('/events/create', 'events.create');


Route::get('/', function () {
    return view('landing.index');
})->name('home');


// Route bagian CRUD 
Route::view('/events', 'events.index');
Route::view('/events/create', 'events.create');
Route::view('/events/1/edit', 'events.edit');


//mengembalikan view login dan register
Route::get('/login', [LoginController::class, 'showLoginForm'])
    ->name('login');

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])
    ->name('register');

//mengembalikan post login dan register
Route::post('/login', [App\Http\Controllers\Auth\LoginController::class, 'login'])->name('login.post');
Route::post('/register', [App\Http\Controllers\Auth\RegisterController::class, 'register'])->name('register.post');
Route::post('/logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout')->middleware('auth');

//mengembalikan view dashboard yg hanya bisa diakses admin
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'isAdmin'])->name('dashboard');

//route untuk public
Route::get('/category/{slug}', [App\Http\Controllers\User\EventController::class, 'byCategory'])->name('events.byCategory');
Route::get('/event/{id}', [App\Http\Controllers\User\EventController::class, 'show']);

//route untuk admin
Route::middleware(['auth', 'isAdmin'])->prefix('dashboard')->group(function () {

    Route::get('/events', [App\Http\Controllers\Admin\EventController::class, 'index']);
    Route::get('/events/download-pdf', [App\Http\Controllers\Admin\EventController::class, 'downloadPdf'])
    ->name('admin.events.download-pdf');
    Route::get('/events/create', [App\Http\Controllers\Admin\EventController::class, 'create']);
    Route::post('/events', [App\Http\Controllers\Admin\EventController::class, 'store']);
    Route::get('/events/{id}/edit', [App\Http\Controllers\Admin\EventController::class, 'edit']);
    Route::put('/events/{id}', [App\Http\Controllers\Admin\EventController::class, 'update']);
    Route::delete('/events/{id}', [App\Http\Controllers\Admin\EventController::class, 'destroy']);
});
// Halaman depan & list event
Route::get('/', [EventController::class, 'index'])->name('home');

// Detail event
Route::get('/event/{id}', [EventController::class, 'show'])->name('events.show');

// route kategori
Route::get('category/{slug}', [EventController::class, 'byCategory'])->name('events.byCategory');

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
    Route::get('/users', [UserRoleController::class, 'index'])->name('users.index');
    // Route untuk update role
    Route::put('/users/{id}/role', [UserRoleController::class, 'updateRole'])->name('users.update-role');
});

// Group request AJAX
Route::prefix('ajax')->group(function () {
    Route::get('/search', [SearchController::class, 'searchPublic'])->name('ajax.search.public');
    Route::middleware(['auth', 'isAdmin'])->prefix('admin')->group(function () {
        Route::get('/search', [SearchController::class, 'searchAdmin'])->name('ajax.search.admin');
    });
});
