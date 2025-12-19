@extends('layouts.app')

@section('title', 'Temukan Event Berikutnya')

@section('content')
    <div class="container mx-auto">

        {{-- 1. HERO SECTION --}}
        @include('components.hero')

        {{-- ABOUT SECTION --}}
        @include('components.about')

        @include('components.category-card', ['categories' => $categories])

        {{-- 3. EVENT POPULER --}}
        <section id="events-list" class="mb-[50px]">
            <h2 class="text-[1.8rem] mb-[25px] text-(--text-dark)">
                Event Populer di Dekat Anda
            </h2>

            @php
                $popularEvents = [
                    ['name' => 'Konser Malam Tahun Baru', 'id' => 1, 'date' => 'Sab, 31 Des • 21:00 WIB', 'price' => 'Rp 100.000'],
                    ['name' => 'Workshop Coding Intensif', 'id' => 2, 'date' => 'Min, 1 Jan • 10:00 WIB', 'price' => 'Gratis'],
                    ['name' => 'Pameran Foto Vintage', 'id' => 3, 'date' => 'Sel, 3 Jan • 14:00 WIB', 'price' => 'Rp 50.000'],
                    ['name' => 'Pameran Foto Vintage', 'id' => 3, 'date' => 'Sel, 3 Jan • 14:00 WIB', 'price' => 'Rp 50.000'],
                    ['name' => 'Pameran Foto Vintage', 'id' => 3, 'date' => 'Sel, 3 Jan • 14:00 WIB', 'price' => 'Rp 50.000'],
                    ['name' => 'Pameran Foto Vintage', 'id' => 3, 'date' => 'Sel, 3 Jan • 14:00 WIB', 'price' => 'Rp 50.000'],
                    ['name' => 'Pameran Foto Vintage', 'id' => 3, 'date' => 'Sel, 3 Jan • 14:00 WIB', 'price' => 'Rp 50.000'],
                    ['name' => 'Pameran Foto Vintage', 'id' => 3, 'date' => 'Sel, 3 Jan • 14:00 WIB', 'price' => 'Rp 50.000'],

                  

                ];
            @endphp

            <div class="event-grid">
                @foreach ($popularEvents as $event)
                    @include('components.event-card', ['event' => $event])
                @endforeach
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
