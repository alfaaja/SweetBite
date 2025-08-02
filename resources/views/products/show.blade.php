@extends('layouts.app')

@section('title', $product->name)

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <!-- Breadcrumb -->
    <nav class="mb-8" aria-label="Breadcrumb">
        <ol class="flex items-center space-x-2 text-sm text-gray-500">
            <li><a href="{{ route('home') }}" class="hover:text-pink-600">Beranda</a></li>
            <li><span>/</span></li>
            <li><a href="{{ route('products.index') }}" class="hover:text-pink-600">Produk</a></li>
            <li><span>/</span></li>
            <li class="text-gray-800 font-medium">{{ $product->name }}</li>
        </ol>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
        <!-- Gambar -->
        <div data-aos="fade-right">
            <div class="overflow-hidden rounded-2xl shadow-lg relative">
                @if($product->image_path)
                    <img src="{{ Storage::url($product->image_path) }}" alt="{{ $product->name }}" class="w-full h-96 lg:h-[500px] object-cover">
                @else
                    <div class="w-full h-96 bg-gradient-to-br from-pink-200 to-orange-200 flex items-center justify-center">
                        <span class="text-6xl">🍰</span>
                    </div>
                @endif
                @if(!$product->is_available)
                    <div class="absolute inset-0 bg-black bg-opacity-50 flex items-center justify-center">
                        <span class="bg-red-500 text-white px-4 py-2 rounded-full font-medium">Tidak Tersedia</span>
                    </div>
                @endif
            </div>
        </div>

        <!-- Detail -->
        <div class="space-y-6" data-aos="fade-left">
            <div class="flex items-center space-x-2 mb-2">
                <span class="bg-pink-100 text-pink-600 px-3 py-1 rounded-full text-sm font-medium">{{ $product->category->name }}</span>
                @if($product->is_available)
                    <span class="bg-green-100 text-green-600 px-3 py-1 rounded-full text-sm font-medium">Tersedia</span>
                @endif
            </div>
            <h1 class="text-3xl font-bold text-gray-800">{{ $product->name }}</h1>
            <div class="text-4xl font-bold text-pink-600">{{ $product->formatted_price }}</div>
            <div class="text-gray-600 leading-relaxed">{{ $product->description }}</div>

            <div class="flex flex-col sm:flex-row gap-4 mt-6">
                <a href="https://wa.me/6281234567890?text=Halo, saya tertarik dengan {{ $product->name }} ({{ $product->formatted_price }})" target="_blank" class="flex-1 bg-green-500 text-white text-center px-6 py-4 rounded-full font-semibold hover:bg-green-600 transition-all transform hover:scale-105">
                    📱 Pesan via WhatsApp
                </a>
                <button onclick="navigator.clipboard.writeText(window.location.href).then(() => alert('Link berhasil disalin!'))" class="flex-1 border border-gray-300 text-gray-700 px-6 py-4 rounded-full font-semibold hover:bg-gray-50 transition-all">
                    🔗 Bagikan
                </button>
            </div>

            <div class="bg-pink-50 border border-pink-200 rounded-lg p-4 mt-4">
                <div class="flex items-start space-x-3">
                    <div class="text-pink-500 text-xl">💡</div>
                    <div>
                        <h4 class="font-semibold text-pink-800 mb-1">Info Pemesanan</h4>
                        <p class="text-pink-700 text-sm">Untuk pemesanan custom atau dalam jumlah besar, silakan hubungi kami untuk konsultasi lebih lanjut.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if($relatedProducts->count() > 0)
    <section class="mt-16">
        <h2 class="text-2xl lg:text-3xl font-bold text-gray-800 mb-8 text-center">Produk Serupa</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($relatedProducts as $related)
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-xl transition transform hover:-translate-y-2">
                <div class="relative">
                    @if($related->image_path)
                        <img src="{{ Storage::url($related->image_path) }}" alt="{{ $related->name }}" class="w-full h-48 object-cover">
                    @else
                        <div class="w-full h-48 bg-gradient-to-br from-pink-200 to-orange-200 flex items-center justify-center">
                            <span class="text-4xl">🍰</span>
                        </div>
                    @endif
                </div>
                <div class="p-4">
                    <h3 class="font-bold text-lg text-gray-800 mb-2 line-clamp-1">{{ $related->name }}</h3>
                    <div class="text-xl font-bold text-pink-600 mb-3">{{ $related->formatted_price }}</div>
                    <a href="{{ route('products.show', $related) }}" class="block w-full text-center bg-gradient-to-r from-pink-500 to-orange-500 text-white py-2 rounded-full hover:from-pink-600 hover:to-orange-600 transition">
                        Lihat Detail
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </section>
    @endif
</div>
@endsection
