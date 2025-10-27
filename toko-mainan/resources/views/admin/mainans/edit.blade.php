@extends('layouts.app')

@section('content')
    <div class="max-w-lg mx-auto bg-white p-6 rounded-lg shadow-lg">
        <h1 class="text-2xl font-bold mb-6">Edit Data Mainan</h1>

        <form action="{{ route('admin.mainans.update', $mainan->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT') {{-- Metode PUT penting untuk proses update --}}

            <div class="mb-4">
                <label for="nama" class="block text-gray-700 font-semibold mb-2">Nama Mainan</label>
                <input type="text" name="nama" id="nama" class="w-full px-3 py-2 border border-gray-300 rounded-md" value="{{ old('nama', $mainan->nama) }}" required>
            </div>
            <div class="mb-4">
                <label for="deskripsi" class="block text-gray-700 font-semibold mb-2">Deskripsi</label>
                <textarea name="deskripsi" id="deskripsi" rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-md">{{ old('deskripsi', $mainan->deskripsi) }}</textarea>
            </div>
            <div class="mb-4">
                <label for="harga" class="block text-gray-700 font-semibold mb-2">Harga</label>
                <input type="number" name="harga" id="harga" class="w-full px-3 py-2 border border-gray-300 rounded-md" value="{{ old('harga', $mainan->harga) }}" required>
            </div>
            <div class="mb-4">
                <label for="stok" class="block text-gray-700 font-semibold mb-2">Stok</label>
                <input type="number" name="stok" id="stok" class="w-full px-3 py-2 border border-gray-300 rounded-md" value="{{ old('stok', $mainan->stok) }}" required>
            </div>
            <div class="mb-6">
                <label for="gambar" class="block text-gray-700 font-semibold mb-2">Ganti Gambar</label>
                @if ($mainan->gambar)
                    <div class="my-2">
                        <img src="{{ asset('storage/' . $mainan->gambar) }}" alt="Gambar saat ini" class="w-32 h-32 object-cover rounded">
                        <p class="text-xs text-gray-500 mt-1">Gambar saat ini</p>
                    </div>
                @endif
                <input type="file" name="gambar" id="gambar" class="w-full px-3 py-2 border border-gray-300 rounded-md">
                <p class="text-xs text-gray-500 mt-1">Kosongkan jika tidak ingin mengubah gambar.</p>
            </div>

            <div>
                <button type="submit" class="w-full bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded-md transition duration-300">Update Mainan</button>
            </div>
        </form>
    </div>
@endsection