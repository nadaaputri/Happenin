@extends('layouts.app')

@section('title', 'Edit Event')

@section('content')
<div class="max-w-3xl mx-auto mt-10 bg-white p-8 rounded-lg shadow">

    <h2 class="text-2xl font-bold mb-6">Edit Event</h2>

    <form>

        <div class="mb-4">
            <label class="block mb-1 font-medium">Judul</label>
            <input type="text"
                   value="Konser Indie Night"
                   class="w-full border rounded px-3 py-2">
        </div>

        <div class="mb-4">
            <label class="block mb-1 font-medium">Kategori</label>
            <select class="w-full border rounded px-3 py-2">
                <option selected>Music</option>
                <option>Art</option>
            </select>
        </div>

        <div class="mb-4">
            <label class="block mb-1 font-medium">Tanggal</label>
            <input type="date"
                   value="2025-01-20"
                   class="w-full border rounded px-3 py-2">
        </div>

        <div class="mb-4">
            <label class="block mb-1 font-medium">Deskripsi</label>
            <textarea class="w-full border rounded px-3 py-2">Event musik indie</textarea>
        </div>

        <div class="mb-4">
            <label class="block mb-1 font-medium">Lokasi</label>
            <input type="text"
                   value="Bandung"
                   class="w-full border rounded px-3 py-2">
        </div>

        <button class="bg-green-600 text-white px-5 py-2 rounded hover:bg-green-700">
            Update
        </button>
    </form>
</div>
@endsection
