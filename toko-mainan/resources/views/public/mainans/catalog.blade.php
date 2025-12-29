@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <div class="bg-gradient-to-r from-purple-600 to-pink-600 dark:from-purple-900 dark:to-pink-800 py-12 md:py-16 transition-colors duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-4xl md:text-5xl font-black text-white mb-4">Katalog Produk</h1>
            <p class="text-xl text-white/90">Temukan mainan impian Anda dari koleksi lengkap kami</p>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
            <!-- Sidebar Filter -->
            <div class="lg:col-span-1">
                <div class="bg-white dark:bg-slate-800 rounded-xl shadow-lg p-6 sticky top-24 transition-colors duration-300">
                    <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">Filter</h3>

                    <!-- Search Form -->
                    <form method="GET" action="{{ route('products.catalog') }}" class="space-y-6">
                        <!-- Search Input -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-3">Cari Produk</label>
                            <input type="text" name="search" value="{{ $search }}" placeholder="Nama mainan..." class="w-full px-4 py-3 border-2 border-gray-200 dark:border-slate-600 rounded-lg focus:outline-none focus:border-purple-600 dark:bg-slate-700 dark:text-white transition duration-300">
                        </div>

                        <!-- Category Filter -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-3">Kategori</label>
                            <select name="kategori" class="w-full px-4 py-3 border-2 border-gray-200 dark:border-slate-600 rounded-lg focus:outline-none focus:border-purple-600 dark:bg-slate-700 dark:text-white transition duration-300">
                                <option value="">Semua Kategori</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat }}" @selected($kategori === $cat)>{{ $cat }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="w-full bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-700 hover:to-pink-700 text-white font-bold py-3 px-4 rounded-lg transition duration-300 transform hover:scale-105">
                            Terapkan Filter
                        </button>

                        <!-- Reset Button -->
                        <a href="{{ route('products.catalog') }}" class="block w-full text-center bg-gray-200 dark:bg-slate-700 text-gray-900 dark:text-white font-bold py-3 px-4 rounded-lg hover:bg-gray-300 dark:hover:bg-slate-600 transition duration-300">
                            Reset Filter
                        </a>
                    </form>
                </div>
            </div>

            <!-- Products Grid -->
            <div class="lg:col-span-3">
                <!-- Results Info -->
                <div class="mb-8">
                    <p class="text-gray-600 dark:text-gray-400">
                        @if($search || $kategori)
                            Menampilkan hasil pencarian untuk: <span class="font-bold text-gray-900 dark:text-white">{{ $search ?? $kategori }}</span>
                        @else
                            Menampilkan semua produk
                        @endif
                    </p>
                </div>

                <!-- Products -->
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-8 mb-12">
                    @forelse ($mainans as $mainan)
                        <div class="toy-card group">
                            <!-- Image Container -->
                            <div class="toy-card-image">
                                @if ($mainan->gambar)
                                    <img src="{{ asset('storage/' . $mainan->gambar) }}" alt="{{ $mainan->nama }}" class="w-full h-full object-cover group-hover:scale-125 transition duration-500">
                                @else
                                    <div class="w-full h-full flex items-center justify-center bg-gray-100 dark:bg-slate-700">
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
                                        <button onclick="openCartModal({{ $mainan->id }}, '{{ $mainan->nama }}', {{ $mainan->harga }}, {{ $mainan->stok }})" class="flex-1 py-3 px-4 rounded-xl bg-gradient-to-r from-purple-600 to-pink-600 text-white font-bold hover:from-purple-700 hover:to-pink-700 shadow-lg hover:shadow-purple-500/50 transform hover:scale-105 transition-all flex items-center justify-center">
                                            Beli
                                        </button>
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
                                <div class="text-9xl mb-6 animate-bounce">🔍</div>
                                <p class="text-3xl text-gray-900 dark:text-white font-bold mb-3">Produk tidak ditemukan</p>
                                <p class="text-xl text-gray-500 dark:text-gray-400 mb-8">Coba ubah filter atau kata kunci pencarian Anda</p>
                                <a href="{{ route('products.catalog') }}" class="inline-block bg-gradient-to-r from-purple-600 to-pink-600 text-white font-bold py-3 px-8 rounded-lg hover:from-purple-700 hover:to-pink-700 transition duration-300">
                                    Lihat Semua Produk
                                </a>
                            </div>
                        </div>
                    @endforelse
                </div>

                <!-- Pagination -->
                <div class="flex justify-center">
                    {{ $mainans->links() }}
                </div>
            </div>
        </div>
    </div>

    <!-- Cart Modal -->
    <div id="cartModal" class="hidden fixed inset-0 bg-black/50 dark:bg-black/70 z-50 flex items-center justify-center p-4">
        <div class="bg-white dark:bg-slate-800 rounded-lg shadow-2xl max-w-md w-full">
            <div class="p-6">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Tambah ke Keranjang</h2>
                    <button onclick="closeCartModal()" class="text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                    </button>
                </div>

                <div id="modalContent" class="mb-6">
                    <!-- Content will be filled by JavaScript -->
                </div>

                <form id="cartForm" action="" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label for="quantity" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Jumlah</label>
                        <div class="flex items-center gap-3">
                            <button type="button" onclick="decreaseQtyModal()" class="bg-gray-200 dark:bg-slate-700 hover:bg-gray-300 dark:hover:bg-slate-600 text-gray-900 dark:text-white font-bold py-2 px-4 rounded transition duration-300">-</button>
                            <input type="number" id="quantity" name="jumlah" value="1" min="1" class="flex-1 text-center border border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white rounded py-2 font-bold">
                            <button type="button" onclick="increaseQtyModal()" class="bg-gray-200 dark:bg-slate-700 hover:bg-gray-300 dark:hover:bg-slate-600 text-gray-900 dark:text-white font-bold py-2 px-4 rounded transition duration-300">+</button>
                        </div>
                    </div>

                    <button type="submit" class="w-full bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-700 hover:to-pink-700 text-white font-bold py-3 px-4 rounded-lg transition duration-300">
                        Tambah ke Keranjang
                    </button>
                </form>

                <button onclick="closeCartModal()" class="w-full mt-3 border-2 border-gray-300 dark:border-slate-600 text-gray-900 dark:text-white hover:bg-gray-50 dark:hover:bg-slate-700 font-bold py-3 px-4 rounded-lg transition duration-300">
                    Batal
                </button>
            </div>
        </div>
    </div>

    <script>
        function openCartModal(mainanId, nama, harga, stok) {
            @auth
                document.getElementById('cartModal').classList.remove('hidden');
                document.getElementById('cartForm').action = `/cart/add/${mainanId}`;
                document.getElementById('quantity').max = stok;
                document.getElementById('quantity').value = 1;

                document.getElementById('modalContent').innerHTML = `
                    <div class="flex gap-4">
                        <div class="flex-shrink-0">
                            <div class="w-20 h-20 bg-gray-200 dark:bg-slate-700 rounded-lg flex items-center justify-center">
                                <span class="text-3xl">📦</span>
                            </div>
                        </div>
                        <div class="flex-grow">
                            <h3 class="font-bold text-gray-900 dark:text-white mb-2">${nama}</h3>
                            <p class="text-2xl font-bold text-purple-600 dark:text-purple-400 mb-2">Rp ${harga.toLocaleString('id-ID')}</p>
                            <p class="text-sm text-gray-600 dark:text-gray-400">Stok tersedia: ${stok}</p>
                        </div>
                    </div>
                `;
            @else
                window.location.href = '{{ route("login") }}';
            @endauth
        }

        function closeCartModal() {
            document.getElementById('cartModal').classList.add('hidden');
        }

        function increaseQtyModal() {
            const input = document.getElementById('quantity');
            input.value = parseInt(input.value) + 1;
        }

        function decreaseQtyModal() {
            const input = document.getElementById('quantity');
            if (parseInt(input.value) > 1) {
                input.value = parseInt(input.value) - 1;
            }
        }

        // Close modal when clicking outside
        document.getElementById('cartModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeCartModal();
            }
        });
    </script>
@endsection
