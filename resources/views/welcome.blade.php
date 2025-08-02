@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<!-- Hero Section -->
<section class="relative overflow-hidden">
    <div class="bg-gradient-to-r from-pink-500 via-rose-500 to-orange-500">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div class="text-white" data-aos="fade-right">
                    <h1 class="text-4xl lg:text-6xl font-bold mb-6 leading-tight">
                        Selamat Datang di 
                        <span class="text-yellow-200">SweetBite</span> 🧁
                    </h1>
                    <p class="text-xl mb-8 text-orange-100">
                        Temukan koleksi kue terlezat dan terindah untuk setiap momen spesial Anda. 
                        Dari kue ulang tahun hingga wedding cake, kami punya semuanya!
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="{{ route('products.index') }}" 
                           class="bg-white text-pink-600 px-8 py-4 rounded-full font-semibold hover:bg-pink-50 transition-all transform hover:scale-105 ring-1 ring-pink-200 text-center">
                            Jelajahi Produk
                        </a>
                        <a href="#featured" 
                           class="border-2 border-white text-white px-8 py-4 rounded-full font-semibold hover:bg-white hover:text-pink-600 transition-all text-center">
                            Lihat Koleksi
                        </a>
                    </div>
                </div>
                
                <div class="relative" data-aos="fade-left">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-4">
                            <div class="bg-white/20 backdrop-blur-sm rounded-2xl p-6 transform rotate-3 hover:rotate-0 transition-transform">
                                <div class="text-4xl mb-2">🎂</div>
                                <h3 class="font-semibold text-white">Kue Ulang Tahun</h3>
                            </div>
                            <div class="bg-white/20 backdrop-blur-sm rounded-2xl p-6 transform -rotate-2 hover:rotate-0 transition-transform">
                                <div class="text-4xl mb-2">🧁</div>
                                <h3 class="font-semibold text-white">Cupcakes</h3>
                            </div>
                        </div>
                        <div class="space-y-4 mt-8">
                            <div class="bg-white/20 backdrop-blur-sm rounded-2xl p-6 transform -rotate-3 hover:rotate-0 transition-transform">
                                <div class="text-4xl mb-2">🍩</div>
                                <h3 class="font-semibold text-white">Donuts</h3>
                            </div>
                            <div class="bg-white/20 backdrop-blur-sm rounded-2xl p-6 transform rotate-2 hover:rotate-0 transition-transform">
                                <div class="text-4xl mb-2">🍪</div>
                                <h3 class="font-semibold text-white">Kue Kering</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Wave decoration -->
    <div class="absolute bottom-0 left-0 right-0">
        <svg viewBox="0 0 1440 120" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0 120L48 110C96 100 192 80 288 65C384 50 480 40 576 45C672 50 768 70 864 75C960 80 1056 70 1152 65C1248 60 1344 60 1392 60L1440 60V120H1392C1344 120 1248 120 1152 120C1056 120 960 120 864 120C768 120 672 120 576 120C480 120 384 120 288 120C192 120 96 120 48 120H0Z" fill="rgb(254 242 242)"/>
        </svg>
    </div>
</section>

<!-- Stats Section -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
            @foreach([
                ['500+', 'Kue Terjual'],
                ['50+', 'Varian Kue'],
                ['100+', 'Pelanggan Puas'],
                ['5★', 'Rating']
            ] as [$jumlah, $judul])
            <div class="text-center" data-aos="fade-up">
                <div class="text-4xl font-bold text-pink-600 mb-2">{{ $jumlah }}</div>
                <div class="text-rose-700">{{ $judul }}</div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Categories Section -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12" data-aos="fade-up">
            <h2 class="text-3xl lg:text-4xl font-bold text-pink-900 mb-4">
                Kategori Kue Favorit
            </h2>
            <p class="text-xl text-rose-700 max-w-2xl mx-auto">
                Pilih dari berbagai kategori kue yang kami sediakan untuk setiap momen spesial
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($categories as $index => $category)
            <div class="group" data-aos="fade-up" data-aos-delay="{{ ($index + 1) * 100 }}">
                <a href="{{ route('products.index', ['category' => $category->id]) }}" 
                   class="block bg-white rounded-2xl p-6 shadow-lg hover:shadow-xl transition-all transform hover:-translate-y-2">
                    <div class="text-center">
                        <div class="w-16 h-16 bg-gradient-to-r from-pink-500 to-orange-500 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform">
                            <span class="text-2xl text-white">
                                @switch($category->name)
                                    @case('Kue Ulang Tahun') 🎂 @break
                                    @case('Cupcake') 🧁 @break
                                    @case('Kue Kering') 🍪 @break
                                    @case('Wedding Cake') 💒 @break
                                    @case('Donat') 🍩 @break
                                    @default 🍰
                                @endswitch
                            </span>
                        </div>
                        <h3 class="font-semibold text-lg text-pink-900 mb-2">{{ $category->name }}</h3>
                        <p class="text-rose-700 text-sm mb-3">{{ $category->description }}</p>
                        <div class="text-pink-600 font-medium">{{ $category->products_count }} Produk</div>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Featured Products Section -->
