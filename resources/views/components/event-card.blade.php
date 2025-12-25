<div class="event-card bg-white rounded-lg shadow-md overflow-hidden flex flex-col h-full hover:shadow-xl transition-shadow duration-300">
    
    {{-- Gambar Event --}}
    <div class="relative h-48 bg-gray-200 overflow-hidden group">
        @if($event->gambar)
            <img src="{{ asset('img/' . $event->gambar) }}" 
                 alt="{{ $event->judul }}" 
                 class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
        @else
            <div class="w-full h-full flex items-center justify-center bg-gray-100 text-gray-400">
                <span class="text-4xl">🖼️</span>
            </div>
        @endif
        
        {{-- Badge Kategori --}}
        @if($event->category)
            <span class="absolute top-3 right-3 bg-white/90 backdrop-blur-sm text-blue-800 text-xs font-bold px-2.5 py-1 rounded shadow-sm">
                {{ $event->category->nama }}
            </span>
        @endif
    </div>
    
    <div class="p-5 flex flex-col flex-grow">
        {{-- Tanggal --}}
        <div class="text-sm font-bold text-orange-600 mb-1 uppercase tracking-wide">
            {{ \Carbon\Carbon::parse($event->tanggal_event)->translatedFormat('d F Y') }}
        </div>

        {{-- Status Hari --}}
        <div class="mb-2">
            @if ($event->is_holiday)
                <span class="text-xs px-2 py-1 rounded bg-red-100 text-red-600 font-semibold">
                    Hari Libur
                </span>
            @else
                <span class="text-xs px-2 py-1 rounded bg-green-100 text-green-600 font-semibold">
                    Hari Kerja
                </span>
            @endif
        </div>
        
        {{-- Judul --}}
        <h4 class="text-lg font-bold text-gray-900 mb-2 line-clamp-2 leading-tight min-h-[3rem]">
            {{ $event->judul }}
        </h4>
        
        {{-- Lokasi --}}
        <p class="text-sm text-gray-500 mb-4 flex items-center">
            <span class="mr-1.5 grayscale">📍</span> 
            <span class="truncate">{{ $event->lokasi }}</span>
        </p>

        {{-- Deskripsi Singkat (Optional) --}}
        <p class="text-sm text-gray-600 line-clamp-3 mb-4 flex-grow">
            {{ Str::limit($event->deskripsi, 100) }}
        </p>
        
        {{-- Tombol --}}
        <div class="mt-auto pt-4 border-t border-gray-100">
            <a href="{{ route('events.show', $event->id) }}" 
               class="block w-full text-center bg-transparent border border-blue-600 text-blue-600 font-semibold py-2 px-4 rounded hover:bg-blue-600 hover:text-white transition-all duration-300">
                Lihat Detail
            </a>
        </div>
    </div>
</div>
