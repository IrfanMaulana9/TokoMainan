@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-slate-50 dark:bg-slate-900 py-8 transition-colors duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Page Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-black text-slate-800 dark:text-white mb-2">Pesanan Masuk</h1>
            <p class="text-slate-500 dark:text-slate-400">Kelola dan konfirmasi pesanan dari pelanggan</p>
        </div>

        <!-- Stats Summary -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white dark:bg-slate-800 rounded-2xl p-6 shadow-lg border border-slate-100 dark:border-slate-700">
                <div class="text-sm font-bold text-slate-500 dark:text-slate-400 mb-2">Total Pesanan</div>
                <div class="text-3xl font-black text-slate-800 dark:text-white">{{ $transactions->count() }}</div>
            </div>
            <div class="bg-white dark:bg-slate-800 rounded-2xl p-6 shadow-lg border border-slate-100 dark:border-slate-700">
                <div class="text-sm font-bold text-yellow-600 dark:text-yellow-400 mb-2">Pending</div>
                <div class="text-3xl font-black text-slate-800 dark:text-white">{{ $transactions->where('status', 'pending')->count() }}</div>
            </div>
            <div class="bg-white dark:bg-slate-800 rounded-2xl p-6 shadow-lg border border-slate-100 dark:border-slate-700">
                <div class="text-sm font-bold text-green-600 dark:text-green-400 mb-2">Sukses</div>
                <div class="text-3xl font-black text-slate-800 dark:text-white">{{ $transactions->whereIn('status', ['sukses', 'completed'])->count() }}</div>
            </div>
            <div class="bg-white dark:bg-slate-800 rounded-2xl p-6 shadow-lg border border-slate-100 dark:border-slate-700">
                <div class="text-sm font-bold text-purple-600 dark:text-purple-400 mb-2">Total Pendapatan</div>
                <div class="text-2xl font-black text-slate-800 dark:text-white">Rp {{ number_format($transactions->whereIn('status', ['sukses', 'completed'])->sum('total_harga'), 0, ',', '.') }}</div>
            </div>
        </div>

        <!-- Transactions Table -->
        <div class="bg-white dark:bg-slate-800 rounded-3xl shadow-xl overflow-hidden border border-slate-100 dark:border-slate-700">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-slate-50 dark:bg-slate-900/50">
                        <tr class="text-left text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                            <th class="px-6 py-4">ID</th>
                            <th class="px-6 py-4">Pembeli</th>
                            <th class="px-6 py-4">Produk</th>
                            <th class="px-6 py-4">Jumlah</th>
                            <th class="px-6 py-4">Total</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4">Tanggal</th>
                            <th class="px-6 py-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                        @forelse($transactions as $transaction)
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/30 transition">
                            <td class="px-6 py-4 text-sm font-mono text-slate-600 dark:text-slate-300">#{{ $transaction->id }}</td>
                            <td class="px-6 py-4">
                                <div class="font-bold text-slate-800 dark:text-white">{{ $transaction->nama_pembeli }}</div>
                                <div class="text-xs text-slate-500 dark:text-slate-400 max-w-xs truncate">{{ $transaction->alamat_pembeli }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    @if($transaction->mainan && $transaction->mainan->gambar)
                                        <img src="{{ asset('storage/' . $transaction->mainan->gambar) }}" class="w-12 h-12 rounded-lg object-cover">
                                    @else
                                        <div class="w-12 h-12 rounded-lg bg-slate-200 dark:bg-slate-600 flex items-center justify-center">🎁</div>
                                    @endif
                                    <div class="font-medium text-slate-800 dark:text-white">{{ $transaction->mainan->nama ?? 'N/A' }}</div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-slate-600 dark:text-slate-300">{{ $transaction->jumlah }}</td>
                            <td class="px-6 py-4 font-bold text-slate-800 dark:text-white">Rp {{ number_format($transaction->total_harga, 0, ',', '.') }}</td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 rounded-full text-xs font-bold
                                    @if($transaction->status == 'pending') bg-yellow-100 text-yellow-700 dark:bg-yellow-900/30 dark:text-yellow-400
                                    @elseif($transaction->status == 'sukses' || $transaction->status == 'completed') bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400
                                    @else bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-300 @endif">
                                    {{ ucfirst($transaction->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-slate-500 dark:text-slate-400">{{ $transaction->created_at->format('d M Y H:i') }}</td>
                            <td class="px-6 py-4">
                                @if($transaction->status == 'pending')
                                    <form action="{{ route('admin.transactions.confirm', $transaction->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="px-4 py-2 bg-green-500 hover:bg-green-600 text-white text-xs font-bold rounded-lg transition">
                                            Konfirmasi
                                        </button>
                                    </form>
                                @else
                                    <span class="text-sm text-slate-400">-</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="px-6 py-12 text-center">
                                <div class="text-4xl mb-4 opacity-50">📦</div>
                                <p class="text-slate-400 font-bold">Belum ada pesanan masuk</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
