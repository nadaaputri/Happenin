<<<<<<< HEAD
@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-100 px-4">

    <div class="w-full max-w-md bg-white rounded-2xl shadow-lg p-8">
        <h2 class="text-3xl font-bold text-center mb-6">
            Happenin 
        </h2>

        {{-- Pemanggil Alert --}}
        @include('components.auth-alert')
=======
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Happenin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 h-screen w-screen overflow-hidden flex items-center justify-center">

    <div class="bg-white p-8 rounded-xl shadow-xl w-full max-w-md">
        
        <div class="text-center mb-6">
            <h1 class="text-3xl font-bold text-indigo-700">Happenin</h1>
            <p class="text-gray-500 mt-2">Selamat datang kembali!</p>
        </div>

        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                <span class="block sm:inline">{{ session('error') }}</span>
            </div>
        @endif
>>>>>>> afab41b23f11789374137351ee174ecea352339c

        <form method="POST" action="{{ route('login.post') }}" class="space-y-5">
            @csrf
            
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input type="email" name="email" id="email" 
                    class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors"
                    placeholder="nama@email.com" required>
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <input type="password" name="password" id="password" 
                    class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors"
                    placeholder="••••••••" required>
            </div>

            <button type="submit" 
                class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2.5 px-4 rounded-lg transition duration-200 shadow-md">
                Login
            </button>
            
            <div class="text-center mt-4">
                <p class="text-sm text-gray-600">
                    Belum punya akun? <a href="{{ route('register') }}" class="text-indigo-600 hover:underline">Daftar disini</a>
                </p>
                <div class="mt-2">
                    <a href="{{ route('home') }}" class="text-xs text-gray-500 hover:text-indigo-500">
                        &larr; Kembali ke Beranda
                    </a>
                </div>
            </div>
        </form>
    </div>

</body>
</html>
