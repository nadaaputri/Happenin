<?php

use Illuminate\Support\Facades\Route;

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

