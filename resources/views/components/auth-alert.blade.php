{{-- SUCCESS ALERT --}}
@if (session('success'))
    <div class="mb-4 rounded-xl bg-green-100 border border-green-300 px-4 py-3 text-green-700">
        {{ session('success') }}
    </div>
@endif

{{-- ERROR ALERT --}}
@if (session('error'))
    <div class="mb-4 rounded-xl bg-red-100 border border-red-300 px-4 py-3 text-red-700">
        {{ session('error') }}
    </div>
@endif

{{-- Validasi untuk Error --}}
@if ($errors->any())
    <div class="mb-4 rounded-xl bg-red-100 border border-red-300 px-4 py-3 text-red-700">
        <ul class="list-disc pl-5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
