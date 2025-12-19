@extends('layouts.app')

@section('title', 'Register')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-100 px-4">

    <div class="w-full max-w-md bg-white rounded-2xl shadow-lg p-8">
        <h2 class="text-3xl font-bold text-center mb-6">
            Daftar Akun
        </h2> 

        {{-- ALERT --}}
        @include('components.auth-alert')

        <form method="POST" action="{{ route('register.post') }}" class="space-y-5">
            @csrf

            {{-- NAMA --}}
            <div>
                <label class="block mb-1 text-gray-700">Nama</label>
                <input type="text"
                       placeholder="Nama lengkap"
                       name="nama"
                       class="w-full rounded-xl border px-4 py-3 focus:ring-2 focus:ring-indigo-500 outline-none">
            </div>

            {{-- EMAIL --}}
            <div>
                <label class="block mb-1 text-gray-700">Email</label>
                <input type="email"
                       placeholder="email@example.com"
                       name="email"
                       class="w-full rounded-xl border px-4 py-3 focus:ring-2 focus:ring-indigo-500 outline-none">
            </div>

            {{-- PASSWORD --}}
            <div>
                <label class="block mb-1 text-gray-700">Password</label>
                <input type="password"
                       placeholder="••••••••"
                       name="password"
                       class="w-full rounded-xl border px-4 py-3 focus:ring-2 focus:ring-indigo-500 outline-none">
            </div>

            {{-- CONFIRM PASSWORD --}}
            <div>
                <label class="block mb-1 text-gray-700">Confirm Password</label>
                <input type="password"
                       placeholder="••••••••"
                       name="password_confirmation"
                       class="w-full rounded-xl border px-4 py-3 focus:ring-2 focus:ring-indigo-500 outline-none">
            </div>

            {{-- BUTTON --}}
            <button type="submit"
                    class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-3 rounded-xl text-lg transition">
                Daftar
            </button>

            {{-- LINK --}}
            <p class="text-center text-gray-600">
                Sudah punya akun?
                <a href="/login" class="text-indigo-600 hover:underline">
                    Login
                </a>
            </p>
        </form>
    </div>

</div>
@endsection
