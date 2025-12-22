@extends('layouts.dashboardLayout')

@section('title', 'Tambah Event')

@section('content')
<div class="max-w-3xl mx-auto mt-10 bg-white p-8 rounded-lg shadow">

    <h2 class="text-2xl font-bold mb-6">Tambah Event</h2>

    {{-- ERROR VALIDASI --}}
    @if ($errors->any())
        <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('dashboard.store') }}"
          method="POST"
          enctype="multipart/form-data">
        @csrf

        {{-- JUDUL --}}
        <div class="mb-4">
            <label class="block mb-1 font-medium">Judul</label>
            <input type="text"
                   name="judul"
                   value="{{ old('judul') }}"
                   class="w-full border rounded px-3 py-2 focus:outline-none focus:ring">
        </div>

        {{-- KATEGORI --}}
        <div class="mb-4">
            <label class="block mb-1 font-medium">Kategori</label>
            <select name="category_id"
                    class="w-full border rounded px-3 py-2">
                <option value="">-- Pilih Kategori --</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}"
                        {{ old('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->nama }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- TANGGAL --}}
        <div class="mb-4">
            <label class="block mb-1 font-medium">Tanggal</label>
            <input type="date"
                   name="tanggal_event"
                   value="{{ old('tanggal_event') }}"
                   class="w-full border rounded px-3 py-2">
        </div>

        {{-- DESKRIPSI --}}
        <div class="mb-4">
            <label class="block mb-1 font-medium">Deskripsi</label>
            <textarea name="deskripsi"
                      rows="4"
                      class="w-full border rounded px-3 py-2">{{ old('deskripsi') }}</textarea>
        </div>

        {{-- LOKASI --}}
        <div class="mb-4">
            <label class="block mb-1 font-medium">Lokasi</label>
            <input type="text"
                   name="lokasi"
                   value="{{ old('lokasi') }}"
                   class="w-full border rounded px-3 py-2">
        </div>

        {{-- GAMBAR --}}
        <div class="mb-4">
            <label class="block mb-1 font-medium">Upload Gambar</label>
            <input type="file"
                   name="gambar"
                   onchange="previewImage(event)">
        </div>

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
