@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 flex items-center justify-center py-12 px-4">
    <div class="max-w-2xl w-full">
        <!-- Success Card -->
        <div class="bg-slate-800/50 backdrop-blur-sm border border-slate-700 rounded-2xl shadow-2xl p-8 md:p-12">
            <!-- Success Icon -->
            <div class="mb-8 flex justify-center">
                <div class="inline-flex items-center justify-center w-24 h-24 bg-gradient-to-br from-green-500 to-emerald-600 rounded-full shadow-lg">
                    <svg class="w-12 h-12 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                    </svg>
                </div>
            </div>

            <!-- Title -->
            <h1 class="text-4xl md:text-5xl font-black text-white text-center mb-3">Pembayaran Berhasil!</h1>
            <p class="text-lg text-slate-300 text-center mb-8">Terima kasih telah berbelanja di ToyHub. Pesanan Anda sedang diproses.</p>

            <!-- Order Details -->
            <div class="bg-slate-700/50 border border-slate-600 rounded-xl p-6 mb-8">
                <h2 class="font-bold text-white mb-6 text-lg">Detail Pesanan</h2>
                <div class="space-y-4">
                    <div class="flex justify-between items-center pb-4 border-b border-slate-600">
                        <span class="text-slate-300">Nomor Pesanan:</span>
                        <span class="font-bold text-white text-lg">#{{ $transaction->id ?? 'N/A' }}</span>
                    </div>
                    <div class="flex justify-between items-center pb-4 border-b border-slate-600">
                        <span class="text-slate-300">Produk:</span>
                        <span class="font-bold text-white">{{ $transaction->mainan->nama ?? 'N/A' }}</span>
                    </div>
                    <div class="flex justify-between items-center pb-4 border-b border-slate-600">
                        <span class="text-slate-300">Jumlah:</span>
                        <span class="font-bold text-white">{{ $transaction->jumlah ?? 0 }} unit</span>
                    </div>
                    <div class="flex justify-between items-center pb-4 border-b border-slate-600">
                        <span class="text-slate-300">Total Pembayaran:</span>
                        <span class="font-bold text-transparent bg-gradient-to-r from-purple-400 to-pink-400 bg-clip-text text-lg">Rp {{ number_format($transaction->total_harga ?? 0, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between items-center pb-4 border-b border-slate-600">
                        <span class="text-slate-300">Metode Pembayaran:</span>
                        <span class="font-bold text-white">
                            @if($transaction->payment_method === 'card')
                                Kartu Kredit/Debit
                            @elseif($transaction->payment_method === 'ewallet')
                                E-Wallet ({{ strtoupper($transaction->payment_submethod ?? 'Unknown') }})
                            @elseif($transaction->payment_method === 'bank_transfer')
                                Transfer Bank ({{ strtoupper($transaction->payment_submethod ?? 'Unknown') }})
                            @elseif($transaction->payment_method === 'installment')
                                Cicilan {{ str_replace('installment_', '', $transaction->payment_submethod ?? '3') }} Bulan 0%
                            @else
                                {{ ucfirst($transaction->payment_method) }}
                            @endif
                        </span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-slate-300">Status Pembayaran:</span>
                        <span class="px-4 py-2 rounded-full font-bold text-sm
                            @if($transaction->payment_status === 'completed')
                                bg-green-500/20 text-green-400 border border-green-500/50
                            @elseif($transaction->payment_status === 'pending')
                                bg-yellow-500/20 text-yellow-400 border border-yellow-500/50
                            @else
                                bg-red-500/20 text-red-400 border border-red-500/50
                            @endif
                        ">
                            @if($transaction->payment_status === 'completed')
                                Berhasil
                            @elseif($transaction->payment_status === 'pending')
                                Menunggu Konfirmasi
                            @else
                                Gagal
                            @endif
                        </span>
                    </div>
                </div>
            </div>

            <!-- Status-specific Information -->
            @if($transaction->payment_status === 'completed')
                <div class="bg-green-500/10 border border-green-500/50 rounded-xl p-6 mb-8">
                    <h3 class="font-bold text-green-400 mb-3 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                        </svg>
                        Pembayaran Dikonfirmasi
                    </h3>
                    <ul class="text-sm text-green-300 space-y-2">
                        <li>✓ Kami akan mengirimkan email konfirmasi ke alamat Anda</li>
                        <li>✓ Pesanan akan dikemas dan dikirim dalam 1-2 hari kerja</li>
                        <li>✓ Anda akan menerima notifikasi tracking pengiriman</li>
                    </ul>
                </div>
            @elseif($transaction->payment_status === 'pending')
                <div class="bg-yellow-500/10 border border-yellow-500/50 rounded-xl p-6 mb-8">
                    <h3 class="font-bold text-yellow-400 mb-3 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                        </svg>
                        Menunggu Konfirmasi
                    </h3>
                    <p class="text-sm text-yellow-300 mb-3">
                        @if($transaction->payment_method === 'bank_transfer')
                            Silakan transfer ke rekening yang telah ditampilkan. Admin akan mengkonfirmasi pembayaran Anda dalam 1-2 jam.
                        @elseif($transaction->payment_method === 'ewallet')
                            Silakan selesaikan pembayaran melalui e-wallet Anda. Admin akan mengkonfirmasi dalam 1-2 jam.
                        @elseif($transaction->payment_method === 'installment')
                            Kami sedang memproses permohonan cicilan Anda. Anda akan menerima notifikasi dalam 1-2 jam.
                        @endif
                    </p>
                    <p class="text-xs text-yellow-400">
                        Nomor pesanan Anda: <span class="font-bold">#{{ $transaction->id }}</span>
                    </p>
                </div>
            @endif

            <!-- Next Steps -->
            <div class="bg-slate-700/50 border border-slate-600 rounded-xl p-6 mb-8">
                <h3 class="font-bold text-white mb-4">Langkah Selanjutnya:</h3>
                <ol class="text-sm text-slate-300 space-y-3">
                    <li class="flex gap-3">
                        <span class="flex-shrink-0 w-6 h-6 bg-gradient-to-br from-purple-500 to-pink-500 rounded-full flex items-center justify-center text-white font-bold text-xs">1</span>
                        <span>Cek email Anda untuk konfirmasi pesanan</span>
                    </li>
                    <li class="flex gap-3">
                        <span class="flex-shrink-0 w-6 h-6 bg-gradient-to-br from-purple-500 to-pink-500 rounded-full flex items-center justify-center text-white font-bold text-xs">2</span>
                        <span>Pesanan akan dikemas dan dikirim dalam 1-2 hari kerja</span>
                    </li>
                    <li class="flex gap-3">
                        <span class="flex-shrink-0 w-6 h-6 bg-gradient-to-br from-purple-500 to-pink-500 rounded-full flex items-center justify-center text-white font-bold text-xs">3</span>
                        <span>Anda akan menerima notifikasi tracking pengiriman</span>
                    </li>
                </ol>
            </div>

            <!-- Action Buttons -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <a href="{{ route('home') }}" class="block w-full bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-700 hover:to-pink-700 text-white font-bold py-3 px-6 rounded-lg transition duration-300 text-center shadow-lg hover:shadow-purple-500/50">
                    Kembali ke Beranda
                </a>
                <a href="{{ route('products.catalog') }}" class="block w-full border-2 border-purple-600 dark:border-purple-400 text-purple-400 hover:bg-purple-500/10 font-bold py-3 px-6 rounded-lg transition duration-300 text-center">
                    Lanjut Belanja
                </a>
            </div>
        </div>

        <!-- Support Info -->
        <div class="text-center mt-8">
            <p class="text-slate-400 text-sm">
                Ada pertanyaan? <a href="{{ route('contact') }}" class="text-purple-400 hover:text-purple-300 font-semibold">Hubungi kami</a>
            </p>
        </div>
    </div>
</div>
@endsection
