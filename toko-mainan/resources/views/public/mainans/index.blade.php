@extends('layouts.app')

@section('content')
    <h1 class="text-3xl font-bold text-center mb-8 text-gray-800">Daftar Mainan Kami</h1>

    {{-- Menampilkan pesan sukses setelah memesan --}}
    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-6" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @forelse ($mainans as $mainan)
            <div class="bg-white rounded-lg shadow-lg overflow-hidden flex flex-col">
                @if ($mainan->gambar)
                    <img src="{{ asset('storage/' . $mainan->gambar) }}" alt="{{ $mainan->nama }}" class="w-full h-48 object-cover">
                @else
                    <div class="w-full h-48 bg-gray-200 flex items-center justify-center">
                        <span class="text-gray-500">Tidak ada gambar</span>
                    </div>
                @endif
                
                <div class="p-6 flex flex-col flex-grow">
                    <h2 class="text-xl font-bold text-gray-800 mb-2 truncate">{{ $mainan->nama }}</h2>
                    <div class="text-lg font-semibold text-blue-600 mb-2">
                        Rp {{ number_format($mainan->harga, 0, ',', '.') }}
                    </div>
                    <div class="text-sm text-gray-500 mb-4">
                        Stok: <span class="font-bold @if($mainan->stok < 5) text-red-500 @endif">{{ $mainan->stok }}</span> pcs
                    </div>
                    
                    {{-- Tombol Beli sudah ada di sini --}}
                    <div class="mt-auto">
                        @if ($mainan->stok > 0)
                            <a href="{{ route('buy.show', $mainan) }}" class="block w-full text-center bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded transition duration-300">
                                Beli Sekarang
                            </a>
                        @else
                            <button class="block w-full text-center bg-gray-400 text-white font-bold py-2 px-4 rounded cursor-not-allowed">
                                Stok Habis
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center text-gray-500 py-10">
                <p class="text-xl">Yah, belum ada mainan yang dijual...</p>
            </div>
        @endforelse
    </div>
@endsection