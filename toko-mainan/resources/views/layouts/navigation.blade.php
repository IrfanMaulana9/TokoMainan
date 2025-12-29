<nav x-data="{ open: false }" class="bg-gradient-to-r from-purple-600 to-pink-500 dark:from-purple-900 dark:to-pink-800 shadow-lg sticky top-0 z-50 transition-colors duration-300">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ Auth::check() && Auth::user()->role == 'admin' ? route('admin.mainans.index') : route('home') }}" class="flex items-center gap-2">
                        <div class="text-3xl">🧸</div>
                        <div class="text-2xl font-bold text-white hidden sm:block">
                            ToyHub
                        </div>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-1 sm:-my-px sm:ms-10 sm:flex">
                    @if(Auth::check() && Auth::user()->role == 'admin')
                        <!-- Admin Navigation -->
                        <a href="{{ route('admin.mainans.index') }}" class="text-white hover:bg-white/20 px-3 py-2 rounded-md text-sm font-medium transition duration-200">
                            Manajemen Mainan
                        </a>
                        <a href="{{ route('admin.transactions.index') }}" class="text-white hover:bg-white/20 px-3 py-2 rounded-md text-sm font-medium transition duration-200">
                            Pesanan Masuk
                        </a>
                    @else
                        <!-- User Navigation -->
                        <a href="{{ route('home') }}" class="text-white hover:bg-white/20 px-3 py-2 rounded-md text-sm font-medium transition duration-200">
                            Beranda
                        </a>
                        <a href="{{ route('products.catalog') }}" class="text-white hover:bg-white/20 px-3 py-2 rounded-md text-sm font-medium transition duration-200">
                            Produk
                        </a>
                        <a href="{{ route('about') }}" class="text-white hover:bg-white/20 px-3 py-2 rounded-md text-sm font-medium transition duration-200">
                            Tentang
                        </a>
                        <a href="{{ route('contact') }}" class="text-white hover:bg-white/20 px-3 py-2 rounded-md text-sm font-medium transition duration-200">
                            Kontak
                        </a>
                    @endif
                </div>
            </div>

            <!-- Bagian Kanan Navbar -->
            <div class="hidden sm:flex sm:items-center sm:ms-6 gap-4">
                <!-- Add dark mode toggle switch -->
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path>
                    </svg>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" id="dark-mode-toggle" class="sr-only peer">
                        <div class="w-11 h-6 bg-white/30 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-white/50 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-white/50"></div>
                    </label>
                </div>

                @auth
                    @if(Auth::user()->role != 'admin')
                        <!-- Cart icon for regular users only -->
                        <a href="{{ route('cart.index') }}" class="text-white hover:bg-white/20 p-2 rounded-md transition duration-200 relative">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                            <span id="cart-count" class="absolute top-0 right-0 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center font-bold">
                                {{ \App\Models\Cart::where('user_id', Auth::id())->count() }}
                            </span>
                        </a>
                    @endif
                @endauth

                @auth
                    <!-- Dropdown Menu -->
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-white bg-white/20 hover:bg-white/30 focus:outline-none transition ease-in-out duration-150">
                                <div>{{ Auth::user()->name }}</div>
                                <div class="ms-1">
                                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            @if(Auth::user()->role == 'admin')
                                <x-dropdown-link :href="route('admin.mainans.index')">
                                    {{ __('Manajemen Mainan') }}
                                </x-dropdown-link>
                                <x-dropdown-link :href="route('admin.transactions.index')">
                                    {{ __('Pesanan Masuk') }}
                                </x-dropdown-link>
                            @else
                                <x-dropdown-link :href="route('dashboard')">
                                    {{ __('Dashboard Saya') }}
                                </x-dropdown-link>
                                <x-dropdown-link :href="route('cart.index')">
                                    {{ __('Keranjang') }}
                                </x-dropdown-link>
                            @endif
                            <x-dropdown-link :href="route('profile.edit')">
                                {{ __('Profile') }}
                            </x-dropdown-link>

                            <!-- Authentication -->
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                        onclick="event.preventDefault();
                                                    this.closest('form').submit();">
                                    {{ __('Log Out') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @else
                    <!-- Guest Links -->
                    <a href="{{ route('login') }}" class="text-white hover:bg-white/20 px-3 py-2 rounded-md text-sm font-medium transition duration-200">Log in</a>
                    <a href="{{ route('register') }}" class="bg-white text-purple-600 hover:bg-gray-100 px-4 py-2 rounded-md text-sm font-semibold transition duration-200">Daftar</a>
                @endauth
            </div>

            <!-- Hamburger (menu mobile) -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-white hover:bg-white/20 focus:outline-none transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu (Mobile) -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <a href="{{ route('home') }}" class="text-white hover:bg-white/20 block px-3 py-2 rounded-md text-base font-medium">
                Beranda
            </a>
            <a href="{{ route('products.catalog') }}" class="text-white hover:bg-white/20 block px-3 py-2 rounded-md text-base font-medium">
                Produk
            </a>
            <a href="{{ route('about') }}" class="text-white hover:bg-white/20 block px-3 py-2 rounded-md text-base font-medium">
                Tentang
            </a>
            <a href="{{ route('contact') }}" class="text-white hover:bg-white/20 block px-3 py-2 rounded-md text-base font-medium">
                Kontak
            </a>
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-white/20">
            @auth
                <div class="px-4">
                    <div class="font-medium text-base text-white">{{ Auth::user()->name }}</div>
                    <div class="font-medium text-sm text-white/80">{{ Auth::user()->email }}</div>
                </div>

                <div class="mt-3 space-y-1">
                    @if(Auth::user()->role == 'admin')
                        <a href="{{ route('admin.mainans.index') }}" class="text-white hover:bg-white/20 block px-3 py-2 rounded-md text-base font-medium">
                            Manajemen Mainan
                        </a>
                    @endif
                    <a href="{{ route('profile.edit') }}" class="text-white hover:bg-white/20 block px-3 py-2 rounded-md text-base font-medium">
                        Profile
                    </a>
                    <a href="{{ route('cart.index') }}" class="text-white hover:bg-white/20 block px-3 py-2 rounded-md text-base font-medium">
                        Keranjang
                    </a>

                    <!-- Authentication -->
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full text-left text-white hover:bg-white/20 block px-3 py-2 rounded-md text-base font-medium">
                            Log Out
                        </button>
                    </form>
                </div>
            @else
                <div class="space-y-1">
                    <a href="{{ route('login') }}" class="text-white hover:bg-white/20 block px-3 py-2 rounded-md text-base font-medium">
                        Log in
                    </a>
                    <a href="{{ route('register') }}" class="text-white hover:bg-white/20 block px-3 py-2 rounded-md text-base font-medium">
                        Daftar
                    </a>
                </div>
            @endauth
        </div>
    </div>
</nav>
