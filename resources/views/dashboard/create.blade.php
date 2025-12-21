@extends('layouts.app')

@section('title', 'Tambah Event')

@section('content')
<div class="max-w-3xl mx-auto mt-10 bg-white p-8 rounded-lg shadow">

    <h2 class="text-2xl font-bold mb-6">Tambah Event</h2>

    {{-- FLASH MESSAGE --}}
    @if(session('error'))
        <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
            {{ session('error') }}
        </div>
    @endif

    <form>

        {{-- JUDUL --}}
        <div class="mb-4">
            <label class="block mb-1 font-medium">Judul</label>
            <input type="text"
                   class="w-full border rounded px-3 py-2 focus:outline-none focus:ring">
        </div>

        {{-- KATEGORI --}}
        <div class="mb-4">
            <label class="block mb-1 font-medium">Kategori</label>
            <select class="w-full border rounded px-3 py-2">
                <option>Music</option>
                <option>Art</option>
                <option>Nightlife</option>
                <option>Gaming</option> 
                <option>Culinary</option>
            </select>
        </div>

        {{-- TANGGAL --}}
        <div class="mb-4">
            <label class="block mb-1 font-medium">Tanggal</label>
            <input type="date"
                   class="w-full border rounded px-3 py-2">
        </div>

        <div class="mb-4">
            <label class="block mb-1 font-medium">Deskripsi</label>
            <textarea rows="4"
                      class="w-full border rounded px-3 py-2"></textarea>
        </div>

        <div class="mb-4">
            <label class="block mb-1 font-medium">Lokasi</label>
            <input type="text"
                   class="w-full border rounded px-3 py-2">
        </div>

        {{-- UPLOAD GAMBAR --}}
        <div class="mb-4">
            <label class="block mb-1 font-medium">Upload Gambar</label>
            <input type="file"
                   onchange="previewImage(event)">
        </div>

        {{-- PREVIEW --}}
        <img id="preview"
             class="hidden mt-3 w-48 rounded shadow">

        <div class="mt-6">
            <button type="submit"
                    class="bg-blue-600 text-white px-5 py-2 rounded hover:bg-blue-700">
                Simpan
            </button>
        </div>

    </form>
</div>

<script>
function previewImage(event) {
    const img = document.getElementById('preview');
    img.src = URL.createObjectURL(event.target.files[0]);
    img.classList.remove('hidden');
}
</script>
@endsection
