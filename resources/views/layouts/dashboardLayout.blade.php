<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
<title>Happenin | @yield('title', 'Dashboard')</title>
    
    <link rel="icon" type="image/png" href="{{ asset('img/logo-happenin.png') }}">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    @yield('styles') 
</head>
<body class="min-h-screen flex flex-col">
    <nav class="fixed top-0 left-0 w-full bg-indigo-950 text-white shadow-md z-50 lg:h-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-2 lg:py-0 h-full flex flex-wrap items-center justify-center lg:justify-between gap-2">
            
                <div class="flex items-center gap-2">
                    <img src="{{ asset('img/logo-happenin.png') }}" alt="Logo" class="h-8">
                    <h1 class="text-xl font-bold tracking-wider">Happenin' Dashboard</h1>
                </div>

                <div class="flex items-center gap-1 lg:gap-4">
                    <a href="{{ route('dashboard.index') }}"
                        class="flex items-center min-h-11 lg:min-h-0 whitespace-nowrap px-2 lg:px-3 py-2 rounded-md text-xs lg:text-sm font-medium transition duration-150 ease-in-out
                        {{ request()->routeIs('dashboard.index') ? 'bg-indigo-800 text-white' : 'text-indigo-200 hover:text-white hover:bg-indigo-900' }}">
                        Dashboard
                    </a>
                    <a href="{{ route('home') }}"
                        class="flex items-center min-h-11 lg:min-h-0 whitespace-nowrap px-2 lg:px-3 py-2 rounded-md text-xs lg:text-sm font-medium transition duration-150 ease-in-out
                        {{ request()->routeIs('home') ? 'bg-indigo-800 text-white' : 'text-indigo-200 hover:text-white hover:bg-indigo-900' }}">
                        Landing page
                    </a>
                    <a href="{{ route('dashboard.users.index') }}"
                        class="flex items-center min-h-11 lg:min-h-0 whitespace-nowrap px-2 lg:px-3 py-2 rounded-md text-xs lg:text-sm font-medium transition duration-150 ease-in-out
                        {{ request()->routeIs('dashboard.users.index') ? 'bg-indigo-800 text-white' : 'text-indigo-200 hover:text-white hover:bg-indigo-900' }}">
                        Kelola User
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="flex items-center min-h-11 lg:min-h-0 px-2 lg:px-4 py-2 rounded-md bg-red-600 hover:bg-red-700 text-white text-xs lg:text-sm font-medium transition duration-150 shadow-sm">
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </nav>

    <main class="pt-28 lg:pt-20 grow">
        @yield('content')
    </main>

    <footer class="footer bg-indigo-950 text-white p-4  mt-7 w-full">
        <div class="container" style="text-align: center;">
            <p>&copy; 2025 Happenin' Project. All rights reserved.</p>
        </div>
    </footer>

    @yield('scripts')   

</body>
</html>
