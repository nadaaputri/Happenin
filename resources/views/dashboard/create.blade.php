@extends('layouts.dashboardLayout')

@section('title', 'Tambah Event')

@section('content')
<div class="max-w-3xl mx-auto mt-10 bg-white p-8 rounded-lg shadow">
    <h2 class="text-2xl font-bold mb-6">Tambah Event</h2>

    <form action="{{ route('dashboard.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('dashboard._form')

        <div class="mt-6">
            <button type="submit" class="bg-blue-600 text-white px-5 py-2 rounded hover:bg-blue-700">
                Simpan
            </button>
        </div>
    </form>
</div>
@endsection