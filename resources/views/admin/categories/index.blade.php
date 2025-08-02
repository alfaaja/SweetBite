@extends('layouts.app')

@section('title', 'Kelola Kategori')

@section('content')
<div class="max-w-4xl mx-auto py-12">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-pink-600">Kategori</h1>
        <a href="{{ route('admin.categories.create') }}" class="bg-pink-600 text-white px-4 py-2 rounded hover:bg-pink-700">
            + Tambah Kategori
        </a>
    </div>

    @if(session('success'))
        <div class="mb-4 text-green-600">{{ session('success') }}</div>
    @endif

    <div class="bg-white rounded shadow p-6">
        @if($categories->isEmpty())
            <p class="text-gray-500">Belum ada kategori.</p>
        @else
            <table class="w-full table-auto border-collapse">
                <thead>
                    <tr class="text-left border-b">
                        <th class="pb-2">Nama</th>
                        <th class="pb-2">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($categories as $category)
                    <tr class="border-b">
                        <td class="py-2">{{ $category->name }}</td>
                        <td class="py-2">
                            <a href="{{ route('admin.categories.edit', $category) }}" class="text-blue-600 hover:underline">Edit</a> |
                            <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="inline">
                                @csrf @method('DELETE')
                                <button onclick="return confirm('Yakin?')" class="text-red-600 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>
@endsection