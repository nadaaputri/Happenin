<header class="bg-white border-b border-gray-200 py-4 fixed w-full top-0 z-50">
    <div class="container mx-auto flex items-center justify-between">

        <!-- LOGO -->
        <a href="/" class="text-2xl font-bold text-gray-900">Happenin</a>

        <!-- SEARCH FORM -->
        <form class="navbar-search-bar flex items-center gap-3 grow mx-6 bg-gray-100 text-gray-700 px-4 py-2 rounded-lg" action="/events" method="GET" onsubmit="return false;">
    
        <button type="submit" class="text-black-300 hover:text-black transition">🔍</button>
    
        <input type="text" id="search-input" name="search" placeholder="Cari Event"class="w-full bg-transparent text-black placeholder-gray-400 focus:outline-none">
    
       </form>
    
    

        <!-- NAV MENU -->
        <nav class="flex items-center gap-6 text-sm">
            <a href="{{ route('home') }}#hero-banner" class="hover:text-blue-600">Beranda</a>
            <a href="{{ route('home') }}#about" class="hover:text-blue-600">Tentang Kami</a>
            <a href="{{ route('home') }}#category-menu" class="hover:text-blue-600">Kategori</a>
            <a href="{{ route('home') }}#events-list" class="hover:text-blue-600">Events</a>
            <a href="{{ route('home') }}#help-center" class="hover:text-blue-600">Help</a>
        
           <!-- <a href="/login" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Login</a> -->
            @guest
                <a href="{{ route('login') }}"
                class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                    Login
                </a>
            @endguest

            @auth
                <div class="relative" x-data="{ open: false }">
                    <!-- AVATAR -->
                    <button @click="open = !open"
                        class="flex items-center gap-2 focus:outline-none">
                        <img
                            src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->nama) }}"
                            class="w-9 h-9 rounded-full border"
                        >
                    </button>


                    <!-- DROPDOWN -->
                    <div x-show="open"
                    @click.outside="open = false"
                    x-transition
                    class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg z-50">

                        <div class="px-4 py-3 border-b">
                            <p class="text-sm font-semibold">{{ auth()->user()->nama }}</p>
                            <p class="text-xs text-gray-500">{{ auth()->user()->email }}</p>
                        </div>

                        @if(auth()->user()->role === 'admin')
                            <a href="/dashboard"
                            class="block px-4 py-2 text-sm hover:bg-gray-100">
                                Dashboard
                            </a>
                        @endif

                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit"
                                    class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-100">
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            @endauth
        </nav>
    </div>
</header>