<header x-data="{ mobileMenu: false }" class="bg-white border-b border-gray-200 fixed w-full top-0 z-50 shadow-sm">
    <div class="container mx-auto px-4 flex items-center justify-between h-16">
        
        <!-- 1. LOGO -->
        <a href="/" class="flex items-center gap-2 shrink-0">
            <img src="{{ asset('img/logo-happenin.png') }}" alt="Logo" class="h-9">
            <span class="text-xl font-bold text-indigo-700 hidden sm:block">Happenin'</span>
        </a>

        <!-- 2. SEARCH FORM -->
        <form class="hidden md:flex items-center bg-gray-200 rounded-full px-4 py-1.5 grow max-w-md mx-8 group border border-transparent focus-within:border-indigo-300 focus-within:bg-white transition-all" action="{{ route('home') }}" method="GET">
            <span class="text-gray-400">🔍</span>
            <input type="text" id="search-input" name="search" value="{{ request('search') }}" placeholder="Cari event seru..." class="bg-transparent border-none focus:ring-0 focus:outline-none text-sm w-full ml-2">
        </form>

        <!-- 3. NAV MENU & AUTH -->
        <div class="flex items-center gap-2 sm:gap-4">
            
            <!-- Link Navigasi (Desktop) -->
            <nav class="hidden lg:flex items-center gap-6 mr-4 text-sm font-medium text-gray-600">
                <a href="{{ route('home') }}#hero-banner" class="hover:text-indigo-600 transition">Beranda</a>
                <a href="{{ route('home') }}#about" class="hover:text-indigo-600 transition">Tentang</a>
                <a href="{{ route('home') }}#category-menu" class="hover:text-indigo-600 transition">Kategori</a>
                <a href="{{ route('home') }}#events-list" class="hover:text-indigo-600 transition">Events</a>
            </nav>

            <!-- Tombol Login -->
            @guest
                <a href="{{ route('login') }}" class="px-5 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-full hover:bg-indigo-700 shadow-md transition transform active:scale-95">
                    Login
                </a>
            @endguest

            <!-- HAMBURGER -->
            <button @click="mobileMenu = !mobileMenu"
                class="lg:hidden order-1 p-2 text-gray-600 hover:bg-gray-100 rounded-lg">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path x-show="!mobileMenu" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 6h16M4 12h16M4 18h16"></path>
                    <path x-show="mobileMenu" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>

            <!-- AVATAR -->
            @auth
                <div class="relative order-2 lg:order-none" x-data="{ open: false }">
                    <button @click="open = !open"
                        class="p-1 rounded-full hover:ring-2 hover:ring-indigo-300 transition focus:outline-none">
                        <img
                            src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->nama) }}&background=6366f1&color=fff"
                            class="w-9 h-9 rounded-full"
                            alt="User Avatar">
                    </button>

                    <!-- Dropdown User -->
                    <div x-show="open" @click.outside="open = false" x-transition
                        class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-xl border border-gray-100 py-2 z-50">
                        <div class="px-4 py-2 border-b mb-1">
                            <p class="text-xs text-gray-400">Halo,</p>
                            <p class="text-sm font-bold truncate">{{ auth()->user()->nama }}</p>
                        </div>

                        @if(auth()->user()->role === 'admin')
                            <a href="/dashboard" class="block px-4 py-2 text-sm text-gray-700 hover:bg-indigo-50">
                                Dashboard
                            </a>
                        @endif

                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit"
                                class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            @endauth

        </div>
    </div>

    <!-- MOBILE MENU -->
    <div x-show="mobileMenu" x-transition class="lg:hidden bg-white border-t border-gray-100 px-4 py-4 space-y-3">
        <form class="flex items-center bg-gray-100 rounded-lg px-3 py-2" action="{{ route('home') }}" method="GET">
            <input type="text" id="search-input" name="search" value="{{ request('search') }}" placeholder="Cari event..." class="bg-transparent border-none focus:ring-0 text-sm w-full">
        </form>
        <div class="flex flex-col space-y-2">
            <a href="{{ route('home') }}#hero-banner" @click="mobileMenu = false" class="py-2 text-gray-600 hover:text-indigo-600 font-medium">Beranda</a>
            <a href="{{ route('home') }}#about" @click="mobileMenu = false" class="py-2 text-gray-600 hover:text-indigo-600 font-medium">Tentang Kami</a>
            <a href="{{ route('home') }}#category-menu" @click="mobileMenu = false" class="py-2 text-gray-600 hover:text-indigo-600 font-medium">Kategori</a>
            <a href="{{ route('home') }}#events-list" @click="mobileMenu = false" class="py-2 text-gray-600 hover:text-indigo-600 font-medium">Events</a>
        </div>
    </div>
</header>