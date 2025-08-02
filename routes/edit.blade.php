@extends('layouts.app')

@section('title', 'Edit Profil')

@section('content')
<div class="max-w-2xl mx-auto py-12">
    <h1 class="text-2xl font-bold text-pink-600 mb-6">Edit Profil</h1>

    @if (session('status'))
        <div class="mb-4 text-green-600">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('profile.update') }}" class="space-y-6">
        @csrf
        @method('PATCH')

        <div>
            <label class="block font-medium text-gray-700">Nama</label>
            <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}" 
                   class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:ring focus:border-pink-500">
            @error('name') <div class="text-red-500 text-sm mt-1">{{ $message }}</div> @enderror
        </div>

        <div>
            <label class="block font-medium text-gray-700">Email</label>
            <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" 
                   class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:ring focus:border-pink-500">
            @error('email') <div class="text-red-500 text-sm mt-1">{{ $message }}</div> @enderror
        </div>

        <div class="flex justify-end">
            <button type="submit" class="bg-pink-600 text-white px-6 py-2 rounded hover:bg-pink-700">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection