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
        <a href="/dashboard/create"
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
@forelse ($events as $event)
<tr class="border-t">
    <td class="p-3">{{ $event->judul }}</td>
    <td class="p-3 text-center">{{ $event->category->name }}</td>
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
    <td colspan="5" class="p-3 text-center text-gray-500">
        Belum ada event
    </td>
</tr>
@endforelse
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
