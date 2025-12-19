<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\User\EventController;
use App\Http\Controllers\Admin\EventController as AdminEventController;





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
Route::middleware(['auth', 'isAdmin'])->group(function () {
    Route::get('/dashboard', function () {
        $events = App\Models\Event::with('category')->latest()->paginate(10);
        return view('dashboard', compact('events'));
    })->name('dashboard');

    // Route export PDF
    Route::get('/dashboard/export-pdf', [App\Http\Controllers\Admin\DashboardController::class, 'exportPDF'])
        ->name('dashboard.export-pdf');
});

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




