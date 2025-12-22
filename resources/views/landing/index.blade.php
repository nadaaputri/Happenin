@extends('layouts.app')

@section('title', 'Temukan Event Berikutnya')

@section('content')
    <div class="container mx-auto">

        {{-- 1. HERO SECTION --}}
        @include('components.hero')

        {{-- ABOUT SECTION --}}
        @include('components.about')

        {{-- KATEGORI --}}
        @include('components.category-card', ['categories' => $categories])

        {{-- 3. EVENT POPULER --}}
        <section id="events-list" class="mb-[50px]">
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

            {{-- Pagination --}}
            <div class="mt-6">
                {{ $events->links() }}
            </div>
        </section>

        {{-- 4. HELP CENTER --}}
        <section 
            id="help-center" 
            class="mt-[50px] p-5 text-center bg-[#f0f0f0]"
        >
            <h2>Pusat Bantuan (Help Center)</h2>
            <p>Bagian ini akan menjadi link bantuan di halaman yang sama.</p>
        </section>

    </div>
@endsection