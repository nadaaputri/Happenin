<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\IsAdmin;

//api login
Route::post('/login', [\App\Http\Controllers\LoginController::class, 'login']);

//api logout
Route::middleware('auth:sanctum')->post('/logout', [\App\Http\Controllers\LoginController::class, 'logout']);

//api register
Route::post('/register', [\App\Http\Controllers\RegisterController::class, 'register']);

// route middleware admin
// Route::middleware(['auth:sanctum', IsAdmin::class])->group(function () {
//     // Tambahkan route admin di sini
// });