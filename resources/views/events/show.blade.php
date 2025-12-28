@extends('layouts.app')

@section('title', $event->judul)

@section('content')
    <div class="container mx-auto px-4 pt-10 pb-24">

        {{-- TOMBOL KEMBALI --}}
        <div class="mb-6">
            <a href="{{ route('home') }}" class="inline-flex items-center text-gray-600 hover:text-indigo-600 transition">
                <svg class="w-3.5 h-3.5 mr-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                 Kembali ke Daftar Event
            </a>
        </div>

        <div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-100">
            <div class="grid grid-cols-1 lg:grid-cols-3">

                {{-- 1. GAMBAR --}}
                <div class="lg:col-span-1 bg-gray-100 relative h-64 lg:h-auto">
                    @if($event->gambar)
                        <img src="{{ asset('img/' . $event->gambar) }}" 
                             alt="{{ $event->judul }}" 
                             class="w-full h-full object-cover absolute inset-0">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-gray-400">
                            <span class="text-4xl">No Image</span>
                        </div>
                    @endif

                    {{-- KATEGORI --}}
                    @if($event->category)
                        <span class="absolute top-4 left-4 bg-white/90 backdrop-blur text-indigo-700 text-xs font-bold px-3 py-1 rounded-full shadow-sm">
                            {{ $event->category->nama }}
                        </span>
                    @endif
                </div>

                {{-- 2. INFO DETAIL --}}
                <div class="lg:col-span-2 p-8 flex flex-col">
                    
                    {{-- JUDUL --}}
                    <h1 class="text-2xl md:text-3xl font-bold text-gray-900 mb-6">
                        {{ $event->judul }}
                    </h1>

                    <div class="flex flex-col sm:flex-row gap-4 mb-8 pb-8 border-b border-gray-100">
                        {{-- TANGGAL --}}
                        <div class="flex items-start">
                            <div>
                                <p class="text-xs text-gray-500 font-bold uppercase">🗓️ Tanggal </p>
                                <p class="text-gray-900 font-medium">
                                    {{ \Carbon\Carbon::parse($event->tanggal_event)->translatedFormat('l, d F Y') }}
                                </p>
                            </div>
                        </div>

                        {{-- LOKASI --}}
                        <div class="flex items-start">
                            <div>
                                <p class="text-xs text-gray-500 font-bold uppercase">📌 Lokasi</p>
                                <p class="text-gray-900 font-medium">
                                    {{ $event->lokasi }}
                                </p>
                            </div>
                        </div>

                        {{-- STATUS HARI --}}
                        <div class="flex items-start">
                            <div>
                                <p class="text-xs text-gray-500 font-bold uppercase">🔖 Status Info</p>
                                <div class="mt-1">
                                    @if ($event->is_holiday)
                                        <span class="inline-flex items-center text-xs px-2 py-1 rounded bg-red-100 text-red-600 font-semibold border border-red-200">
                                            Hari Libur
                                        </span>
                                    @else
                                        <span class="inline-flex items-center text-xs px-2 py-1 rounded bg-green-100 text-green-600 font-semibold border border-green-200">
                                            Hari Kerja
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- DESKRIPSI --}}
                    <div>
                        <h3 class="text-xl font-bold text-gray-950 mb-1">Deskripsi</h3>
                        <div class="text-gray-600 leading-relaxed whitespace-pre-line">
                            {{ $event->deskripsi }}
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>
@endsection