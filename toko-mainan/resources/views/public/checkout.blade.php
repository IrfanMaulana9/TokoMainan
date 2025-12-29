@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-slate-50 dark:bg-slate-900 py-12 transition-colors duration-300">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="text-center mb-10">
            <h1 class="text-3xl md:text-4xl font-black text-slate-800 dark:text-white mb-2">
                Konfirmasi Pembelian
            </h1>
            <p class="text-slate-500 dark:text-slate-400">
                Selesaikan pesanan Anda dengan aman dan cepat.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            
            <!-- Left: Product Card -->
            <div class="bg-white dark:bg-slate-800 rounded-3xl p-6 shadow-xl border border-slate-100 dark:border-slate-700">
                <div class="aspect-square rounded-2xl overflow-hidden bg-slate-100 dark:bg-slate-700 mb-6">
                    @if ($mainan->gambar)
                        <img src="{{ asset('storage/' . $mainan->gambar) }}" alt="{{ $mainan->nama }}" class="w-full h-full object-contain">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-8xl">🎁</div>
                    @endif
                </div>
                
                <h2 class="text-2xl font-black text-slate-800 dark:text-white mb-3">{{ $mainan->nama }}</h2>
                
                <div class="flex items-center gap-4 mb-4">
                    <span class="text-3xl font-black text-transparent bg-clip-text bg-gradient-to-r from-purple-600 to-pink-600">
                        Rp {{ number_format($mainan->harga, 0, ',', '.') }}
                    </span>
                </div>
                
                <div class="flex items-center gap-4 text-sm">
                    <span class="px-3 py-1 rounded-full bg-purple-100 dark:bg-purple-900/30 text-purple-700 dark:text-purple-300 font-bold">
                        {{ $mainan->kategori }}
                    </span>
                    <span class="text-slate-500 dark:text-slate-400">
                        Stok: <span class="font-bold {{ $mainan->stok > 5 ? 'text-green-600' : 'text-red-500' }}">{{ $mainan->stok }}</span>
                    </span>
                </div>

                @if($mainan->deskripsi)
                <div class="mt-6 pt-6 border-t border-slate-100 dark:border-slate-700">
                    <h3 class="font-bold text-slate-700 dark:text-slate-300 mb-2">Deskripsi Produk</h3>
                    <p class="text-slate-500 dark:text-slate-400 text-sm leading-relaxed">{{ $mainan->deskripsi }}</p>
                </div>
                @endif
            </div>

            <!-- Right: Order Form -->
            <div class="bg-white dark:bg-slate-800 rounded-3xl p-8 shadow-xl border border-slate-100 dark:border-slate-700 relative overflow-hidden">
                
                <!-- Decorative Gradient Line -->
                <div class="absolute top-0 left-0 w-full h-2 bg-gradient-to-r from-purple-500 to-pink-500"></div>

                <h3 class="text-xl font-black text-slate-800 dark:text-white mb-6">Data Pengiriman</h3>

                <form action="{{ route('buy.store') }}" method="POST" class="space-y-6">
                    @csrf
                    <input type="hidden" name="mainan_id" value="{{ $mainan->id }}">
                    <input type="hidden" name="harga" value="{{ $mainan->harga }}">
                    <input type="hidden" name="jumlah" value="1">
                    
                    <!-- Nama Pembeli -->
                    <div class="space-y-2">
                        <label for="nama_pembeli" class="block text-sm font-bold text-slate-700 dark:text-slate-300">Nama Lengkap</label>
                        <input type="text" name="nama_pembeli" id="nama_pembeli" 
                               class="w-full px-4 py-3.5 rounded-xl bg-slate-50 dark:bg-slate-700/50 border-2 border-slate-200 dark:border-slate-600 focus:border-purple-500 focus:ring-purple-500/20 dark:text-white transition-all font-medium" 
                               value="{{ Auth::user()->name }}" required>
                    </div>

                    <!-- Alamat Pengiriman -->
                    <div class="space-y-2">
                        <label for="alamat_pembeli" class="block text-sm font-bold text-slate-700 dark:text-slate-300">Alamat Pengiriman</label>
                        <textarea name="alamat_pembeli" id="alamat_pembeli" rows="4" 
                                  class="w-full px-4 py-3.5 rounded-xl bg-slate-50 dark:bg-slate-700/50 border-2 border-slate-200 dark:border-slate-600 focus:border-purple-500 focus:ring-purple-500/20 dark:text-white transition-all font-medium" 
                                  required>{{ Auth::user()->alamat }}</textarea>
                    </div>

                    <!-- Order Summary -->
                    <div class="p-4 bg-slate-50 dark:bg-slate-700/30 rounded-xl border border-slate-200 dark:border-slate-600">
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-slate-600 dark:text-slate-400">Subtotal</span>
                            <span class="font-bold text-slate-800 dark:text-white">Rp {{ number_format($mainan->harga, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-slate-600 dark:text-slate-400">Ongkos Kirim</span>
                            <span class="font-bold text-green-600">Gratis</span>
                        </div>
                        <hr class="my-3 border-slate-200 dark:border-slate-600">
                        <div class="flex justify-between items-center">
                            <span class="font-bold text-slate-800 dark:text-white">Total</span>
                            <span class="text-2xl font-black text-transparent bg-clip-text bg-gradient-to-r from-purple-600 to-pink-600">Rp {{ number_format($mainan->harga, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="w-full py-4 bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-700 hover:to-pink-700 text-white text-lg font-bold rounded-xl shadow-lg shadow-purple-500/30 transform hover:-translate-y-1 transition-all duration-300 flex items-center justify-center gap-2">
                        <span>Konfirmasi & Pesan Sekarang</span>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
