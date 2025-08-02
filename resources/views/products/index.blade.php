@extends('layouts.app')

@section('title', 'Katalog Produk')

@section('content')
<div class="bg-gradient-to-r from-pink-500 to-orange-500 py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl lg:text-5xl font-bold text-white mb-4">
            Katalog Produk 🍰
        </h1>
        <p class="text-xl text-pink-100 max-w-2xl mx-auto">
            Temukan kue impian Anda dari koleksi lengkap kami
        </p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <!-- Search & Filter -->
    <div class="bg-white rounded-2xl shadow-lg p-6 mb-8" x-data="{ showFilters: false }">
        <form method="GET" action="{{ route('products.index') }}" class="space-y-4">
            <div class="flex flex-col lg:flex-row gap-4">
                <div class="flex-1 relative">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kue favorit Anda..." class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-full focus:outline-none focus:ring-2 focus:ring-pink-500 focus:border-transparent">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                </div>
                <div class="flex gap-4">
                    <button type="submit" class="bg-gradient-to-r from-pink-500 to-orange-500 text-white px-8 py-3 rounded-full hover:from-pink-600 hover:to-orange-600 transition-all">
                        Cari
                    </button>
                    <button type="button" @click="showFilters = !showFilters" class="border border-gray-300 text-gray-700 px-6 py-3 rounded-full hover:bg-gray-50 transition-all flex items-center space-x-2">
                        <span>Filter</span>
                        <svg class="w-4 h-4" :class="{'rotate-180': showFilters}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Filter Detail -->
            <div x-show="showFilters" x-transition class="grid grid-cols-1 md:grid-cols-3 gap-4 pt-4 border-t border-gray-200">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Kategori</label>
                    <select name="category" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-pink-500">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Urutkan</label>
                    <select name="sort" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-pink-500">
                        <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Terbaru</option>
                        <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>Nama A-Z</option>
                        <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Harga Terendah</option>
                        <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Harga Tertinggi</option>
                    </select>
                </div>
                <div class="flex items-end">
                    <a href="{{ route('products.index') }}" class="w-full text-center border border-gray-300 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-50 transition-all">
                        Reset Filter
                    </a>
                </div>
            </div>
        </form>
    </div>

    <!-- Info -->
    <div class="flex flex-col sm:flex-row justify-between items-center mb-8">
        <div class="text-gray-600 mb-4 sm:mb-0">
            Menampilkan {{ $products->firstItem() ?? 0 }}-{{ $products->lastItem() ?? 0 }} dari {{ $products->total() }} produk
            @if(request('search'))
                untuk "<strong>{{ request('search') }}</strong>"
            @endif
        </div>
        <div class="text-sm text-gray-500">
            <span>{{ $products->perPage() }} per halaman</span>
        </div>
    </div>

    <!-- Grid -->
    @if($products->count() > 0)
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        @foreach($products as $product)
        <div class="group" data-aos="fade-up">
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-xl transition-all transform hover:-translate-y-2">
                <div class="relative overflow-hidden">
                    @if($product->image_path)
                        <img src="{{ Storage::url($product->image_path) }}" alt="{{ $product->name }}" class="w-full h-48 object-cover group-hover:scale-110 transition-transform duration-500">
                    @else
                        <div class="w-full h-48 bg-gradient-to-br from-pink-200 to-orange-200 flex items-center justify-center">
                            <span class="text-4xl">🍰</span>
                        </div>
                    @endif
                    <div class="absolute top-3 right-3">
                        <span class="bg-pink-500 text-white px-2 py-1 rounded-full text-xs font-medium">
                            {{ $product->category->name }}
                        </span>
                    </div>
                    @if(!$product->is_available)
                        <div class="absolute inset-0 bg-black bg-opacity-50 flex items-center justify-center">
                            <span class="bg-red-500 text-white px-3 py-1 rounded-full text-sm font-medium">
                                Tidak Tersedia
                            </span>
                        </div>
                    @endif
                </div>
                <div class="p-4">
                    <h3 class="font-bold text-lg text-gray-800 mb-2 group-hover:text-pink-600 transition-colors line-clamp-1">
                        {{ $product->name }}
                    </h3>
                    <p class="text-gray-600 text-sm mb-3 line-clamp-2">
                        {{ Str::limit($product->description, 80) }}
                    </p>
                    <div class="flex items-center justify-between">
                        <div class="text-xl font-bold text-pink-600">
                            {{ $product->formatted_price }}
                        </div>
                        <a href="{{ route('products.show', $product) }}" class="bg-gradient-to-r from-pink-500 to-orange-500 text-white px-4 py-2 rounded-full text-sm hover:from-pink-600 hover:to-orange-600 transition-all transform hover:scale-105">
                            Detail
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    <div class="mt-12">
        {{ $products->appends(request()->query())->links('pagination::tailwind') }}
    </div>
    @else
    <div class="text-center py-16">
        <div class="text-6xl mb-4">🔍</div>
        <h3 class="text-2xl font-bold text-gray-800 mb-2">Produk Tidak Ditemukan</h3>
        <p class="text-gray-600 mb-6">
            @if(request('search'))
                Maaf, tidak ada produk yang cocok dengan pencarian "{{ request('search') }}".
            @else
                Belum ada produk dalam kategori ini.
            @endif
        </p>
        <a href="{{ route('products.index') }}" class="bg-gradient-to-r from-pink-500 to-orange-500 text-white px-6 py-3 rounded-full hover:from-pink-600 hover:to-orange-600 transition-all">
            Lihat Semua Produk
        </a>
    </div>
    @endif
</div>
@endsection