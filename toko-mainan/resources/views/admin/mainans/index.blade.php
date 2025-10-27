@extends('layouts.app')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Manajemen Mainan</h1>
        <a href="{{ route('admin.mainans.create') }}" class="inline-block bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
            + Tambah Mainan Baru
        </a>
    </div>

    @if ($message = Session::get('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline">{{ $message }}</span>
        </div>
    @endif

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @forelse ($mainans as $mainan)
            <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                @if ($mainan->gambar)
                    <img src="{{ asset('storage/' . $mainan->gambar) }}" alt="{{ $mainan->nama }}" class="w-full h-48 object-cover">
                @else
                    <div class="w-full h-48 bg-gray-200 flex items-center justify-center">
                         <span class="text-gray-500">Tidak ada gambar</span>
                    </div>
                @endif
                <div class="p-4">
                    <h2 class="text-xl font-bold text-gray-800 mb-2 truncate">{{ $mainan->nama }}</h2>
                    <p class="text-lg font-semibold text-blue-600 mb-2">
                        Rp {{ number_format($mainan->harga, 0, ',', '.') }}
                    </p>
                    <p class="text-sm text-gray-500 mb-4">
                        Stok: <span class="font-bold">{{ $mainan->stok }}</span> pcs
                    </p>
                    {{-- TOMBOL AKSI UNTUK ADMIN --}}
                    <div class="flex justify-between items-center border-t pt-3">
                         <a href="{{ route('admin.mainans.edit', $mainan->id) }}" class="text-blue-500 hover:text-blue-700 font-semibold">Edit</a>
                        <form action="{{ route('admin.mainans.destroy', $mainan->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus mainan ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-700 font-semibold">Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center text-gray-500 py-10">
                <p class="text-xl">Belum ada mainan yang ditambahkan.</p>
            </div>
        @endforelse
    </div>
@endsection