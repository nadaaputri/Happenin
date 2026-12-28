@php $event ??= null; @endphp

@if ($errors->any())
    <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
        <ul class="list-disc list-inside">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="mb-4">
    <label class="block mb-1 font-medium">Judul</label>
    <input type="text" name="judul" value="{{ old('judul', $event?->judul) }}"
           class="w-full border rounded px-3 py-2 focus:outline-none focus:ring">
</div>

<div class="mb-4">
    <label class="block mb-1 font-medium">Kategori</label>
    <select name="category_id" class="w-full border rounded px-3 py-2">
        <option value="">-- Pilih Kategori --</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}"
                {{ old('category_id', $event?->category_id) == $category->id ? 'selected' : '' }}>
                {{ $category->nama }}
            </option>
        @endforeach
    </select>
</div>

<div class="mb-4">
    <label class="block mb-1 font-medium">Tanggal</label>
    <input type="date" name="tanggal_event"
           value="{{ old('tanggal_event', $event?->tanggal_event ? \Carbon\Carbon::parse($event->tanggal_event)->format('Y-m-d') : '') }}"
           class="w-full border rounded px-3 py-2">
</div>

<div class="mb-4">
    <label class="block mb-1 font-medium">Deskripsi</label>
    <textarea name="deskripsi" rows="4"
              class="w-full border rounded px-3 py-2">{{ old('deskripsi', $event?->deskripsi) }}</textarea>
</div>

<div class="mb-4">
    <label class="block mb-1 font-medium">Lokasi</label>
    <input type="text" name="lokasi" value="{{ old('lokasi', $event?->lokasi) }}"
           class="w-full border rounded px-3 py-2">
</div>

<div class="mb-4">
    <label class="block mb-1 font-medium">Upload Gambar</label>

    @if ($event?->gambar)
        <div class="mb-2">
            <p class="text-sm text-gray-500 mb-1">Gambar Saat Ini:</p>
            <img src="{{ asset('img/' . $event->gambar) }}" alt="Current Image" class="w-32 h-32 object-cover rounded shadow">
        </div>
    @endif

    <input type="file" name="gambar" onchange="previewImage(event)"
        @if ($event) class="mt-2 text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100" @endif>

    @if ($event)
        <p class="text-xs text-gray-500 mt-1">Biarkan kosong jika tidak ingin mengubah gambar.</p>
    @endif
</div>

<img id="preview" class="hidden mt-3 w-48 rounded shadow">

<script>
function previewImage(event) {
    const img = document.getElementById('preview');
    img.src = URL.createObjectURL(event.target.files[0]);
    img.classList.remove('hidden');
}
</script>