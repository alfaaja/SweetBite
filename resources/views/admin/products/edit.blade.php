@extends('layouts.app')

@section('title', 'Edit Produk')

@section('content')
<div class="max-w-3xl mx-auto py-12 px-4">
    <h1 class="text-2xl font-bold text-pink-600 mb-6">Edit Produk</h1>

    <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <div>
            <label for="name" class="block font-medium text-gray-700">Nama Produk</label>
            <input type="text" name="name" id="name" value="{{ $product->name }}" required
                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-pink-500 focus:border-pink-500">
        </div>

        <div>
            <label for="description" class="block font-medium text-gray-700">Deskripsi</label>
            <textarea name="description" id="description" rows="4" required
                      class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-pink-500 focus:border-pink-500">{{ $product->description }}</textarea>
        </div>

        <div>
            <label for="price" class="block font-medium text-gray-700">Harga (dalam rupiah)</label>
            <input type="number" name="price" id="price" value="{{ $product->price }}" required
                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-pink-500 focus:border-pink-500">
        </div>

        <div>
            <label for="category_id" class="block font-medium text-gray-700">Kategori</label>
            <select name="category_id" id="category_id" required
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-pink-500 focus:border-pink-500">
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="image" class="block font-medium text-gray-700">Gambar Produk</label>
            <input type="file" name="image" id="image"
                   class="mt-1 block w-full text-sm text-gray-500">
            @if($product->image_path)
                <img src="{{ Storage::url($product->image_path) }}" class="h-24 mt-2 rounded-md">
            @endif
        </div>

        <div>
            <label for="is_available" class="inline-flex items-center">
                <input type="checkbox" name="is_available" id="is_available" value="1" {{ $product->is_available ? 'checked' : '' }}
                       class="form-checkbox text-pink-600">
                <span class="ml-2 text-gray-700">Tersedia</span>
            </label>
        </div>

        <div class="flex justify-end">
            <button type="submit"
                    class="bg-pink-600 hover:bg-pink-700 text-white font-semibold px-6 py-2 rounded-md shadow">
                Update
            </button>
        </div>
    </form>
</div>
@endsection
