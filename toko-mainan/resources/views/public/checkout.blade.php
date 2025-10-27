@extends('layouts.app')

@section('content')
    <div class="max-w-2xl mx-auto bg-white p-8 rounded-lg shadow-lg">
        <h1 class="text-2xl font-bold mb-6">Konfirmasi Pembelian</h1>

        {{-- Detail Mainan --}}
        <div class="border-b pb-4 mb-6">
            <div class="flex items-center">
                @if ($mainan->gambar)
                    <img src="{{ asset('storage/' . $mainan->gambar) }}" alt="{{ $mainan->nama }}" class="w-24 h-24 object-cover rounded mr-6">
                @else
                    <div class="w-24 h-24 bg-gray-200 flex items-center justify-center rounded mr-6">
                        <span class="text-gray-500 text-xs">No Image</span>
                    </div>
                @endif
                <div>
                    <h2 class="text-xl font-semibold">{{ $mainan->nama }}</h2>
                    <p class="text-lg text-blue-600">Rp {{ number_format($mainan->harga, 0, ',', '.') }}</p>
                    <p class="text-sm text-gray-600">Sisa stok: {{ $mainan->stok }}</p>
                </div>
            </div>
        </div>

        {{-- Form Data Pembeli --}}
        <form action="{{ route('buy.store') }}" method="POST">
            @csrf
            <input type="hidden" name="mainan_id" value="{{ $mainan->id }}">
            <input type="hidden" name="harga" value="{{ $mainan->harga }}">
            <input type="hidden" name="jumlah" value="1"> {{-- Untuk saat ini, kita anggap beli 1 --}}
            
            <div class="mb-4">
                <label for="nama_pembeli" class="block text-gray-700 font-semibold mb-2">Nama Lengkap</label>
                {{-- INI PERBAIKANNYA --}}
                <input type="text" name="nama_pembeli" id="nama_pembeli" class="w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-50" value="{{ Auth::user()->name }}" required>
            </div>
            <div class="mb-6">
                <label for="alamat_pembeli" class="block text-gray-700 font-semibold mb-2">Alamat Pengiriman</label>
                {{-- Ini sudah benar dari langkah sebelumnya --}}
                <textarea name="alamat_pembeli" id="alamat_pembeli" rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-50" required>{{ Auth::user()->alamat }}</textarea>
            </div>
            <div>
                <button type="submit" class="w-full bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-md transition duration-300">
                    Konfirmasi & Pesan
                </button>
            </div>
        </form>
    </div>
@endsection

