@extends('layouts.app')

@section('content')
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <!-- Header -->
        <div class="mb-8">
            <a href="{{ route('admin.mainans.index') }}" class="inline-flex items-center gap-2 text-purple-600 dark:text-purple-400 hover:text-purple-700 dark:hover:text-purple-300 font-semibold mb-4">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
                Kembali
            </a>
            <h1 class="text-4xl font-black text-gray-900 dark:text-white mb-2">Edit Mainan</h1>
            <p class="text-gray-600 dark:text-gray-400">Perbarui informasi produk mainan</p>
        </div>

        <!-- Error Messages -->
        @if ($errors->any())
            <div class="bg-red-50 dark:bg-red-900/20 border-l-4 border-red-500 text-red-800 dark:text-red-300 px-6 py-4 rounded-lg mb-8" role="alert">
                <p class="font-bold mb-2">Terjadi kesalahan:</p>
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Form Card -->
        <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-xl p-8 transition-colors duration-300">
            <form action="{{ route('admin.mainans.update', $mainan->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Nama Mainan -->
                <div>
                    <label for="nama" class="block text-sm font-bold text-gray-900 dark:text-white mb-3">Nama Mainan</label>
                    <input type="text" name="nama" id="nama" class="w-full px-4 py-3 border-2 border-gray-200 dark:border-slate-600 bg-white dark:bg-slate-700 text-gray-900 dark:text-white rounded-lg focus:outline-none focus:border-purple-600 dark:focus:border-purple-400 transition duration-300" value="{{ old('nama', $mainan->nama) }}" required>
                </div>

                <!-- Deskripsi -->
                <div>
                    <label for="deskripsi" class="block text-sm font-bold text-gray-900 dark:text-white mb-3">Deskripsi</label>
                    <textarea name="deskripsi" id="deskripsi" rows="4" class="w-full px-4 py-3 border-2 border-gray-200 dark:border-slate-600 bg-white dark:bg-slate-700 text-gray-900 dark:text-white rounded-lg focus:outline-none focus:border-purple-600 dark:focus:border-purple-400 transition duration-300">{{ old('deskripsi', $mainan->deskripsi) }}</textarea>
                </div>

                <!-- Harga dan Stok -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div>
                        <label for="harga" class="block text-sm font-bold text-gray-900 dark:text-white mb-3">Harga (Rp)</label>
                        <input type="number" name="harga" id="harga" class="w-full px-4 py-3 border-2 border-gray-200 dark:border-slate-600 bg-white dark:bg-slate-700 text-gray-900 dark:text-white rounded-lg focus:outline-none focus:border-purple-600 dark:focus:border-purple-400 transition duration-300" value="{{ old('harga', $mainan->harga) }}" required>
                    </div>
                    <div>
                        <label for="stok" class="block text-sm font-bold text-gray-900 dark:text-white mb-3">Stok (pcs)</label>
                        <input type="number" name="stok" id="stok" class="w-full px-4 py-3 border-2 border-gray-200 dark:border-slate-600 bg-white dark:bg-slate-700 text-gray-900 dark:text-white rounded-lg focus:outline-none focus:border-purple-600 dark:focus:border-purple-400 transition duration-300" value="{{ old('stok', $mainan->stok) }}" required>
                    </div>
                </div>

                <!-- Kategori Field - Added dropdown with existing categories and custom input option -->
                <div>
                    <label for="kategori" class="block text-sm font-bold text-gray-900 dark:text-white mb-3">Kategori</label>
                    <div class="flex gap-2">
                        <select name="kategori" id="kategori" class="flex-1 px-4 py-3 border-2 border-gray-200 dark:border-slate-600 bg-white dark:bg-slate-700 text-gray-900 dark:text-white rounded-lg focus:outline-none focus:border-purple-600 dark:focus:border-purple-400 transition duration-300" onchange="handleCategoryChange()" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category }}" {{ old('kategori', $mainan->kategori) == $category ? 'selected' : '' }}>{{ $category }}</option>
                            @endforeach
                            <option value="custom">+ Tambah Kategori Baru</option>
                        </select>
                    </div>
                    <input type="text" id="kategoriCustom" name="kategori_custom" placeholder="Masukkan nama kategori baru..." class="w-full px-4 py-3 border-2 border-gray-200 dark:border-slate-600 bg-white dark:bg-slate-700 text-gray-900 dark:text-white rounded-lg focus:outline-none focus:border-purple-600 dark:focus:border-purple-400 transition duration-300 mt-2 hidden" value="{{ old('kategori_custom') }}">
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-2">Pilih dari kategori yang ada atau buat kategori baru</p>
                </div>

                <!-- Gambar Upload -->
                <div>
                    <label for="gambar" class="block text-sm font-bold text-gray-900 dark:text-white mb-3">Gambar Mainan</label>

                    <!-- Current Image -->
                    @if ($mainan->gambar)
                        <div class="mb-4 p-4 bg-gray-50 dark:bg-slate-700/50 rounded-lg">
                            <p class="text-sm text-gray-600 dark:text-gray-400 mb-2">Gambar saat ini:</p>
                            <img src="{{ asset('storage/' . $mainan->gambar) }}" alt="Gambar saat ini" class="w-full h-48 object-cover rounded-lg">
                        </div>
                    @endif

                    <!-- Upload Area -->
                    <div class="relative">
                        <input type="file" name="gambar" id="gambar" accept="image/*" class="hidden" onchange="previewImage(event)">
                        <label for="gambar" class="flex items-center justify-center w-full px-4 py-8 border-2 border-dashed border-gray-300 dark:border-slate-600 rounded-lg cursor-pointer hover:border-purple-600 dark:hover:border-purple-400 transition duration-300 bg-gray-50 dark:bg-slate-700/50">
                            <div class="text-center">
                                <svg class="w-12 h-12 text-gray-400 dark:text-gray-500 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <p class="text-gray-600 dark:text-gray-400 font-semibold">Klik untuk ganti gambar</p>
                                <p class="text-sm text-gray-500 dark:text-gray-500">atau drag and drop</p>
                            </div>
                        </label>
                        <div id="imagePreview" class="mt-4 hidden">
                            <p class="text-sm text-gray-600 dark:text-gray-400 mb-2">Gambar baru:</p>
                            <img id="previewImg" src="/placeholder.svg" alt="Preview" class="w-full h-48 object-cover rounded-lg">
                            <button type="button" onclick="clearImage()" class="mt-2 text-sm text-red-600 dark:text-red-400 hover:text-red-700 dark:hover:text-red-300 font-semibold">Hapus gambar baru</button>
                        </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="flex gap-3 pt-6">
                    <a href="{{ route('admin.mainans.index') }}" class="flex-1 btn-secondary text-center">
                        Batal
                    </a>
                    <button type="submit" class="flex-1 btn-primary">
                        Update Mainan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function handleCategoryChange() {
            const select = document.getElementById('kategori');
            const customInput = document.getElementById('kategoriCustom');

            if (select.value === 'custom') {
                customInput.classList.remove('hidden');
                customInput.focus();
                select.value = ''; // Clear the select value
            } else {
                customInput.classList.add('hidden');
                customInput.value = ''; // Clear custom input
            }
        }

        // Handle form submission to use custom category if provided
        document.querySelector('form').addEventListener('submit', function(e) {
            const select = document.getElementById('kategori');
            const customInput = document.getElementById('kategoriCustom');

            if (customInput.value.trim() !== '') {
                select.value = customInput.value.trim();
            }
        });

        function previewImage(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('previewImg').src = e.target.result;
                    document.getElementById('imagePreview').classList.remove('hidden');
                };
                reader.readAsDataURL(file);
            }
        }

        function clearImage() {
            document.getElementById('gambar').value = '';
            document.getElementById('imagePreview').classList.add('hidden');
        }
    </script>
@endsection
