<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\User\EventController;
use App\Http\Controllers\Admin\EventController as AdminEventController;


// routes/web.php

// Route untuk Halaman Awal/Landing Page
Route::view('/', 'landing.index');


// Route lainnya (Create Event)
Route::view('/events/create', 'events.create');


Route::get('/', function () {
    return view('landing.index');
})->name('home');

// Route bagian AUTH
Route::view('/login', 'auth.login');
Route::view('/register', 'auth.register');


// Route bagian CRUD 
Route::view('/events', 'events.index');
Route::view('/events/create', 'events.create');
Route::view('/events/1/edit', 'events.edit');


//mengembalikan view login dan register
Route::get('/login', function () {
    return view('login');
})->name('login');

Route::get('/register', function () {
    return view('register');
})->name('register');

//mengembalikan post login dan register
Route::post('/login', [App\Http\Controllers\Auth\LoginController::class, 'login'])->name('login.post');

Route::post('/register', [App\Http\Controllers\Auth\RegisterController::class, 'register'])->name('register.post');

Route::get('/logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout')->middleware('auth');

//mengembalikan view dashboard yg hanya bisa diakses admin
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'isAdmin'])->name('dashboard');

//route untuk public
Route::get('/category/{slug}', [App\Http\Controllers\User\EventController::class, 'byCategory']);
Route::get('/event/{id}', [App\Http\Controllers\User\EventController::class, 'show']);

//route untuk admin
Route::middleware(['auth', 'isAdmin'])->prefix('dashboard')->group(function () {

    Route::get('/events', [App\Http\Controllers\Admin\EventController::class, 'index']);
    Route::get('/events/create', [App\Http\Controllers\Admin\EventController::class, 'create']);
    Route::post('/events', [App\Http\Controllers\Admin\EventController::class, 'store']);
    Route::get('/events/{id}/edit', [App\Http\Controllers\Admin\EventController::class, 'edit']);
    Route::put('/events/{id}', [App\Http\Controllers\Admin\EventController::class, 'update']);
    Route::delete('/events/{id}', [App\Http\Controllers\Admin\EventController::class, 'destroy']);

});




