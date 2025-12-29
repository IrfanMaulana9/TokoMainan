<x-app-layout>
    <div class="min-h-screen bg-slate-50 dark:bg-slate-900 transition-colors duration-300">
        
        <!-- Hero Section -->
        <div class="relative bg-gradient-to-r from-purple-600 to-indigo-600 dark:from-purple-900 dark:to-slate-900 pb-32">
            <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-10"></div>
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 relative z-10">
                <div class="flex flex-col md:flex-row items-center justify-between gap-6">
                    <div class="flex items-center gap-6">
                        <div class="relative">
                            <div class="w-20 h-20 rounded-full bg-white/20 backdrop-blur-md flex items-center justify-center text-4xl shadow-xl border-2 border-white/30">
                                🧸
                            </div>
                            <div class="absolute bottom-0 right-0 w-5 h-5 bg-green-400 border-4 border-purple-600 rounded-full"></div>
                        </div>
                        <div>
                            <h1 class="text-3xl md:text-4xl font-black text-white">
                                Halo, {{ Auth::user()->name }}! 👋
                            </h1>
                            <p class="text-indigo-100 text-lg mt-1">Selamat datang kembali di ToyHub.</p>
                        </div>
                    </div>
                    
                    <div class="flex gap-3">
                        <a href="{{ route('products.catalog') }}" class="px-6 py-3 bg-white text-purple-600 rounded-xl font-bold hover:bg-indigo-50 transition shadow-lg flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                            Belanja Lagi
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-24 relative z-20 pb-12">
            
            <!-- Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
                <!-- Orders Stat -->
                <div class="bg-white dark:bg-slate-800 rounded-2xl p-6 shadow-xl border border-slate-100 dark:border-slate-700 hover:-translate-y-1 transition duration-300">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 rounded-xl bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center text-blue-600 dark:text-blue-400">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                        </div>
                        <span class="text-xs font-bold text-blue-600 bg-blue-50 px-2 py-1 rounded-full dark:bg-blue-900/20 dark:text-blue-300">Total Pesanan</span>
                    </div>
                    <div class="text-3xl font-black text-slate-800 dark:text-white mb-1">
                        {{ \App\Models\Transaction::where('user_id', Auth::id())->count() }}
                    </div>
                    <p class="text-slate-500 dark:text-slate-400 text-sm">Pesanan telah dibuat</p>
                </div>

                <!-- Wishlist Stat -->
                <div class="bg-white dark:bg-slate-800 rounded-2xl p-6 shadow-xl border border-slate-100 dark:border-slate-700 hover:-translate-y-1 transition duration-300">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 rounded-xl bg-pink-100 dark:bg-pink-900/30 flex items-center justify-center text-pink-600 dark:text-pink-400">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                        </div>
                        <span class="text-xs font-bold text-pink-600 bg-pink-50 px-2 py-1 rounded-full dark:bg-pink-900/20 dark:text-pink-300">Wishlist</span>
                    </div>
                    <div class="text-3xl font-black text-slate-800 dark:text-white mb-1">0</div>
                    <p class="text-slate-500 dark:text-slate-400 text-sm">Item favorit disimpan</p>
                </div>

                <!-- ToyPoints Stat -->
                <div class="bg-white dark:bg-slate-800 rounded-2xl p-6 shadow-xl border border-slate-100 dark:border-slate-700 hover:-translate-y-1 transition duration-300">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 rounded-xl bg-amber-100 dark:bg-amber-900/30 flex items-center justify-center text-amber-600 dark:text-amber-400">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <span class="text-xs font-bold text-amber-600 bg-amber-50 px-2 py-1 rounded-full dark:bg-amber-900/20 dark:text-amber-300">ToyPoints</span>
                    </div>
                    <div class="text-3xl font-black text-slate-800 dark:text-white mb-1">0</div>
                    <p class="text-slate-500 dark:text-slate-400 text-sm">Poin reward terkumpul</p>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-12">
                <a href="{{ route('products.catalog') }}" class="bg-white dark:bg-slate-800 rounded-2xl p-6 shadow-lg border border-slate-100 dark:border-slate-700 hover:shadow-xl hover:-translate-y-1 transition text-center group">
                    <div class="text-4xl mb-3">🛍️</div>
                    <div class="font-bold text-slate-800 dark:text-white group-hover:text-purple-600 transition">Belanja</div>
                </a>
                <a href="{{ route('cart.index') }}" class="bg-white dark:bg-slate-800 rounded-2xl p-6 shadow-lg border border-slate-100 dark:border-slate-700 hover:shadow-xl hover:-translate-y-1 transition text-center group">
                    <div class="text-4xl mb-3">🛒</div>
                    <div class="font-bold text-slate-800 dark:text-white group-hover:text-purple-600 transition">Keranjang</div>
                </a>
                <a href="{{ route('profile.edit') }}" class="bg-white dark:bg-slate-800 rounded-2xl p-6 shadow-lg border border-slate-100 dark:border-slate-700 hover:shadow-xl hover:-translate-y-1 transition text-center group">
                    <div class="text-4xl mb-3">👤</div>
                    <div class="font-bold text-slate-800 dark:text-white group-hover:text-purple-600 transition">Profil</div>
                </a>
                <a href="{{ route('contact') }}" class="bg-white dark:bg-slate-800 rounded-2xl p-6 shadow-lg border border-slate-100 dark:border-slate-700 hover:shadow-xl hover:-translate-y-1 transition text-center group">
                    <div class="text-4xl mb-3">💬</div>
                    <div class="font-bold text-slate-800 dark:text-white group-hover:text-purple-600 transition">Bantuan</div>
                </a>
            </div>

            <!-- Recent Orders Section -->
            <div class="bg-white dark:bg-slate-800 rounded-3xl shadow-xl overflow-hidden mb-12 border border-slate-100 dark:border-slate-700">
                <div class="p-8 border-b border-slate-100 dark:border-slate-700 flex flex-col md:flex-row justify-between items-center gap-4">
                    <h2 class="text-2xl font-black text-slate-800 dark:text-white flex items-center gap-3">
                        <span class="bg-purple-100 dark:bg-purple-900/50 text-purple-600 p-2 rounded-lg">📦</span>
                        Riwayat Pesanan
                    </h2>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-slate-50 dark:bg-slate-900/50 text-slate-500 dark:text-slate-400 uppercase text-xs font-bold tracking-wider text-left">
                            <tr>
                                <th class="p-6">Produk</th>
                                <th class="p-6">Tanggal</th>
                                <th class="p-6">Total</th>
                                <th class="p-6">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                            @forelse(\App\Models\Transaction::with('mainan')->where('user_id', Auth::id())->latest()->take(5)->get() as $transaction)
                            <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/30 transition">
                                <td class="p-6">
                                    <div class="flex items-center gap-4">
                                        @if($transaction->mainan && $transaction->mainan->gambar)
                                            <img src="{{ asset('storage/' . $transaction->mainan->gambar) }}" class="w-16 h-16 rounded-lg object-cover shadow-sm bg-slate-200">
                                        @else
                                            <div class="w-16 h-16 rounded-lg bg-slate-200 flex items-center justify-center text-xl">🎁</div>
                                        @endif
                                        <div>
                                            <h3 class="font-bold text-slate-800 dark:text-white">{{ $transaction->mainan->nama ?? 'N/A' }}</h3>
                                            <p class="text-sm text-slate-500">{{ $transaction->jumlah }} items</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="p-6 text-slate-600 dark:text-slate-300">
                                    {{ $transaction->created_at->format('d M Y') }}
                                </td>
                                <td class="p-6 font-bold text-slate-800 dark:text-white">
                                    Rp {{ number_format($transaction->total_harga, 0, ',', '.') }}
                                </td>
                                <td class="p-6">
                                    <span class="px-3 py-1 rounded-full text-xs font-bold
                                        @if($transaction->status == 'pending') bg-yellow-100 text-yellow-700 border border-yellow-200
                                        @elseif($transaction->status == 'completed' || $transaction->status == 'sukses') bg-green-100 text-green-700 border border-green-200
                                        @else bg-gray-100 text-gray-700 border border-gray-200 @endif">
                                        {{ ucfirst($transaction->status) }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="p-12 text-center">
                                    <div class="flex flex-col items-center justify-center">
                                        <div class="text-6xl mb-4 opacity-50">🛒</div>
                                        <h3 class="text-xl font-bold text-slate-400 mb-2">Belum ada pesanan</h3>
                                        <a href="{{ route('products.catalog') }}" class="text-purple-600 font-bold hover:underline">Mulai Belanja Sekarang</a>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Recommended Products -->
            <div>
                <h2 class="text-2xl font-black text-slate-800 dark:text-white mb-6 pl-2 border-l-4 border-purple-600">
                    Rekomendasi Untukmu
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
                    @foreach(\App\Models\Mainan::inRandomOrder()->take(4)->get() as $rec)
                    <a href="{{ route('products.show', $rec->id) }}" class="bg-white dark:bg-slate-800 rounded-2xl shadow-lg hover:shadow-2xl transition duration-300 overflow-hidden group border border-slate-100 dark:border-slate-700">
                        <div class="relative h-48 bg-slate-200 overflow-hidden">
                            @if($rec->gambar)
                                <img src="{{ asset('storage/' . $rec->gambar) }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-4xl">🎮</div>
                            @endif
                        </div>
                        <div class="p-4">
                            <div class="text-xs font-bold text-purple-600 mb-1 uppercase tracking-wide">{{ $rec->kategori }}</div>
                            <h3 class="font-bold text-slate-800 dark:text-white mb-2 line-clamp-1">{{ $rec->nama }}</h3>
                            <div class="flex justify-between items-center">
                                <span class="text-lg font-black text-slate-900 dark:text-white">Rp {{ number_format($rec->harga, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
