@extends('layouts.dashboardLayout')

@section('title', 'Edit Event')

@section('content')
<div class="max-w-3xl mx-auto mt-10 bg-white p-8 rounded-lg shadow">
    <h2 class="text-2xl font-bold mb-6">Edit Event</h2>

    <form action="{{ route('dashboard.update', $event->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('dashboard._form')

        <div class="mt-6">
            <a href="{{ route('dashboard.index') }}" class="text-gray-600 mr-4 hover:underline">Batal</a>
            <button type="submit" class="bg-green-600 text-white px-5 py-2 rounded hover:bg-green-700">
                Update
            </button>
        </div>
    </form>
</div>
@endsection