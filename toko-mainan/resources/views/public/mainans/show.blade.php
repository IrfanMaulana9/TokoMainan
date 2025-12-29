@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-slate-50 dark:bg-slate-900 py-12 transition-colors duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Breadcrumb & Back -->
        <div class="flex items-center gap-2 mb-8 text-sm text-slate-500 dark:text-slate-400">
            <a href="{{ route('products.catalog') }}" class="hover:text-purple-600 transition-colors">Katalog</a>
            <span>/</span>
            <span class="text-slate-800 dark:text-white font-semibold">{{ $mainan->nama }}</span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-start">
            
            <!-- Left Column: Image -->
            <div class="bg-white dark:bg-slate-800 rounded-3xl p-6 shadow-xl border border-slate-100 dark:border-slate-700 animate-fade-in-up">
                <div class="relative aspect-square rounded-2xl overflow-hidden bg-slate-100 dark:bg-slate-700 group">
                    @if ($mainan->gambar)
                        <img src="{{ asset('storage/' . $mainan->gambar) }}" alt="{{ $mainan->nama }}" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-8xl">🎁</div>
                    @endif
                    
                    <!-- Floating Badge -->
                    <div class="absolute top-4 right-4 bg-gradient-to-r from-orange-500 to-red-500 text-white px-4 py-2 rounded-full font-bold shadow-lg">
                        {{ $mainan->kategori }}
                    </div>
                </div>
                
                <!-- Thumbnails (Placeholder for now) -->
                <div class="grid grid-cols-4 gap-4 mt-6">
                    @for($i=0; $i<4; $i++)
                        <div class="aspect-square rounded-xl bg-slate-100 dark:bg-slate-700 cursor-pointer hover:ring-2 hover:ring-purple-500 transition-all opacity-50 hover:opacity-100"></div>
                    @endfor
                </div>
            </div>

            <!-- Right Column: Details -->
            <div class="space-y-8 animate-fade-in-up delay-100">
                <div>
                    <h1 class="text-4xl md:text-5xl font-black text-slate-800 dark:text-white mb-4 leading-tight">{{ $mainan->nama }}</h1>
                    <div class="flex items-center gap-4 mb-6">
                        <div class="flex text-yellow-400 text-xl">
                            ★★★★★
                        </div>
                        <span class="text-slate-400">|</span>
                        <span class="text-slate-500 dark:text-slate-400">Terjual 100+</span>
                    </div>
                    
                    <div class="flex items-end gap-3 mb-6">
                        <span class="text-5xl font-black text-transparent bg-clip-text bg-gradient-to-r from-purple-600 to-pink-600">
                            Rp {{ number_format($mainan->harga, 0, ',', '.') }}
                        </span>
                    </div>
                    
                    <p class="text-lg text-slate-600 dark:text-slate-300 leading-relaxed">
                        {{ $mainan->deskripsi }}
                    </p>
                </div>

                <hr class="border-slate-200 dark:border-slate-700">

                <div class="space-y-6">
                    <!-- Stock Status -->
                    <div class="flex items-center justify-between p-4 bg-slate-50 dark:bg-slate-800/50 rounded-xl border border-slate-100 dark:border-slate-700">
                        <span class="font-bold text-slate-700 dark:text-slate-300">Stok Tersedia</span>
                        <span class="font-bold {{ $mainan->stok > 5 ? 'text-green-500' : 'text-red-500' }}">
                            {{ $mainan->stok }} Unit
                        </span>
                    </div>

                    <!-- Action Buttons -->
                    @if($mainan->stok > 0)
                        <div class="grid grid-cols-2 gap-4">
                            <!-- Add to Cart -->
                             <form action="{{ route('cart.add', $mainan->id) }}" method="POST" class="w-full">
                                @csrf
                                <input type="hidden" name="jumlah" value="1">
                                <button type="submit" class="w-full py-4 px-6 rounded-xl border-2 border-purple-600 text-purple-600 dark:text-purple-400 font-bold hover:bg-purple-50 dark:hover:bg-purple-900/20 transition-all duration-300 flex items-center justify-center gap-2">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                    + Keranjang
                                </button>
                            </form>

                            <!-- Direct Buy / Checkout (Usually goes to cart or checkout process, let's trigger cart modal logic or similar if needed, but for now specific flow) -->
                             <!-- Since 'buy.store' is for direct purchase confirmation page, we link there? No, usually 'buy' button adds to cart then goes to checkout or goes to a direct checkout page. 
                                  Checking routes: Route::get('/buy/{mainan}', [TransactionController::class, 'show'])->name('buy.show'); -> This returns `public.checkout` view (confirmation page).
                                  So this button should go to that route.
                              -->
                            <a href="{{ route('buy.show', $mainan->id) }}" class="w-full py-4 px-6 rounded-xl bg-gradient-to-r from-purple-600 to-pink-600 text-white font-bold hover:from-purple-700 hover:to-pink-700 shadow-lg hover:shadow-purple-500/50 transform hover:-translate-y-1 transition-all duration-300 flex items-center justify-center gap-2">
                                Beli Sekarang
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                            </a>
                        </div>
                    @else
                         <button disabled class="w-full py-4 rounded-xl bg-slate-200 dark:bg-slate-700 text-slate-400 font-bold cursor-not-allowed">
                            Stok Habis
                        </button>
                    @endif
                </div>

                <!-- Features/Guarantee -->
                <div class="grid grid-cols-3 gap-4 pt-4">
                    <div class="text-center p-4 rounded-xl bg-slate-50 dark:bg-slate-800/50">
                        <div class="text-2xl mb-2">🚀</div>
                        <div class="text-xs font-bold text-slate-600 dark:text-slate-400">Pengiriman Cepat</div>
                    </div>
                    <div class="text-center p-4 rounded-xl bg-slate-50 dark:bg-slate-800/50">
                        <div class="text-2xl mb-2">🛡️</div>
                        <div class="text-xs font-bold text-slate-600 dark:text-slate-400">Garansi Asli</div>
                    </div>
                    <div class="text-center p-4 rounded-xl bg-slate-50 dark:bg-slate-800/50">
                        <div class="text-2xl mb-2">💳</div>
                        <div class="text-xs font-bold text-slate-600 dark:text-slate-400">Pembayaran Aman</div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Related Products Section (Mockup) -->
        <div class="mt-24">
            <h2 class="text-3xl font-bold text-slate-800 dark:text-white mb-8">Produk Sejenis</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
                <!-- Fetch random products excluding current -->
                @foreach(\App\Models\Mainan::where('id', '!=', $mainan->id)->inRandomOrder()->take(4)->get() as $related)
                <a href="{{ route('buy.show', $related->id) }}" class="group bg-white dark:bg-slate-800 rounded-2xl p-4 border border-slate-100 dark:border-slate-700 shadow-lg hover:shadow-xl transition-all duration-300">
                    <div class="aspect-square rounded-xl bg-slate-100 overflow-hidden mb-4">
                        @if($related->gambar)
                            <img src="{{ asset('storage/' . $related->gambar) }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-2xl">🎁</div>
                        @endif
                    </div>
                    <h3 class="font-bold text-slate-800 dark:text-white mb-1 line-clamp-1 group-hover:text-purple-600 transition-colors">{{ $related->nama }}</h3>
                    <p class="text-purple-600 font-bold">Rp {{ number_format($related->harga, 0, ',', '.') }}</p>
                </a>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
