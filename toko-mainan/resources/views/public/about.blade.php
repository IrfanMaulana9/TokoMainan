@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <div class="bg-gradient-to-r from-purple-600 to-pink-600 dark:from-purple-900 dark:to-pink-800 py-20 md:py-32 transition-colors duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-5xl md:text-6xl font-black text-white mb-6">Tentang ToyHub</h1>
            <p class="text-xl md:text-2xl text-white/90 max-w-3xl mx-auto">Kami adalah toko mainan terpercaya yang menyediakan koleksi mainan berkualitas tinggi untuk anak-anak Indonesia</p>
        </div>
    </div>

    <!-- Story Section -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center mb-20">
            <div>
                <h2 class="text-4xl font-black text-gray-900 dark:text-white mb-6">Cerita Kami</h2>
                <p class="text-lg text-gray-600 dark:text-gray-400 mb-4 leading-relaxed">
                    ToyHub didirikan dengan visi untuk memberikan mainan berkualitas tinggi yang dapat merangsang kreativitas dan imajinasi anak-anak. Kami percaya bahwa bermain adalah bagian penting dari perkembangan anak.
                </p>
                <p class="text-lg text-gray-600 dark:text-gray-400 mb-4 leading-relaxed">
                    Sejak awal, kami berkomitmen untuk memilih produk-produk terbaik dari brand ternama dan terpercaya. Setiap mainan yang kami jual telah melalui kontrol kualitas yang ketat untuk memastikan keamanan anak-anak Anda.
                </p>
                <p class="text-lg text-gray-600 dark:text-gray-400 leading-relaxed">
                    Dengan pengalaman lebih dari 10 tahun di industri mainan, kami memahami kebutuhan orang tua dan anak-anak Indonesia. Kepuasan pelanggan adalah prioritas utama kami.
                </p>
            </div>
            <div class="bg-gradient-to-br from-purple-100 to-pink-100 dark:from-purple-900/30 dark:to-pink-900/30 rounded-2xl p-12 flex items-center justify-center min-h-96">
                <div class="text-9xl animate-bounce">🎉</div>
            </div>
        </div>

        <!-- Values Section -->
        <div class="mb-20">
            <h2 class="text-4xl font-black text-gray-900 dark:text-white mb-12 text-center">Nilai-Nilai Kami</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Value 1 -->
                <div class="bg-white dark:bg-slate-800 rounded-2xl p-8 shadow-lg hover:shadow-xl transition duration-300 transform hover:scale-105">
                    <div class="text-6xl mb-4">✨</div>
                    <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">Kualitas Terbaik</h3>
                    <p class="text-gray-600 dark:text-gray-400">Kami hanya menjual mainan berkualitas tinggi dari brand terpercaya yang telah teruji keamanannya.</p>
                </div>

                <!-- Value 2 -->
                <div class="bg-white dark:bg-slate-800 rounded-2xl p-8 shadow-lg hover:shadow-xl transition duration-300 transform hover:scale-105">
                    <div class="text-6xl mb-4">💝</div>
                    <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">Kepuasan Pelanggan</h3>
                    <p class="text-gray-600 dark:text-gray-400">Kepuasan Anda adalah kesuksesan kami. Tim customer service kami siap membantu 24/7.</p>
                </div>

                <!-- Value 3 -->
                <div class="bg-white dark:bg-slate-800 rounded-2xl p-8 shadow-lg hover:shadow-xl transition duration-300 transform hover:scale-105">
                    <div class="text-6xl mb-4">🚀</div>
                    <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">Inovasi Berkelanjutan</h3>
                    <p class="text-gray-600 dark:text-gray-400">Kami terus berinovasi untuk memberikan pengalaman berbelanja terbaik bagi pelanggan kami.</p>
                </div>
            </div>
        </div>

        <!-- Stats Section -->
        <div class="bg-gradient-to-r from-purple-600 to-pink-600 dark:from-purple-900 dark:to-pink-800 rounded-2xl py-16 px-8 md:px-16 transition-colors duration-300">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 text-center">
                <div>
                    <div class="text-5xl font-black text-white mb-2">10+</div>
                    <p class="text-white/90 text-lg">Tahun Pengalaman</p>
                </div>
                <div>
                    <div class="text-5xl font-black text-white mb-2">5000+</div>
                    <p class="text-white/90 text-lg">Produk Tersedia</p>
                </div>
                <div>
                    <div class="text-5xl font-black text-white mb-2">50K+</div>
                    <p class="text-white/90 text-lg">Pelanggan Puas</p>
                </div>
                <div>
                    <div class="text-5xl font-black text-white mb-2">100%</div>
                    <p class="text-white/90 text-lg">Aman & Terpercaya</p>
                </div>
            </div>
        </div>
    </div>

    <!-- CTA Section -->
    <div class="bg-white dark:bg-slate-900 py-16 md:py-24 transition-colors duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-4xl md:text-5xl font-black text-gray-900 dark:text-white mb-6">Siap Berbelanja?</h2>
            <p class="text-xl text-gray-600 dark:text-gray-400 mb-8 max-w-2xl mx-auto">Jelajahi koleksi mainan kami yang lengkap dan temukan mainan impian anak Anda</p>
            <a href="{{ route('products.catalog') }}" class="inline-block bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-700 hover:to-pink-700 text-white font-bold py-4 px-10 rounded-xl transition duration-300 transform hover:scale-105 shadow-lg">
                Belanja Sekarang →
            </a>
        </div>
    </div>
@endsection
