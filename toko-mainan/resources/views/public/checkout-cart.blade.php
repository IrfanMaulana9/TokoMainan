@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 py-12">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-12">
            <h1 class="text-4xl md:text-5xl font-black text-white mb-3">Checkout</h1>
            <p class="text-lg text-slate-300">Selesaikan pembelian Anda dengan aman dan mudah</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Checkout Form -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Error Alert -->
                <div id="errorAlert" class="hidden bg-red-900/20 border border-red-500 rounded-xl p-4 mb-4">
                    <div class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-red-400 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                        </svg>
                        <div>
                            <h3 class="font-semibold text-red-400">Terjadi Kesalahan</h3>
                            <p id="errorMessage" class="text-red-300 text-sm mt-1"></p>
                        </div>
                    </div>
                </div>

                <!-- Success Alert -->
                <div id="successAlert" class="hidden bg-green-900/20 border border-green-500 rounded-xl p-4 mb-4">
                    <div class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-green-400 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                        </svg>
                        <div>
                            <h3 class="font-semibold text-green-400">Berhasil</h3>
                            <p id="successMessage" class="text-green-300 text-sm mt-1"></p>
                        </div>
                    </div>
                </div>

                <form id="checkoutForm" class="space-y-6" method="POST" action="{{ route('payment.confirm') }}">
                    @csrf

                    <!-- Buyer Information -->
                    <div class="bg-slate-800/50 backdrop-blur-sm border border-slate-700 rounded-2xl shadow-2xl p-8 hover:border-slate-600 transition duration-300">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-10 h-10 bg-gradient-to-br from-purple-500 to-pink-500 rounded-lg flex items-center justify-center">
                                <span class="text-white font-bold">1</span>
                            </div>
                            <h2 class="text-2xl font-bold text-white">Informasi Pembeli</h2>
                        </div>

                        <div class="space-y-4">
                            <div>
                                <label for="nama_pembeli" class="block text-sm font-semibold text-slate-300 mb-2">Nama Lengkap</label>
                                <input type="text" name="nama_pembeli" id="nama_pembeli" value="{{ Auth::user()->name }}" required class="w-full px-4 py-3 bg-slate-700/50 border border-slate-600 text-white rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition duration-300 placeholder-slate-400" placeholder="Masukkan nama lengkap Anda">
                                <span class="text-red-400 text-sm mt-1 hidden" id="nama_pembeli_error"></span>
                            </div>

                            <div>
                                <label for="alamat_pembeli" class="block text-sm font-semibold text-slate-300 mb-2">Alamat Pengiriman</label>
                                <textarea name="alamat_pembeli" id="alamat_pembeli" rows="4" required class="w-full px-4 py-3 bg-slate-700/50 border border-slate-600 text-white rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition duration-300 placeholder-slate-400" placeholder="Masukkan alamat pengiriman lengkap Anda">{{ Auth::user()->alamat ?? '' }}</textarea>
                                <span class="text-red-400 text-sm mt-1 hidden" id="alamat_pembeli_error"></span>
                            </div>
                        </div>
                    </div>

                    <!-- Payment Method Selection -->
                    <div class="bg-slate-800/50 backdrop-blur-sm border border-slate-700 rounded-2xl shadow-2xl p-8 hover:border-slate-600 transition duration-300">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-10 h-10 bg-gradient-to-br from-purple-500 to-pink-500 rounded-lg flex items-center justify-center">
                                <span class="text-white font-bold">2</span>
                            </div>
                            <h2 class="text-2xl font-bold text-white">Metode Pembayaran</h2>
                        </div>

                        <!-- Main Payment Methods -->
                        <div class="space-y-3 mb-6" id="mainPaymentMethods">
                            <!-- Card Payment -->
                            <label class="flex items-center p-4 bg-slate-700/30 border-2 border-slate-600 rounded-xl cursor-pointer hover:border-purple-500 hover:bg-slate-700/50 transition duration-300 group payment-method-main" data-method="card">
                                <input type="radio" name="payment_method_category" value="card" checked class="w-5 h-5 text-purple-600 cursor-pointer">
                                <div class="ml-4 flex-1">
                                    <div class="flex items-center gap-2">
                                        <svg class="w-6 h-6 text-purple-400" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M4 4a2 2 0 00-2 2v4a2 2 0 002 2V6h10a2 2 0 00-2-2H4zm12 4v4a2 2 0 01-2 2H4v2a2 2 0 002 2h12a2 2 0 002-2v-6a2 2 0 00-2-2z" />
                                        </svg>
                                        <span class="font-bold text-white group-hover:text-purple-400 transition">Kartu Kredit/Debit</span>
                                    </div>
                                    <p class="text-sm text-slate-400 mt-1">Visa, Mastercard, atau kartu debit lainnya</p>
                                </div>
                                <svg class="w-5 h-5 text-slate-400 group-hover:text-purple-400 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </label>

                            <!-- E-Wallet -->
                            <label class="flex items-center p-4 bg-slate-700/30 border-2 border-slate-600 rounded-xl cursor-pointer hover:border-blue-500 hover:bg-slate-700/50 transition duration-300 group payment-method-main" data-method="ewallet">
                                <input type="radio" name="payment_method_category" value="ewallet" class="w-5 h-5 text-blue-600 cursor-pointer">
                                <div class="ml-4 flex-1">
                                    <div class="flex items-center gap-2">
                                        <svg class="w-6 h-6 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M4 4a2 2 0 00-2 2v4a2 2 0 002 2V6h10a2 2 0 00-2-2H4zm12 4v4a2 2 0 01-2 2H4v2a2 2 0 002 2h12a2 2 0 002-2v-6a2 2 0 00-2-2z" clip-rule="evenodd" />
                                        </svg>
                                        <span class="font-bold text-white group-hover:text-blue-400 transition">E-Wallet</span>
                                    </div>
                                    <p class="text-sm text-slate-400 mt-1">GoPay, Dana, OVO, ShopeePay, dan lainnya</p>
                                </div>
                                <svg class="w-5 h-5 text-slate-400 group-hover:text-blue-400 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </label>

                            <!-- Bank Transfer -->
                            <label class="flex items-center p-4 bg-slate-700/30 border-2 border-slate-600 rounded-xl cursor-pointer hover:border-green-500 hover:bg-slate-700/50 transition duration-300 group payment-method-main" data-method="bank_transfer">
                                <input type="radio" name="payment_method_category" value="bank_transfer" class="w-5 h-5 text-green-600 cursor-pointer">
                                <div class="ml-4 flex-1">
                                    <div class="flex items-center gap-2">
                                        <svg class="w-6 h-6 text-green-400" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z" />
                                        </svg>
                                        <span class="font-bold text-white group-hover:text-green-400 transition">Transfer Bank</span>
                                    </div>
                                    <p class="text-sm text-slate-400 mt-1">Transfer langsung dari rekening bank Anda</p>
                                </div>
                                <svg class="w-5 h-5 text-slate-400 group-hover:text-green-400 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </label>

                            <!-- Installment -->
                            <label class="flex items-center p-4 bg-slate-700/30 border-2 border-slate-600 rounded-xl cursor-pointer hover:border-orange-500 hover:bg-slate-700/50 transition duration-300 group payment-method-main" data-method="installment">
                                <input type="radio" name="payment_method_category" value="installment" class="w-5 h-5 text-orange-600 cursor-pointer">
                                <div class="ml-4 flex-1">
                                    <div class="flex items-center gap-2">
                                        <svg class="w-6 h-6 text-orange-400" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M4 4a2 2 0 00-2 2v4a2 2 0 002 2V6h10a2 2 0 00-2-2H4zm12 4v4a2 2 0 01-2 2H4v2a2 2 0 002 2h12a2 2 0 002-2v-6a2 2 0 00-2-2z" clip-rule="evenodd" />
                                        </svg>
                                        <span class="font-bold text-white group-hover:text-orange-400 transition">Cicilan 0%</span>
                                    </div>
                                    <p class="text-sm text-slate-400 mt-1">Cicilan tanpa bunga untuk pembelian tertentu</p>
                                </div>
                                <svg class="w-5 h-5 text-slate-400 group-hover:text-orange-400 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </label>
                        </div>

                        <!-- Sub Payment Methods Container -->
                        <div id="subPaymentMethodsContainer" class="hidden">
                            <!-- E-Wallet Sub Methods -->
                            <div id="ewallet-submethods" class="hidden space-y-3 mb-6 pb-6 border-t border-slate-700">
                                <h3 class="text-sm font-semibold text-slate-300 mt-6 mb-4">Pilih E-Wallet Anda:</h3>
                                <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                                    <label class="flex items-center p-3 bg-slate-700/30 border-2 border-slate-600 rounded-lg cursor-pointer hover:border-blue-500 hover:bg-slate-700/50 transition duration-300 group">
                                        <input type="radio" name="payment_method" value="gopay" class="w-4 h-4 text-blue-600 cursor-pointer">
                                        <div class="ml-3 flex-1">
                                            <span class="font-semibold text-white text-sm group-hover:text-blue-400 transition">GoPay</span>
                                        </div>
                                    </label>
                                    <label class="flex items-center p-3 bg-slate-700/30 border-2 border-slate-600 rounded-lg cursor-pointer hover:border-blue-500 hover:bg-slate-700/50 transition duration-300 group">
                                        <input type="radio" name="payment_method" value="dana" class="w-4 h-4 text-blue-600 cursor-pointer">
                                        <div class="ml-3 flex-1">
                                            <span class="font-semibold text-white text-sm group-hover:text-blue-400 transition">Dana</span>
                                        </div>
                                    </label>
                                    <label class="flex items-center p-3 bg-slate-700/30 border-2 border-slate-600 rounded-lg cursor-pointer hover:border-blue-500 hover:bg-slate-700/50 transition duration-300 group">
                                        <input type="radio" name="payment_method" value="ovo" class="w-4 h-4 text-blue-600 cursor-pointer">
                                        <div class="ml-3 flex-1">
                                            <span class="font-semibold text-white text-sm group-hover:text-blue-400 transition">OVO</span>
                                        </div>
                                    </label>
                                    <label class="flex items-center p-3 bg-slate-700/30 border-2 border-slate-600 rounded-lg cursor-pointer hover:border-blue-500 hover:bg-slate-700/50 transition duration-300 group">
                                        <input type="radio" name="payment_method" value="shopeepay" class="w-4 h-4 text-blue-600 cursor-pointer">
                                        <div class="ml-3 flex-1">
                                            <span class="font-semibold text-white text-sm group-hover:text-blue-400 transition">ShopeePay</span>
                                        </div>
                                    </label>
                                    <label class="flex items-center p-3 bg-slate-700/30 border-2 border-slate-600 rounded-lg cursor-pointer hover:border-blue-500 hover:bg-slate-700/50 transition duration-300 group">
                                        <input type="radio" name="payment_method" value="linkaja" class="w-4 h-4 text-blue-600 cursor-pointer">
                                        <div class="ml-3 flex-1">
                                            <span class="font-semibold text-white text-sm group-hover:text-blue-400 transition">LinkAja</span>
                                        </div>
                                    </label>
                                    <label class="flex items-center p-3 bg-slate-700/30 border-2 border-slate-600 rounded-lg cursor-pointer hover:border-blue-500 hover:bg-slate-700/50 transition duration-300 group">
                                        <input type="radio" name="payment_method" value="gcash" class="w-4 h-4 text-blue-600 cursor-pointer">
                                        <div class="ml-3 flex-1">
                                            <span class="font-semibold text-white text-sm group-hover:text-blue-400 transition">GCash</span>
                                        </div>
                                    </label>
                                </div>
                            </div>

                            <!-- Bank Transfer Sub Methods -->
                            <div id="bank_transfer-submethods" class="hidden space-y-3 mb-6 pb-6 border-t border-slate-700">
                                <h3 class="text-sm font-semibold text-slate-300 mt-6 mb-4">Pilih Bank Anda:</h3>
                                <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                                    <label class="flex items-center p-3 bg-slate-700/30 border-2 border-slate-600 rounded-lg cursor-pointer hover:border-green-500 hover:bg-slate-700/50 transition duration-300 group">
                                        <input type="radio" name="payment_method" value="bca" class="w-4 h-4 text-green-600 cursor-pointer">
                                        <div class="ml-3 flex-1">
                                            <span class="font-semibold text-white text-sm group-hover:text-green-400 transition">BCA</span>
                                        </div>
                                    </label>
                                    <label class="flex items-center p-3 bg-slate-700/30 border-2 border-slate-600 rounded-lg cursor-pointer hover:border-green-500 hover:bg-slate-700/50 transition duration-300 group">
                                        <input type="radio" name="payment_method" value="mandiri" class="w-4 h-4 text-green-600 cursor-pointer">
                                        <div class="ml-3 flex-1">
                                            <span class="font-semibold text-white text-sm group-hover:text-green-400 transition">Mandiri</span>
                                        </div>
                                    </label>
                                    <label class="flex items-center p-3 bg-slate-700/30 border-2 border-slate-600 rounded-lg cursor-pointer hover:border-green-500 hover:bg-slate-700/50 transition duration-300 group">
                                        <input type="radio" name="payment_method" value="bni" class="w-4 h-4 text-green-600 cursor-pointer">
                                        <div class="ml-3 flex-1">
                                            <span class="font-semibold text-white text-sm group-hover:text-green-400 transition">BNI</span>
                                        </div>
                                    </label>
                                    <label class="flex items-center p-3 bg-slate-700/30 border-2 border-slate-600 rounded-lg cursor-pointer hover:border-green-500 hover:bg-slate-700/50 transition duration-300 group">
                                        <input type="radio" name="payment_method" value="cimb" class="w-4 h-4 text-green-600 cursor-pointer">
                                        <div class="ml-3 flex-1">
                                            <span class="font-semibold text-white text-sm group-hover:text-green-400 transition">CIMB Niaga</span>
                                        </div>
                                    </label>
                                    <label class="flex items-center p-3 bg-slate-700/30 border-2 border-slate-600 rounded-lg cursor-pointer hover:border-green-500 hover:bg-slate-700/50 transition duration-300 group">
                                        <input type="radio" name="payment_method" value="permata" class="w-4 h-4 text-green-600 cursor-pointer">
                                        <div class="ml-3 flex-1">
                                            <span class="font-semibold text-white text-sm group-hover:text-green-400 transition">Permata</span>
                                        </div>
                                    </label>
                                    <label class="flex items-center p-3 bg-slate-700/30 border-2 border-slate-600 rounded-lg cursor-pointer hover:border-green-500 hover:bg-slate-700/50 transition duration-300 group">
                                        <input type="radio" name="payment_method" value="bri" class="w-4 h-4 text-green-600 cursor-pointer">
                                        <div class="ml-3 flex-1">
                                            <span class="font-semibold text-white text-sm group-hover:text-green-400 transition">BRI</span>
                                        </div>
                                    </label>
                                </div>
                            </div>

                            <!-- Installment Sub Methods -->
                            <div id="installment-submethods" class="hidden space-y-3 mb-6 pb-6 border-t border-slate-700">
                                <h3 class="text-sm font-semibold text-slate-300 mt-6 mb-4">Pilih Tenor Cicilan:</h3>
                                <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                                    <label class="flex items-center p-3 bg-slate-700/30 border-2 border-slate-600 rounded-lg cursor-pointer hover:border-orange-500 hover:bg-slate-700/50 transition duration-300 group">
                                        <input type="radio" name="payment_method" value="installment_3" class="w-4 h-4 text-orange-600 cursor-pointer">
                                        <div class="ml-3 flex-1">
                                            <span class="font-semibold text-white text-sm group-hover:text-orange-400 transition">3 Bulan</span>
                                        </div>
                                    </label>
                                    <label class="flex items-center p-3 bg-slate-700/30 border-2 border-slate-600 rounded-lg cursor-pointer hover:border-orange-500 hover:bg-slate-700/50 transition duration-300 group">
                                        <input type="radio" name="payment_method" value="installment_6" class="w-4 h-4 text-orange-600 cursor-pointer">
                                        <div class="ml-3 flex-1">
                                            <span class="font-semibold text-white text-sm group-hover:text-orange-400 transition">6 Bulan</span>
                                        </div>
                                    </label>
                                    <label class="flex items-center p-3 bg-slate-700/30 border-2 border-slate-600 rounded-lg cursor-pointer hover:border-orange-500 hover:bg-slate-700/50 transition duration-300 group">
                                        <input type="radio" name="payment_method" value="installment_12" class="w-4 h-4 text-orange-600 cursor-pointer">
                                        <div class="ml-3 flex-1">
                                            <span class="font-semibold text-white text-sm group-hover:text-orange-400 transition">12 Bulan</span>
                                        </div>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Card Element (shown only for card payment) -->
                        <div id="cardPaymentSection" class="mt-6 pt-6 border-t border-slate-700">
                            <label class="block text-sm font-semibold text-slate-300 mb-3">Detail Kartu</label>
                            <div id="card-element" class="border border-slate-600 rounded-lg p-4 bg-slate-700/30"></div>
                            <div id="card-errors" class="text-red-400 text-sm mt-2 hidden"></div>
                        </div>
                    </div>

                    <!-- Order Items -->
                    <div class="bg-slate-800/50 backdrop-blur-sm border border-slate-700 rounded-2xl shadow-2xl p-8 hover:border-slate-600 transition duration-300">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-10 h-10 bg-gradient-to-br from-purple-500 to-pink-500 rounded-lg flex items-center justify-center">
                                <span class="text-white font-bold">3</span>
                            </div>
                            <h2 class="text-2xl font-bold text-white">Produk yang Dipesan</h2>
                        </div>

                        <div class="space-y-4">
                            @foreach ($cartItems as $item)
                                <div class="flex items-center justify-between pb-4 border-b border-slate-700 last:border-b-0">
                                    <div class="flex items-center gap-4">
                                        @if ($item->mainan->gambar)
                                            <img src="{{ asset('storage/' . $item->mainan->gambar) }}" alt="{{ $item->mainan->nama }}" class="w-16 h-16 object-cover rounded-lg">
                                        @else
                                            <div class="w-16 h-16 bg-slate-700 rounded-lg flex items-center justify-center">
                                                <span class="text-xl">📦</span>
                                            </div>
                                        @endif
                                        <div>
                                            <h3 class="font-bold text-white">{{ $item->mainan->nama }}</h3>
                                            <p class="text-sm text-slate-400">Qty: {{ $item->jumlah }}</p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <p class="font-bold text-white">Rp {{ number_format($item->mainan->harga * $item->jumlah, 0, ',', '.') }}</p>
                                        <p class="text-sm text-slate-400">Rp {{ number_format($item->mainan->harga, 0, ',', '.') }} x {{ $item->jumlah }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" id="submitBtn" class="w-full bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-700 hover:to-pink-700 text-white font-bold py-4 px-6 rounded-xl transition duration-300 text-lg disabled:opacity-50 disabled:cursor-not-allowed shadow-2xl hover:shadow-purple-500/50">
                        <span id="submitText">Bayar Rp {{ number_format($total, 0, ',', '.') }}</span>
                        <span id="submitLoading" class="hidden">
                            <svg class="inline-block w-5 h-5 mr-2 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            Memproses...
                        </span>
                    </button>
                </form>
            </div>

            <!-- Order Summary Sidebar -->
            <div class="lg:col-span-1">
                <div class="bg-slate-800/50 backdrop-blur-sm border border-slate-700 rounded-2xl shadow-2xl p-8 sticky top-24 hover:border-slate-600 transition duration-300">
                    <h2 class="text-2xl font-bold text-white mb-6">Ringkasan Pesanan</h2>

                    <div class="space-y-3 mb-6 pb-6 border-b border-slate-700 max-h-64 overflow-y-auto">
                        @foreach ($cartItems as $item)
                            <div class="flex justify-between text-sm text-slate-300">
                                <span>{{ $item->mainan->nama }} x{{ $item->jumlah }}</span>
                                <span class="font-semibold text-white">Rp {{ number_format($item->mainan->harga * $item->jumlah, 0, ',', '.') }}</span>
                            </div>
                        @endforeach
                    </div>

                    <div class="space-y-3 mb-6 pb-6 border-t border-slate-700">
                        <div class="flex justify-between text-slate-300">
                            <span>Subtotal</span>
                            <span class="font-semibold text-white">Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-slate-300">
                            <span>Ongkir</span>
                            <span class="font-semibold text-white">Rp 0</span>
                        </div>
                        <div class="flex justify-between text-slate-300">
                            <span>Pajak</span>
                            <span class="font-semibold text-white">Rp 0</span>
                        </div>
                    </div>

                    <div class="flex justify-between items-center mb-6">
                        <span class="text-lg font-bold text-slate-300">Total</span>
                        <span class="text-3xl font-black bg-gradient-to-r from-purple-400 to-pink-400 bg-clip-text text-transparent">Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>

                    <!-- Security Badge -->
                    <div class="bg-slate-700/50 border border-slate-600 rounded-lg p-4">
                        <div class="flex items-center gap-2 text-sm text-slate-300">
                            <svg class="w-5 h-5 text-green-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.293 9.707a1 1 0 010-1.414l4-4a1 1 0 111.414 1.414L7.414 9l3.293 3.293a1 1 0 11-1.414 1.414l-4-4z" clip-rule="evenodd" />
                            </svg>
                            Pembayaran aman dengan enkripsi SSL
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Stripe JS -->
<script src="https://js.stripe.com/v3/"></script>

<script>
    const stripe = Stripe('{{ config("services.stripe.public") }}');
    const elements = stripe.elements();
    const cardElement = elements.create('card', {
        style: {
            base: {
                fontSize: '16px',
                color: '#e2e8f0',
                fontFamily: '"Helvetica Neue", Helvetica, sans-serif',
                '::placeholder': {
                    color: '#64748b'
                }
            },
            invalid: {
                color: '#f87171',
                iconColor: '#f87171'
            }
        }
    });

    cardElement.mount('#card-element');

    function togglePaymentMethods() {
        const selectedMethod = document.querySelector('input[name="payment_method_category"]:checked').value;
        const cardSection = document.getElementById('cardPaymentSection');
        const subContainer = document.getElementById('subPaymentMethodsContainer');
        const ewalletSubmethods = document.getElementById('ewallet-submethods');
        const bankSubmethods = document.getElementById('bank_transfer-submethods');
        const installmentSubmethods = document.getElementById('installment-submethods');

        // Hide all sections first
        cardSection.classList.add('hidden');
        ewalletSubmethods.classList.add('hidden');
        bankSubmethods.classList.add('hidden');
        installmentSubmethods.classList.add('hidden');
        subContainer.classList.add('hidden');

        // Show appropriate section based on selection
        if (selectedMethod === 'card') {
            cardSection.classList.remove('hidden');
        } else if (selectedMethod === 'ewallet') {
            subContainer.classList.remove('hidden');
            ewalletSubmethods.classList.remove('hidden');
            const firstEwallet = document.querySelector('input[name="payment_method"][value="gopay"]');
            if (firstEwallet && !firstEwallet.checked) firstEwallet.checked = true;
        } else if (selectedMethod === 'bank_transfer') {
            subContainer.classList.remove('hidden');
            bankSubmethods.classList.remove('hidden');
            const firstBank = document.querySelector('input[name="payment_method"][value="bca"]');
            if (firstBank && !firstBank.checked) firstBank.checked = true;
        } else if (selectedMethod === 'installment') {
            subContainer.classList.remove('hidden');
            installmentSubmethods.classList.remove('hidden');
            const firstInstallment = document.querySelector('input[name="payment_method"][value="installment_3"]');
            if (firstInstallment && !firstInstallment.checked) firstInstallment.checked = true;
        }
    }

    document.querySelectorAll('input[name="payment_method_category"]').forEach(radio => {
        radio.addEventListener('change', togglePaymentMethods);
    });

    document.addEventListener('DOMContentLoaded', function() {
        togglePaymentMethods();
    });

    // Handle card errors
    cardElement.addEventListener('change', function(event) {
        const displayError = document.getElementById('card-errors');
        if (event.error) {
            displayError.textContent = event.error.message;
            displayError.classList.remove('hidden');
        } else {
            displayError.classList.add('hidden');
        }
    });

    document.getElementById('checkoutForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        e.stopPropagation();

        const submitBtn = document.getElementById('submitBtn');
        const submitText = document.getElementById('submitText');
        const submitLoading = document.getElementById('submitLoading');
        const errorAlert = document.getElementById('errorAlert');
        const errorMessage = document.getElementById('errorMessage');
        const successAlert = document.getElementById('successAlert');
        const successMessage = document.getElementById('successMessage');
        const cardErrors = document.getElementById('card-errors');

        const paymentMethodElement = document.querySelector('input[name="payment_method"]:checked');
        const paymentCategoryElement = document.querySelector('input[name="payment_method_category"]:checked');

        if (!paymentCategoryElement || !paymentCategoryElement.value) {
            errorMessage.textContent = 'Mohon pilih kategori pembayaran terlebih dahulu';
            errorAlert.classList.remove('hidden');
            errorAlert.scrollIntoView({ behavior: 'smooth', block: 'start' });
            return false;
        }

        if (!paymentMethodElement || !paymentMethodElement.value) {
            errorMessage.textContent = 'Mohon pilih metode pembayaran terlebih dahulu';
            errorAlert.classList.remove('hidden');
            errorAlert.scrollIntoView({ behavior: 'smooth', block: 'start' });
            return false;
        }

        const paymentMethod = paymentMethodElement.value;
        const paymentCategory = paymentCategoryElement.value;

        // Reset alerts
        errorAlert.classList.add('hidden');
        successAlert.classList.add('hidden');
        errorMessage.textContent = '';
        successMessage.textContent = '';
        if (cardErrors) {
            cardErrors.textContent = '';
            cardErrors.classList.add('hidden');
        }

        const namaPembeli = document.getElementById('nama_pembeli').value.trim();
        const alamatPembeli = document.getElementById('alamat_pembeli').value.trim();

        if (!namaPembeli) {
            errorMessage.textContent = 'Nama pembeli tidak boleh kosong';
            errorAlert.classList.remove('hidden');
            errorAlert.scrollIntoView({ behavior: 'smooth', block: 'start' });
            return false;
        }

        if (!alamatPembeli) {
            errorMessage.textContent = 'Alamat pembeli tidak boleh kosong';
            errorAlert.classList.remove('hidden');
            errorAlert.scrollIntoView({ behavior: 'smooth', block: 'start' });
            return false;
        }

        // Disable button and show loading
        submitBtn.disabled = true;
        submitText.classList.add('hidden');
        submitLoading.classList.remove('hidden');

        try {
            if (paymentCategory === 'card') {
                // Create payment intent for card payment
                const intentResponse = await fetch('{{ route("payment.create-intent") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                    },
                    body: JSON.stringify({
                        nama_pembeli: namaPembeli,
                        alamat_pembeli: alamatPembeli,
                        payment_method: paymentMethod,
                        payment_submethod: paymentMethod
                    })
                });

                const intentData = await intentResponse.json();

                if (!intentResponse.ok) {
                    throw new Error(intentData.error || 'Gagal membuat payment intent');
                }

                // Confirm payment with Stripe
                const result = await stripe.confirmCardPayment(intentData.clientSecret, {
                    payment_method: {
                        card: cardElement,
                        billing_details: {
                            name: namaPembeli
                        }
                    }
                });

                if (result.error) {
                    throw new Error(result.error.message);
                }

                if (result.paymentIntent.status === 'succeeded') {
                    // Confirm payment on server
                    const confirmResponse = await fetch('{{ route("payment.confirm") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                        },
                        body: JSON.stringify({
                            payment_intent_id: result.paymentIntent.id,
                            nama_pembeli: namaPembeli,
                            alamat_pembeli: alamatPembeli,
                            payment_method: paymentMethod,
                            payment_submethod: paymentMethod
                        })
                    });

                    const confirmData = await confirmResponse.json();

                    if (confirmResponse.ok && confirmData.success) {
                        successMessage.textContent = 'Pembayaran berhasil! Mengalihkan...';
                        successAlert.classList.remove('hidden');
                        setTimeout(() => {
                            window.location.href = confirmData.redirect;
                        }, 1500);
                    } else {
                        throw new Error(confirmData.error || 'Gagal mengkonfirmasi pembayaran');
                    }
                } else {
                    throw new Error('Pembayaran belum berhasil. Status: ' + result.paymentIntent.status);
                }
            } else {
                // Non-card payment methods - submit directly
                const confirmResponse = await fetch('{{ route("payment.confirm") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                    },
                    body: JSON.stringify({
                        nama_pembeli: namaPembeli,
                        alamat_pembeli: alamatPembeli,
                        payment_method: paymentMethod,
                        payment_submethod: paymentMethod
                    })
                });

                const confirmData = await confirmResponse.json();

                if (confirmResponse.ok && confirmData.success) {
                    successMessage.textContent = 'Pesanan berhasil dibuat! Mengalihkan...';
                    successAlert.classList.remove('hidden');
                    setTimeout(() => {
                        window.location.href = confirmData.redirect;
                    }, 1500);
                } else {
                    throw new Error(confirmData.error || 'Gagal memproses pembayaran');
                }
            }
        } catch (error) {
            console.error('[v0] Payment Error:', error);

            errorMessage.textContent = error.message || 'Terjadi kesalahan saat memproses pembayaran';
            errorAlert.classList.remove('hidden');
            errorAlert.scrollIntoView({ behavior: 'smooth', block: 'start' });

            submitBtn.disabled = false;
            submitText.classList.remove('hidden');
            submitLoading.classList.add('hidden');
        }
    });
</script>
@endsection
