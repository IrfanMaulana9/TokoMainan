@extends('layouts.app')

@section('content')
    <!-- Success Message for Payment -->
    @if (request('payment') === 'success')
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-8">
            <div class="bg-gradient-to-r from-green-50 to-emerald-50 dark:from-green-900/20 dark:to-emerald-900/20 border-l-4 border-green-500 text-green-800 dark:text-green-300 px-6 py-4 rounded-lg flex items-center gap-3 shadow-lg" role="alert">
                <svg class="w-6 h-6 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                </svg>
                <div>
                    <span class="font-semibold">Pembayaran Berhasil!</span>
                    <p class="text-sm">Terima kasih telah berbelanja. Pesanan Anda sedang diproses.</p>
                </div>
            </div>
        </div>
    @endif

    <!-- Hero Section dengan Gradient Modern -->
    <div class="hero-section">
        <!-- Decorative Elements -->
        <div class="absolute top-0 right-0 w-96 h-96 bg-white/10 rounded-full -mr-48 -mt-48"></div>
        <div class="absolute bottom-0 left-0 w-80 h-80 bg-white/10 rounded-full -ml-40 -mb-40"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
                <div class="text-white">
                    <h1 class="text-5xl md:text-6xl font-black mb-6 leading-tight">
                        Dunia Mainan Seru Menanti Anda
                    </h1>
                    <p class="text-xl md:text-2xl text-white/90 mb-8 leading-relaxed">
                        Koleksi mainan terlengkap dan berkualitas tinggi untuk anak-anak Anda. Dari robot, boneka, puzzle, hingga mainan edukatif yang menyenangkan.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="{{ route('products.catalog') }}" class="bg-white text-purple-600 hover:bg-gray-100 px-8 py-4 rounded-xl font-bold text-lg transition duration-300 transform hover:scale-105 text-center">
                            Belanja Sekarang
                        </a>
                        <a href="{{ route('about') }}" class="border-2 border-white text-white hover:bg-white/20 px-8 py-4 rounded-xl font-bold text-lg transition duration-300 text-center">
                            Pelajari Lebih Lanjut
                        </a>
                    </div>
                </div>
                <div class="hidden md:flex justify-center items-center">
                    <div class="relative">
                        <div class="text-9xl animate-bounce">🎮</div>
                        <div class="absolute -top-10 -right-10 text-7xl animate-pulse">🧸</div>
                        <div class="absolute -bottom-10 -left-10 text-7xl animate-pulse" style="animation-delay: 0.5s;">🚀</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Success Message -->
    @if (session('success'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-8">
            <div class="bg-gradient-to-r from-green-50 to-emerald-50 dark:from-green-900/20 dark:to-emerald-900/20 border-l-4 border-green-500 text-green-800 dark:text-green-300 px-6 py-4 rounded-lg flex items-center gap-3 shadow-lg" role="alert">
                <svg class="w-6 h-6 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                </svg>
                <span class="font-semibold">{{ session('success') }}</span>
            </div>
        </div>
    @endif

    <!-- Featured Products Section -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 bg-white dark:bg-slate-900 transition-colors duration-300">
        <div class="mb-12">
            <h2 class="text-4xl font-black text-gray-900 dark:text-white mb-2">Produk Unggulan</h2>
            <p class="text-gray-600 dark:text-gray-400 text-lg">Pilihan terbaik mainan berkualitas untuk Anda</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
            @forelse ($mainans->where('featured', true) as $mainan)
                <div class="toy-card">
                    <!-- Image Container -->
                    <div class="toy-card-image">
                        @if ($mainan->gambar)
                            <img src="{{ asset('storage/' . $mainan->gambar) }}" alt="{{ $mainan->nama }}" class="w-full h-full object-cover group-hover:scale-125 transition duration-500">
                        @else
                            <div class="w-full h-full flex items-center justify-center">
                                <span class="text-6xl">🎁</span>
                            </div>
                        @endif

                        <!-- Category Badge -->
                        <div class="absolute top-4 right-4 bg-gradient-to-r from-orange-500 to-red-500 text-white px-4 py-2 rounded-full text-xs font-bold shadow-lg">
                            {{ $mainan->kategori }}
                        </div>

                        <!-- Wishlist Button -->
                        <button class="absolute top-4 left-4 bg-white dark:bg-slate-700 rounded-full p-3 hover:bg-red-50 dark:hover:bg-slate-600 transition duration-300 shadow-lg transform hover:scale-110">
                            <svg class="w-6 h-6 text-gray-600 dark:text-gray-300 hover:text-red-500 transition duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                            </svg>
                        </button>

                        <!-- Overlay Gradient -->
                        <div class="absolute inset-0 bg-gradient-to-t from-black/30 to-transparent opacity-0 group-hover:opacity-100 transition duration-300"></div>
                    </div>

                    <!-- Content -->
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3 line-clamp-2 group-hover:text-purple-600 dark:group-hover:text-purple-400 transition duration-300">{{ $mainan->nama }}</h3>

                        <!-- Stock Info -->
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-sm font-semibold text-gray-600 dark:text-gray-400">
                                Stok: <span class="@if($mainan->stok < 5) text-red-600 dark:text-red-400 @else text-green-600 dark:text-green-400 @endif font-bold">{{ $mainan->stok }}</span>
                            </span>
                            @if($mainan->stok < 5 && $mainan->stok > 0)
                                <span class="text-xs bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-300 px-3 py-1 rounded-full font-bold">Terbatas</span>
                            @elseif($mainan->stok == 0)
                                <span class="text-xs bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 px-3 py-1 rounded-full font-bold">Habis</span>
                            @endif
                        </div>

                        <!-- Price -->
                        <div class="gradient-text text-3xl font-black mb-6">
                            Rp {{ number_format($mainan->harga, 0, ',', '.') }}
                        </div>

                        <!-- Buttons -->
                        <div class="flex gap-3">
                            <a href="{{ route('products.show', $mainan->id) }}" class="flex-1 py-3 px-4 rounded-xl border-2 border-purple-500 text-purple-600 dark:text-purple-400 font-bold hover:bg-purple-50 dark:hover:bg-purple-900/20 transition-all flex items-center justify-center">
                                Detail
                            </a>
                            @if ($mainan->stok > 0)
                                <a href="{{ route('buy.show', $mainan) }}" class="flex-1 py-3 px-4 rounded-xl bg-gradient-to-r from-purple-600 to-pink-600 text-white font-bold hover:from-purple-700 hover:to-pink-700 shadow-lg hover:shadow-purple-500/50 transform hover:scale-105 transition-all flex items-center justify-center">
                                    Beli
                                </a>
                            @else
                                <button class="flex-1 bg-gray-300 dark:bg-gray-600 text-gray-500 dark:text-gray-400 font-bold py-3 px-4 rounded-xl cursor-not-allowed">
                                    Habis
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full">
                    <div class="text-center py-24">
                        <div class="text-9xl mb-6 animate-bounce">📦</div>
                        <p class="text-3xl text-gray-900 dark:text-white font-bold mb-3">Belum ada produk unggulan</p>
                        <p class="text-xl text-gray-500 dark:text-gray-400">Produk akan segera tersedia. Silakan kembali lagi nanti.</p>
                    </div>
                </div>
            @endforelse
        </div>

        <!-- View All Products Button -->
        <div class="text-center mt-12">
            <a href="{{ route('products.catalog') }}" class="inline-block bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-700 hover:to-pink-700 text-white font-bold py-4 px-10 rounded-xl transition duration-300 transform hover:scale-105 shadow-lg">
                Lihat Semua Produk →
            </a>
        </div>
    </div>

    <!-- CTA Section -->
    <div class="bg-gradient-to-r from-purple-600 to-pink-600 dark:from-purple-900 dark:to-pink-800 py-16 md:py-24 transition-colors duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-4xl md:text-5xl font-black text-white mb-6">Jangan Lewatkan Penawaran Spesial!</h2>
            <p class="text-xl text-white/90 mb-8 max-w-2xl mx-auto">Dapatkan diskon hingga 50% untuk pembelian hari ini. Stok terbatas, jadi segera pesan sekarang!</p>
            <a href="{{ route('products.catalog') }}" class="inline-block bg-white text-purple-600 hover:bg-gray-100 px-10 py-4 rounded-xl font-bold text-lg transition duration-300 transform hover:scale-105 shadow-xl">
                Belanja Sekarang
            </a>
        </div>
    </div>
@endsection
