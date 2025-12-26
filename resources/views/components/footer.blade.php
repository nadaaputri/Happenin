<footer class="bg-gray-950 text-gray-300 pt-16 pb-8 border-t border-gray-800">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-12 mb-16">
            <!-- Branding -->
            <div class="space-y-6">
                <a href="/" class="flex items-center gap-2 group">
                    <div class="bg-indigo-600 p-1.5 rounded-lg shadow-indigo-500/20 shadow-lg">
                        <img src="{{ asset('img/logo-happenin.png') }}" alt="Happenin Logo" class="h-8 w-auto brightness-0 invert">
                    </div>
                    <span class="text-2xl font-bold tracking-tight text-white">Happenin'</span>
                </a>
                <p class="text-sm leading-relaxed text-gray-400">
                    Platform terbaik untuk menemukan dan membuat event seru di Bandung. Nikmati pengalaman tak terlupakan bersama komunitasmu.
                </p>
                <div class="flex gap-4">
                    <a href="#" class="w-10 h-10 rounded-full bg-gray-900 flex items-center justify-center hover:bg-indigo-600 hover:text-white transition-all duration-300 border border-gray-800 text-gray-400">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/></svg>
                    </a>
                    <a href="#" class="w-10 h-10 rounded-full bg-gray-900 flex items-center justify-center hover:bg-indigo-600 hover:text-white transition-all duration-300 border border-gray-800 text-gray-400">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                    </a>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="lg:pl-8">
                <h4 class="text-white font-bold mb-6">Jelajahi</h4>
                <ul class="space-y-4 text-sm">
                    <li><a href="{{ route('home') }}#hero-banner" class="hover:text-indigo-400 transition-colors">Beranda</a></li>
                    <li><a href="{{ route('home') }}#about" class="hover:text-indigo-400 transition-colors">Tentang Kami</a></li>
                    <li><a href="{{ route('home') }}#category-menu" class="hover:text-indigo-400 transition-colors">Kategori Event</a></li>
                    <li><a href="{{ route('home') }}#events-list" class="hover:text-indigo-400 transition-colors">Daftar Event</a></li>
                </ul>
            </div>

            <!-- Contact -->
            <div>
                <h4 class="text-white font-bold mb-6">Pusat Bantuan</h4>
                <ul class="space-y-4 text-sm">
                    <li class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        <span>support@happenin.com</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.129a11.042 11.042 0 005.516 5.516l1.129-2.257a1 1 0 011.21-.502l4.493 1.498A1 1 0 0121 16.72V20a2 2 0 01-2 2h-1C9.716 22 2 14.284 2 5V4a1 1 0 011-1z"/>
                        </svg>
                        <span>089762111111</span>
                    </li>

                </ul>
                <div class="mt-8">
                    <p class="text-xs text-gray-500">
                        Jl. Setiabudhi, Bandung, Jawa Barat
                    </p>
                </div>
            </div>
        </div>

        <div class="pt-8 border-t border-gray-900 text-center text-xs font-medium text-gray-500">
            <p>© 2025 Happenin' Project. All rights reserved.</p>
        </div>
    </div>
</footer>

