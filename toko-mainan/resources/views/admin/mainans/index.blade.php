@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <!-- Header Section -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">
            <div>
                <h1 class="text-4xl font-black text-gray-900 dark:text-white mb-2">Manajemen Mainan</h1>
                <p class="text-gray-600 dark:text-gray-400">Kelola koleksi mainan toko Anda</p>
            </div>
            <a href="{{ route('admin.mainans.create') }}" class="inline-flex items-center gap-2 bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-700 hover:to-pink-700 dark:from-purple-700 dark:to-pink-700 dark:hover:from-purple-800 dark:hover:to-pink-800 text-white font-bold py-3 px-6 rounded-xl transition duration-300 transform hover:scale-105 shadow-lg whitespace-nowrap">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Mainan Baru
            </a>
        </div>

        <!-- Success Message -->
        @if ($message = Session::get('success'))
            <div class="bg-gradient-to-r from-green-50 to-emerald-50 dark:from-green-900/20 dark:to-emerald-900/20 border-l-4 border-green-500 text-green-800 dark:text-green-300 px-6 py-4 rounded-lg mb-8 flex items-center gap-3 shadow-lg" role="alert">
                <svg class="w-6 h-6 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                </svg>
                <span class="font-semibold">{{ $message }}</span>
            </div>
        @endif

        <!-- Products Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @forelse ($mainans as $mainan)
                <div class="toy-card group">
                    <!-- Image Container -->
                    <div class="toy-card-image">
                        @if ($mainan->gambar)
                            <img src="{{ asset('storage/' . $mainan->gambar) }}" alt="{{ $mainan->nama }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                        @else
                            <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-gray-200 to-gray-300 dark:from-slate-700 dark:to-slate-600">
                                <div class="text-center">
                                    <svg class="w-12 h-12 text-gray-400 dark:text-gray-500 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    <span class="text-sm text-gray-500 dark:text-gray-400">Tidak ada gambar</span>
                                </div>
                            </div>
                        @endif
                        <!-- Overlay -->
                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition duration-300"></div>
                    </div>

                    <!-- Content -->
                    <div class="p-6">
                        <h2 class="text-lg font-bold text-gray-900 dark:text-white mb-2 line-clamp-2 group-hover:text-purple-600 dark:group-hover:text-purple-400 transition duration-300">{{ $mainan->nama }}</h2>

                        <!-- Price -->
                        <p class="gradient-text text-2xl font-black mb-3">
                            Rp {{ number_format($mainan->harga, 0, ',', '.') }}
                        </p>

                        <!-- Stock Info -->
                        <div class="flex items-center justify-between mb-4 pb-4 border-b border-gray-200 dark:border-slate-700">
                            <span class="text-sm font-semibold text-gray-600 dark:text-gray-400">
                                Stok: <span class="@if($mainan->stok < 5) text-red-600 dark:text-red-400 @else text-green-600 dark:text-green-400 @endif font-bold">{{ $mainan->stok }}</span>
                            </span>
                            @if($mainan->stok < 5 && $mainan->stok > 0)
                                <span class="text-xs bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-300 px-2 py-1 rounded-full font-bold">Terbatas</span>
                            @elseif($mainan->stok == 0)
                                <span class="text-xs bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 px-2 py-1 rounded-full font-bold">Habis</span>
                            @endif
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex gap-2">
                            <a href="{{ route('admin.mainans.edit', $mainan->id) }}" class="flex-1 btn-secondary text-center text-sm">
                                Edit
                            </a>
                            <form action="{{ route('admin.mainans.destroy', $mainan->id) }}" method="POST" class="flex-1" onsubmit="return confirm('Yakin ingin menghapus mainan ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-full bg-red-100 dark:bg-red-900/30 text-red-600 dark:text-red-400 hover:bg-red-200 dark:hover:bg-red-900/50 font-bold py-2 px-3 rounded-lg transition duration-300 text-sm">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full">
                    <div class="text-center py-24 bg-gray-50 dark:bg-slate-800 rounded-2xl">
                        <div class="text-6xl mb-4">📦</div>
                        <p class="text-2xl text-gray-900 dark:text-white font-bold mb-2">Belum ada mainan</p>
                        <p class="text-gray-600 dark:text-gray-400 mb-6">Mulai tambahkan mainan ke koleksi toko Anda</p>
                        <a href="{{ route('admin.mainans.create') }}" class="inline-flex items-center gap-2 bg-gradient-to-r from-purple-600 to-pink-600 text-white font-bold py-3 px-6 rounded-xl hover:from-purple-700 hover:to-pink-700 transition duration-300">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                            Tambah Mainan Pertama
                        </a>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
@endsection
