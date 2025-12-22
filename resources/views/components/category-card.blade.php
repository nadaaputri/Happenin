<section id="category-menu" class="mt-16 mb-20">
    <div class="text-center mb-10">
        <h2 class="text-3xl md:text-4xl font-bold text-gray-800">
            Jelajahi <span class="text-indigo-600">Kategori</span> Event
        </h2>
        <p class="text-gray-500 mt-2 text-lg">Temukan aktivitas seru sesuai minatmu</p>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-6 gap-6">

        @foreach ($categories as $category)
            <a href="{{ route('events.byCategory', $category->slug) }}"
               class="group cursor-pointer">

                <div class="bg-white/20 backdrop-blur-md border border-white/30 
                            rounded-2xl p-5 flex flex-col items-center shadow-md 
                            group-hover:bg-white group-hover:shadow-lg transition ease-out duration-300">

                    <div class="w-14 h-14 flex items-center justify-center rounded-full 
                                text-white text-3xl mb-3 shadow-md 
                                group-hover:scale-105 transition"
                         style="background: linear-gradient(to bottom right, {{ $category->warna }});">
                        
                        {!! $category->ikon !!}
                    </div>

                    <p class="text-sm font-semibold text-gray-800 
                              group-hover:text-blue-600">
                        {{ $category->nama }}
                    </p>
                </div>

            </a>
        @endforeach

    </div>
</section>