<section id="featured" class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12" data-aos="fade-up">
            <h2 class="text-3xl lg:text-4xl font-bold text-pink-900 mb-4">
                Produk Unggulan ✨
            </h2>
            <p class="text-xl text-rose-700 max-w-2xl mx-auto">
                Koleksi kue terbaru dan terfavorit yang pasti membuat hari Anda lebih manis
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($featuredProducts as $index => $product)
            <div class="group" data-aos="fade-up" data-aos-delay="{{ ($index + 1) * 100 }}">
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-xl transition-all transform hover:-translate-y-2">
                    <div class="relative overflow-hidden">
                        @if($product->image_path)
                            <img src="{{ Storage::url($product->image_path) }}" 
                                 alt="{{ $product->name }}"
                                 class="w-full h-64 object-cover group-hover:scale-110 transition-transform duration-500">
                        @else
                            <div class="w-full h-64 bg-gradient-to-br from-pink-200 to-orange-200 flex items-center justify-center">
                                <span class="text-6xl">🍰</span>
                            </div>
                        @endif

                        <div class="absolute top-4 right-4">
                            <span class="bg-pink-500 text-white px-3 py-1 rounded-full text-sm font-medium">
                                {{ $product->category->name }}
                            </span>
                        </div>
                    </div>

                    <div class="p-6">
                        <h3 class="font-bold text-xl text-pink-900 mb-2 group-hover:text-pink-600 transition-colors">
                            {{ $product->name }}
                        </h3>
                        <p class="text-rose-700 mb-4 line-clamp-2">
                            {{ Str::limit($product->description, 100) }}
                        </p>

                        <div class="flex items-center justify-between">
                            <div class="text-2xl font-bold text-pink-600">
                                {{ $product->formatted_price }}
                            </div>
                            <a href="{{ route('products.show', $product) }}" 
                               class="bg-gradient-to-r from-pink-500 to-orange-500 text-white px-6 py-2 rounded-full hover:from-pink-600 hover:to-orange-600 transition-all transform hover:scale-105">
                                Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="text-center mt-12" data-aos="fade-up">
            <a href="{{ route('products.index') }}" 
               class="inline-flex items-center space-x-2 bg-gradient-to-r from-pink-500 to-orange-500 text-white px-8 py-4 rounded-full font-semibold hover:from-pink-600 hover:to-orange-600 transition-all transform hover:scale-105">
                <span>Lihat Semua Produk</span>
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                </svg>
            </a>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-16 bg-gradient-to-r from-pink-500 to-orange-500">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div data-aos="fade-up">
            <h2 class="text-3xl lg:text-4xl font-bold text-white mb-4">
                Siap Memesan Kue Impian Anda? 🎉
            </h2>
            <p class="text-xl text-orange-100 mb-8 max-w-2xl mx-auto">
                Hubungi kami sekarang untuk konsultasi gratis dan dapatkan kue custom sesuai keinginan Anda!
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="https://wa.me/6281234567890" target="_blank"
                   class="bg-green-500 text-white px-8 py-4 rounded-full font-semibold hover:bg-green-600 transition-all transform hover:scale-105 inline-flex items-center justify-center space-x-2">
                    <span>📱</span>
                    <span>Chat WhatsApp</span>
                </a>
                <a href="tel:+6281234567890"
                   class="bg-white text-pink-600 px-8 py-4 rounded-full font-semibold hover:bg-pink-50 transition-all transform hover:scale-105 inline-flex items-center justify-center space-x-2">
                    <span>📞</span>
                    <span>Telepon Sekarang</span>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- AOS Animation -->
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({ duration: 800, once: true, offset: 100 });
</script>

<style>
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
</style>
@endsection
