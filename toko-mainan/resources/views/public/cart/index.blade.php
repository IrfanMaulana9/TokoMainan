@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-white dark:bg-slate-900 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-2">Keranjang Belanja</h1>
            <p class="text-gray-600 dark:text-gray-400">Periksa dan kelola produk Anda sebelum checkout</p>
        </div>

        @if ($cartItems->isEmpty())
            <!-- Empty Cart -->
            <div class="bg-white dark:bg-slate-800 rounded-lg shadow-lg p-12 text-center">
                <div class="text-6xl mb-4">🛒</div>
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">Keranjang Anda Kosong</h2>
                <p class="text-gray-600 dark:text-gray-400 mb-6">Mulai berbelanja dan tambahkan produk ke keranjang Anda</p>
                <a href="{{ route('products.catalog') }}" class="inline-block bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-700 hover:to-pink-700 text-white font-bold py-3 px-8 rounded-lg transition duration-300">
                    Lanjutkan Belanja
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Cart Items -->
                <div class="lg:col-span-2">
                    <div class="bg-white dark:bg-slate-800 rounded-lg shadow-lg overflow-hidden">
                        @foreach ($cartItems as $item)
                            <div class="border-b border-gray-200 dark:border-slate-700 p-6 hover:bg-gray-50 dark:hover:bg-slate-700/50 transition duration-300">
                                <div class="flex gap-6">
                                    <!-- Product Image -->
                                    <div class="flex-shrink-0">
                                        @if ($item->mainan->gambar)
                                            <img src="{{ asset('storage/' . $item->mainan->gambar) }}" alt="{{ $item->mainan->nama }}" class="w-24 h-24 object-cover rounded-lg">
                                        @else
                                            <div class="w-24 h-24 bg-gray-200 dark:bg-slate-700 rounded-lg flex items-center justify-center">
                                                <span class="text-2xl">📦</span>
                                            </div>
                                        @endif
                                    </div>

                                    <!-- Product Details -->
                                    <div class="flex-grow">
                                        <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">{{ $item->mainan->nama }}</h3>
                                        <p class="text-gray-600 dark:text-gray-400 text-sm mb-4">{{ Str::limit($item->mainan->deskripsi, 100) }}</p>

                                        <div class="flex items-center justify-between">
                                            <div class="text-2xl font-bold text-purple-600 dark:text-purple-400">
                                                Rp {{ number_format($item->mainan->harga, 0, ',', '.') }}
                                            </div>

                                            <!-- Quantity Controls -->
                                            <form action="{{ route('cart.update', $item) }}" method="POST" class="flex items-center gap-2">
                                                @csrf
                                                @method('PATCH')
                                                <button type="button" onclick="decreaseQty(this)" class="bg-gray-200 dark:bg-slate-700 hover:bg-gray-300 dark:hover:bg-slate-600 text-gray-900 dark:text-white font-bold py-1 px-3 rounded transition duration-300">-</button>
                                                <input type="number" name="jumlah" value="{{ $item->jumlah }}" min="1" max="{{ $item->mainan->stok }}" class="w-16 text-center border border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white rounded py-1" onchange="this.form.submit()">
                                                <button type="button" onclick="increaseQty(this)" class="bg-gray-200 dark:bg-slate-700 hover:bg-gray-300 dark:hover:bg-slate-600 text-gray-900 dark:text-white font-bold py-1 px-3 rounded transition duration-300">+</button>
                                            </form>
                                        </div>
                                    </div>

                                    <!-- Remove Button -->
                                    <div class="flex-shrink-0">
                                        <form action="{{ route('cart.remove', $item) }}" method="POST" onsubmit="return confirm('Hapus produk ini dari keranjang?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 dark:text-red-400 hover:text-red-800 dark:hover:text-red-300 font-bold transition duration-300">
                                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </div>

                                <!-- Subtotal -->
                                <div class="mt-4 pt-4 border-t border-gray-200 dark:border-slate-700 text-right">
                                    <p class="text-gray-600 dark:text-gray-400">Subtotal: <span class="font-bold text-gray-900 dark:text-white">Rp {{ number_format($item->mainan->harga * $item->jumlah, 0, ',', '.') }}</span></p>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Continue Shopping Button -->
                    <div class="mt-6">
                        <a href="{{ route('products.catalog') }}" class="inline-block text-purple-600 dark:text-purple-400 hover:text-purple-800 dark:hover:text-purple-300 font-bold transition duration-300">
                            ← Lanjutkan Belanja
                        </a>
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="lg:col-span-1">
                    <div class="bg-white dark:bg-slate-800 rounded-lg shadow-lg p-6 sticky top-24">
                        <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-6">Ringkasan Pesanan</h2>

                        <div class="space-y-4 mb-6 pb-6 border-b border-gray-200 dark:border-slate-700">
                            <div class="flex justify-between text-gray-600 dark:text-gray-400">
                                <span>Subtotal</span>
                                <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between text-gray-600 dark:text-gray-400">
                                <span>Ongkir</span>
                                <span>Rp 0</span>
                            </div>
                            <div class="flex justify-between text-gray-600 dark:text-gray-400">
                                <span>Pajak</span>
                                <span>Rp 0</span>
                            </div>
                        </div>

                        <div class="flex justify-between items-center mb-6">
                            <span class="text-lg font-bold text-gray-900 dark:text-white">Total</span>
                            <span class="text-3xl font-bold text-purple-600 dark:text-purple-400">Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>

                        <a href="{{ route('checkout.cart') }}" class="w-full bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-700 hover:to-pink-700 text-white font-bold py-3 px-4 rounded-lg transition duration-300 text-center block mb-3">
                            Lanjut ke Checkout
                        </a>

                        <form action="{{ route('cart.clear') }}" method="POST" onsubmit="return confirm('Kosongkan seluruh keranjang?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full border-2 border-red-600 dark:border-red-400 text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20 font-bold py-3 px-4 rounded-lg transition duration-300">
                                Kosongkan Keranjang
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>

<script>
function increaseQty(btn) {
    const input = btn.previousElementSibling;
    input.value = parseInt(input.value) + 1;
}

function decreaseQty(btn) {
    const input = btn.nextElementSibling;
    if (parseInt(input.value) > 1) {
        input.value = parseInt(input.value) - 1;
    }
}
</script>
@endsection
