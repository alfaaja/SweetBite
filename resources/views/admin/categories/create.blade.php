@extends('layouts.app')

@section('title', 'Tambah Kategori')

@section('content')
<div class="max-w-lg mx-auto py-12">
    <h1 class="text-2xl font-bold text-pink-600 mb-6">Tambah Kategori</h1>

    <form action="{{ route('admin.categories.store') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label for="name" class="block font-medium text-gray-700">Nama Kategori</label>
            <input type="text" name="name" id="name" class="w-full border border-gray-300 rounded px-4 py-2" required>
        </div>
        <button type="submit" class="bg-pink-600 text-white px-6 py-2 rounded hover:bg-pink-700">Simpan</button>
    </form>
</div>
@endsection