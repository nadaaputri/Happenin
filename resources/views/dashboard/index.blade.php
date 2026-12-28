@extends('layouts.dashboardLayout')

@section('title', 'Daftar Event')

@section('content')
<div class="max-w-6xl mx-auto mt-10">

    @if(session('success'))
        <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">
            {{ session('success') }}
        </div>
    @endif
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h1 class="text-2xl font-bold text-gray-800 mb-2">
            Selamat Datang, {{ Auth::user()->nama }}!
        </h1>
        <p class="text-gray-600">Kelola daftar event dari dashboard admin ini.</p>
    </div>

    <form class="navbar-search-bar flex items-center gap-3 grow mx-6 bg-gray-200 text-gray-700 px-4 py-2 rounded-lg mb-5" action="/events" method="GET" onsubmit="return false;">
    
        <button type="submit" class="text-black-300 hover:text-black transition">🔍</button>
    
        <input type="text" id="dashboard-search-input" name="search" placeholder="Cari Event"class="w-full bg-transparent text-black placeholder-gray-400 focus:outline-none">
    
       </form>

       <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Daftar Event</h1>
    
        <div class="flex items-center gap-3">
            <a href="{{ route('dashboard.events.download-pdf') }}" 
                class="flex items-center gap-2 bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700 transition">
                🖨️ Cetak PDF
            </a>
    
            <a href="/dashboard/create"
               class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">
                + Tambah Event
            </a>
        </div>
    </div>
    

    <div class="bg-white shadow rounded-lg overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-3 text-left">Gambar</th>
                    <th class="p-3 text-left">Judul</th>
                    <th class="p-3 text-center">Deskripsi</th>
                    <th class="p-3 text-center">Kategori</th>
                    <th class="p-3 text-center">Tanggal</th>
                    <th class="p-3 text-center">Lokasi</th>
                    <th class="p-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody id="dashboard-table-body">
                @forelse ($events as $event)
                <tr class="border-t">
                    <td class="p-3">
                        @if($event->gambar)
                            <img src="{{ asset('img/' . $event->gambar) }}" alt="{{ $event->judul }}" class="w-24 h-24 object-cover">
                        @else
                            <span class="text-gray-400">No Image</span>
                        @endif
                    </td>
                    <td class="p-3">{{ $event->judul }}</td>
                    <td class="p-3 text-center max-w-xs">
                        <p class="line-clamp-3 text-gray-600">
                            {{ $event->deskripsi }}
                        </p>
                    </td>
                    <td class="p-3 text-center">{{ $event->category->nama }}</td>
                    <td class="p-3 text-center">{{ $event->tanggal_event }}</td>
                    <td class="p-3 text-center">{{ $event->lokasi }}</td>
                    <td class="p-3 text-center space-x-2">

                        <a href="{{ route('dashboard.edit', $event->id) }}"
                        class="text-blue-600 hover:underline">
                        Edit
                        </a>

                        <form action="{{ route('dashboard.destroy', $event->id) }}"
                            method="POST"
                            class="inline">
                            @csrf
                            @method('DELETE')

                            <button onclick="return confirm('Yakin ingin menghapus?')"
                                    class="text-red-600 hover:underline">
                                Delete
                            </button>
                        </form>

                    </td>
                </tr>
                @empty
                <tr class="border-t">
                    <td colspan="7" class="p-3 text-center text-gray-500">
                        Belum ada event
                    </td>
                </tr>
                @endforelse
            </tbody>

        </table>
    </div>

    <div class="mt-6">
        {{ $events->links() }}
    </div>
</div>

<script>
function confirmDelete() {
    if (confirm('Yakin ingin menghapus?')) {
        alert('Form delete dikirim (dummy)');
    }
}
</script>
@endsection
