<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>ToyHub - Toko Mainan Terpercaya</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- Load dark mode script in head to prevent flash of wrong theme -->
        <script>
            // Initialize dark mode immediately to prevent flash
            (function() {
                const isDarkMode = localStorage.getItem('darkMode') === 'true';
                if (isDarkMode) {
                    document.documentElement.classList.add('dark');
                } else {
                    document.documentElement.classList.remove('dark');
                }
            })();
        </script>
    </head>
    <body class="font-sans antialiased bg-white dark:bg-slate-900 text-gray-900 dark:text-gray-100 transition-colors duration-300">
        <div class="min-h-screen">

            {{-- Navbar Global --}}
            @include('layouts.navigation')

            <!-- Page Content -->
            <main>
                @yield('content')
                {{ $slot ?? '' }}
            </main>

            <!-- Footer -->
            <footer class="bg-gray-900 dark:bg-slate-950 text-white mt-16">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
                        <div>
                            <div class="flex items-center gap-2 mb-4">
                                <div class="text-3xl">🧸</div>
                                <div class="text-xl font-bold">ToyHub</div>
                            </div>
                            <p class="text-gray-400 dark:text-gray-500">Toko mainan terpercaya dengan koleksi lengkap dan harga terjangkau.</p>
                        </div>
                        <div>
                            <h3 class="font-bold text-lg mb-4">Produk</h3>
                            <ul class="space-y-2 text-gray-400 dark:text-gray-500">
                                <li><a href="#" class="hover:text-white transition">Robot</a></li>
                                <li><a href="#" class="hover:text-white transition">Boneka</a></li>
                                <li><a href="#" class="hover:text-white transition">Puzzle</a></li>
                                <li><a href="#" class="hover:text-white transition">Kendaraan</a></li>
                            </ul>
                        </div>
                        <div>
                            <h3 class="font-bold text-lg mb-4">Perusahaan</h3>
                            <ul class="space-y-2 text-gray-400 dark:text-gray-500">
                                <li><a href="#" class="hover:text-white transition">Tentang Kami</a></li>
                                <li><a href="#" class="hover:text-white transition">Blog</a></li>
                                <li><a href="#" class="hover:text-white transition">Karir</a></li>
                                <li><a href="#" class="hover:text-white transition">Kontak</a></li>
                            </ul>
                        </div>
                        <div>
                            <h3 class="font-bold text-lg mb-4">Hubungi Kami</h3>
                            <ul class="space-y-2 text-gray-400 dark:text-gray-500">
                                <li>📧 info@toyhub.com</li>
                                <li>📱 +62 812-3456-7890</li>
                                <li>📍 Jakarta, Indonesia</li>
                            </ul>
                        </div>
                    </div>
                    <div class="border-t border-gray-800 dark:border-slate-700 pt-8 text-center text-gray-400 dark:text-gray-500">
                        <p>&copy; 2025 ToyHub. Semua hak dilindungi.</p>
                    </div>
                </div>
            </footer>
        </div>

        <!-- Load dark mode script at end of body for toggle functionality -->
        <script src="{{ asset('js/dark-mode.js') }}"></script>
    </body>
</html>
