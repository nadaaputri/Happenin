@extends('layouts.app')

@section('title', 'Daftar Event')

@section('content')
<div class="max-w-6xl mx-auto mt-10">

    @if(session('success'))
        <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">
            {{ session('success') }}
        </div>
    @endif

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Daftar Event</h1>
        <a href="/events/create"
           class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            + Tambah Event
        </a>
    </div>

    <div class="bg-white shadow rounded-lg overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-3 text-left">Judul</th>
                    <th class="p-3">Kategori</th>
                    <th class="p-3">Tanggal</th>
                    <th class="p-3">Lokasi</th>
                    <th class="p-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>

                {{-- CONTOH DATA (DUMMY) --}}
                <tr class="border-t">
                    <td class="p-3">Konser Indie Night</td>
                    <td class="p-3 text-center">Music</td>
                    <td class="p-3 text-center">20 Jan 2025</td>
                    <td class="p-3 text-center">Bandung</td>
                    <td class="p-3 text-center space-x-2">
                        <a href="/events/1/edit"
                           class="text-blue-600 hover:underline">
                           Edit
                        </a>

                        <button
                          onclick="confirmDelete()"
                          class="text-red-600 hover:underline">
                          Delete
                        </button>
                    </td>
                </tr>

            </tbody>
        </table>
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
