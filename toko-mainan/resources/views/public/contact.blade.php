@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <div class="bg-gradient-to-r from-purple-600 to-pink-600 dark:from-purple-900 dark:to-pink-800 py-20 md:py-32 transition-colors duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-5xl md:text-6xl font-black text-white mb-6">Hubungi Kami</h1>
            <p class="text-xl md:text-2xl text-white/90 max-w-3xl mx-auto">Kami siap membantu Anda. Hubungi kami melalui berbagai saluran komunikasi yang tersedia</p>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12 mb-20">
            <!-- Contact Info Cards -->
            <div class="bg-white dark:bg-slate-800 rounded-2xl p-8 shadow-lg hover:shadow-xl transition duration-300 transform hover:scale-105">
                <div class="text-6xl mb-6">📍</div>
                <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">Alamat</h3>
                <p class="text-gray-600 dark:text-gray-400 text-lg">
                    Jl. Mainan Seru No. 123<br>
                    Jakarta Selatan, 12345<br>
                    Indonesia
                </p>
            </div>

            <div class="bg-white dark:bg-slate-800 rounded-2xl p-8 shadow-lg hover:shadow-xl transition duration-300 transform hover:scale-105">
                <div class="text-6xl mb-6">📞</div>
                <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">Telepon</h3>
                <p class="text-gray-600 dark:text-gray-400 text-lg">
                    <a href="tel:+62812345678" class="hover:text-purple-600 dark:hover:text-purple-400 transition duration-300">+62 812-345-678</a><br>
                    <a href="tel:+62213456789" class="hover:text-purple-600 dark:hover:text-purple-400 transition duration-300">+62 21-345-6789</a>
                </p>
            </div>

            <div class="bg-white dark:bg-slate-800 rounded-2xl p-8 shadow-lg hover:shadow-xl transition duration-300 transform hover:scale-105">
                <div class="text-6xl mb-6">✉️</div>
                <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">Email</h3>
                <p class="text-gray-600 dark:text-gray-400 text-lg">
                    <a href="mailto:info@toyhub.com" class="hover:text-purple-600 dark:hover:text-purple-400 transition duration-300">info@toyhub.com</a><br>
                    <a href="mailto:support@toyhub.com" class="hover:text-purple-600 dark:hover:text-purple-400 transition duration-300">support@toyhub.com</a>
                </p>
            </div>
        </div>

        <!-- Contact Form Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            <!-- Form -->
            <div class="bg-white dark:bg-slate-800 rounded-2xl p-8 shadow-lg transition-colors duration-300">
                <h2 class="text-3xl font-black text-gray-900 dark:text-white mb-8">Kirim Pesan</h2>
                <form class="space-y-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-3">Nama Lengkap</label>
                        <input type="text" placeholder="Nama Anda" class="w-full px-4 py-3 border-2 border-gray-200 dark:border-slate-600 rounded-lg focus:outline-none focus:border-purple-600 dark:bg-slate-700 dark:text-white transition duration-300">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-3">Email</label>
                        <input type="email" placeholder="Email Anda" class="w-full px-4 py-3 border-2 border-gray-200 dark:border-slate-600 rounded-lg focus:outline-none focus:border-purple-600 dark:bg-slate-700 dark:text-white transition duration-300">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-3">Nomor Telepon</label>
                        <input type="tel" placeholder="Nomor Telepon Anda" class="w-full px-4 py-3 border-2 border-gray-200 dark:border-slate-600 rounded-lg focus:outline-none focus:border-purple-600 dark:bg-slate-700 dark:text-white transition duration-300">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-3">Subjek</label>
                        <input type="text" placeholder="Subjek Pesan" class="w-full px-4 py-3 border-2 border-gray-200 dark:border-slate-600 rounded-lg focus:outline-none focus:border-purple-600 dark:bg-slate-700 dark:text-white transition duration-300">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-3">Pesan</label>
                        <textarea placeholder="Tulis pesan Anda di sini..." rows="6" class="w-full px-4 py-3 border-2 border-gray-200 dark:border-slate-600 rounded-lg focus:outline-none focus:border-purple-600 dark:bg-slate-700 dark:text-white transition duration-300 resize-none"></textarea>
                    </div>

                    <button type="submit" class="w-full bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-700 hover:to-pink-700 text-white font-bold py-4 px-6 rounded-lg transition duration-300 transform hover:scale-105">
                        Kirim Pesan
                    </button>
                </form>
            </div>

            <!-- Map / Info -->
            <div class="bg-gradient-to-br from-purple-100 to-pink-100 dark:from-purple-900/30 dark:to-pink-900/30 rounded-2xl p-8 flex flex-col justify-center transition-colors duration-300">
                <h2 class="text-3xl font-black text-gray-900 dark:text-white mb-6">Jam Operasional</h2>
                <div class="space-y-4 mb-8">
                    <div class="flex justify-between items-center">
                        <span class="font-semibold text-gray-700 dark:text-gray-300">Senin - Jumat</span>
                        <span class="text-gray-600 dark:text-gray-400">09:00 - 18:00</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="font-semibold text-gray-700 dark:text-gray-300">Sabtu</span>
                        <span class="text-gray-600 dark:text-gray-400">10:00 - 17:00</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="font-semibold text-gray-700 dark:text-gray-300">Minggu</span>
                        <span class="text-gray-600 dark:text-gray-400">11:00 - 16:00</span>
                    </div>
                </div>

                <div class="border-t-2 border-gray-300 dark:border-slate-600 pt-8">
                    <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">Ikuti Kami</h3>
                    <div class="flex gap-4">
                        <a href="#" class="w-12 h-12 bg-gradient-to-r from-purple-600 to-pink-600 rounded-full flex items-center justify-center text-white hover:shadow-lg transition duration-300 transform hover:scale-110">
                            <span class="text-xl">f</span>
                        </a>
                        <a href="#" class="w-12 h-12 bg-gradient-to-r from-purple-600 to-pink-600 rounded-full flex items-center justify-center text-white hover:shadow-lg transition duration-300 transform hover:scale-110">
                            <span class="text-xl">📷</span>
                        </a>
                        <a href="#" class="w-12 h-12 bg-gradient-to-r from-purple-600 to-pink-600 rounded-full flex items-center justify-center text-white hover:shadow-lg transition duration-300 transform hover:scale-110">
                            <span class="text-xl">𝕏</span>
                        </a>
                        <a href="#" class="w-12 h-12 bg-gradient-to-r from-purple-600 to-pink-600 rounded-full flex items-center justify-center text-white hover:shadow-lg transition duration-300 transform hover:scale-110">
                            <span class="text-xl">💬</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
