<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Happenin'</title>
    <link rel="icon" type="image/png" href="{{ asset('img/logo-happenin.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen w-full flex items-center justify-center p-4">

    <div class="bg-white p-6 md:p-8 rounded-xl shadow-xl w-full max-w-md my-8">
        
        <div class="text-center mb-6">
            <img src="{{ asset('img/logo-happenin.png') }}" alt="Happenin Logo" class="h-12 mx-auto mb-2">
            <p class="text-gray-500 mt-2">Buat akun baru sekarang</p>
        </div>

        <x-auth-alert />

        <form method="POST" action="{{ route('register.post') }}" class="space-y-4">
            @csrf

            <div>
                <label for="nama" class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                <input type="text" name="nama" id="nama" 
                    class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors"
                    placeholder="Nama Lengkap" required value="{{ old('nama') }}">
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                <input type="email" name="email" id="email" 
                    class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors"
                    placeholder="nama@email.com" required value="{{ old('email') }}">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                    <input type="password" name="password" id="password" 
                        class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors"
                        placeholder="••••••••" required>
                </div>
                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">Confirm</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" 
                        class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors"
                        placeholder="••••••••" required>
                </div>
            </div>

            <button type="submit" 
                class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2.5 px-4 rounded-lg transition duration-200 shadow-md transform hover:scale-[1.02] mt-2">
                Daftar
            </button>
            
            <div class="text-center mt-4">
                <p class="text-sm text-gray-600">
                    Sudah punya akun? <a href="{{ route('login') }}" class="text-indigo-600 hover:underline">Login disini</a>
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
