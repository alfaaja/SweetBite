@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="bg-gradient-to-r from-pink-500 to-orange-500 py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl lg:text-5xl font-bold text-white mb-4">
            Dashboard 🎉
        </h1>
        <p class="text-xl text-pink-100 max-w-2xl mx-auto">
            Selamat datang di halaman dashboard, {{ Auth::user()->name }}!
        </p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6">
        <h2 class="text-2xl font-semibold text-gray-800 dark:text-white mb-4">Informasi Akun</h2>
        <ul class="text-gray-700 dark:text-gray-300 space-y-2">
            <li><strong>Nama:</strong> {{ Auth::user()->name }}</li>
            <li><strong>Email:</strong> {{ Auth::user()->email }}</li>
            <li><strong>Tanggal Daftar:</strong> {{ Auth::user()->created_at->translatedFormat('d F Y') }}</li>
        </ul>
    </div>
</div>
@endsection