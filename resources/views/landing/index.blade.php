@extends('layouts.app')

@section('title', 'Temukan Event Berikutnya')

@section('content')
    <div class="container mx-auto">

        
        
        
        @if(!isset($category)) 
            {{-- 1. HERO SECTION --}}
            @include('components.hero')
    
            {{-- ABOUT SECTION --}}
            @include('components.about')
        @else
            <div class="mt-8"></div>
        @endif
        
        {{-- KATEGORI --}}
        @include('components.category-card', ['categories' => $categories])

        

        {{-- 3. EVENT POPULER --}}
<<<<<<< HEAD
        <section id="events-list" class="mb-12.5">
            <div class="text-center mb-10">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-800">
                    Event Populer <span class="text-indigo-600">di Dekat Anda</span>
                </h2>
                <p class="text-gray-500 mt-2 text-lg">Jangan lewatkan acara-acara menarik terbaru</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($events as $event)
                    @include('components.event-card', ['event' => $event])
                @endforeach
            </div>
=======
        <section id="events-list" class="mb-[50px]">
            
                <div class="text-center mb-10">
                    @if (isset($category))
                        <h2 class="text-3xl md:text-4xl font-bold text-gray-800">
                            Kategori <span class="text-indigo-600 capitalize">{{ $category->nama }}</span>
                        </h2>
                        <p class="text-gray-500 mt-2 text-lg">Menampilkan semua event dalam kategori {{ strtolower($category->nama) }}</p>
                    @else

                        <h2 class="text-3xl md:text-4xl font-bold text-gray-800">
                            Event Populer <span class="text-indigo-600">di Dekat Anda</span>
                        </h2>
                        <p class="text-gray-500 mt-2 text-lg">Jangan lewatkan acara-acara menarik terbaru</p>
                    @endif
                </div>
>>>>>>> afab41b23f11789374137351ee174ecea352339c

            
                <div id="events-container" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @forelse ($events as $event)
                    @include('components.event-card', ['event' => $event])
                    @empty
                    <div class="col-span-full text-center py-12">
                        <div class="bg-gray-100 rounded-xl p-8 inline-block">
                            <span class="text-4xl">😔</span>
                            <p class="text-gray-500 text-lg mt-2">Belum ada event untuk kategori ini.</p>
                            <a href="{{ route('home') }}" class="text-indigo-600 font-semibold mt-2 inline-block hover:underline">Lihat semua event</a>
                        </div>
                        @endforelse 
                    </div>
                    
                    @if (isset($category))
                        <a href="{{ route('home') }}" 
                            class="inline-flex items-center px-5 py-2.5 bg-white border border-gray-300 rounded-lg font-semibold text-gray-700 hover:bg-indigo-50 hover:text-indigo-600 hover:border-indigo-300 transition shadow-sm mt-5">
                            Kembali ke Beranda
                        </a>                
                    @endif
                    
                {{-- Pagination --}}
                <div id="pagination-container" class="mt-6">
                    {{ $events->appends(request()->query())->links() }}
                </div>
                </div>
        </section>


        @include('components.help-center')
    </div>
@endsection