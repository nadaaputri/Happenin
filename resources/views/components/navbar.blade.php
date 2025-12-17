<header class="bg-white border-b border-gray-200 py-4">
    <div class="container mx-auto flex items-center justify-between">

        <!-- LOGO -->
        <a href="/" class="text-2xl font-bold text-gray-900">e-vent</a>

        <!-- SEARCH FORM -->
        <form class="navbar-search-bar flex items-center gap-3 grow mx-6 bg-gray-100 text-gray-700 px-4 py-2 rounded-lg" action="/events" method="GET">
    
        <button type="submit" class="text-black-300 hover:text-black transition">🔍</button>
    
        <input type="text" name="search" placeholder="Cari Event"class="w-full bg-transparent text-black placeholder-gray-400 focus:outline-none">
    
        <button type="button" class="text-blue-400 hover:text-blue-300 transition">📍</button>
    
        <input type="text" name="location" placeholder="Bandung"class="w-full bg-transparent text-black placeholder-gray-400 focus:outline-none"></form>
    
    

        <!-- NAV MENU -->
        <nav class="flex items-center gap-6 text-sm">
            <a href="{{ route('home') }}#hero-banner" class="hover:text-blue-600">Beranda</a>
            <a href="{{ route('home') }}#about" class="hover:text-blue-600">Tentang Kami</a>
            <a href="{{ route('home') }}#category-menu" class="hover:text-blue-600">Kategori</a>
            <a href="{{ route('home') }}#events-list" class="hover:text-blue-600">Events</a>
            <a href="{{ route('home') }}#help-center" class="hover:text-blue-600">Help</a>
        
            <a href="/login" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Login</a>
        </nav>
        

    </div>
</header>
