{{-- Halaman baru untuk fitur impor mainan --}}
@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto py-10 sm:px-6 lg:px-8">
    <div class="bg-white dark:bg-gray-800 shadow-xl sm:rounded-lg p-6 md:p-8">
        <h1 class="text-2xl md:text-3xl font-bold text-gray-900 dark:text-white mb-6">
            Impor Mainan dari Web
        </h1>
        <p class="text-gray-600 dark:text-gray-400 mb-6">
            Cari mainan yang sedang tren di internet (misal: "Gundam terbaru" atau "Hot Wheels seri langka"). AI akan membantu Anda menemukan detail dan gambarnya.
        </p>

        {{-- Search Bar --}}
        <div class="flex gap-4 mb-8">
            <input type="text" id="searchInput" class="flex-grow dark:bg-gray-700 dark:text-white border-gray-300 dark:border-gray-600 rounded-md shadow-sm" placeholder="Contoh: Mainan viral 2025...">
            <button id="searchButton" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-md shadow-sm transition-colors duration-200">
                <span id="searchSpinner" class="hidden animate-spin rounded-full h-5 w-5 border-b-2 border-white"></span>
                <span id="searchLabel">Cari</span>
            </button>
        </div>

        {{-- Area Hasil Pencarian --}}
        <div id="resultsArea" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            {{-- Hasil pencarian akan ditampilkan di sini oleh JavaScript --}}
        </div>
    </div>
</div>

{{-- Modal untuk Simpan (tersembunyi) --}}
<div id="importModal" class="fixed inset-0 bg-gray-600 bg-opacity-75 flex items-center justify-center p-4 z-50 hidden">
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-2xl p-6 w-full max-w-lg">
        <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-4">Impor Mainan Ini</h2>
        
        <div class="flex items-start gap-4">
            <img id="modalImage" src="" alt="Gambar Mainan" class="w-24 h-24 object-cover rounded-md flex-shrink-0">
            <div class="flex-grow">
                <h3 id="modalName" class="font-semibold text-gray-900 dark:text-white"></h3>
                <p id="modalDesc" class="text-sm text-gray-600 dark:text-gray-400 max-h-20 overflow-y-auto"></p>
            </div>
        </div>

        <hr class="my-4 dark:border-gray-600">
        
        <form id="importForm">
            <input type="hidden" id="modalImageUrlHidden">
            <input type="hidden" id="modalNameHidden">
            <input type="hidden" id="modalDescHidden">
            
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label for="modalHarga" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Harga (Rp)</label>
                    <input type="number" id="modalHarga" class="mt-1 block w-full dark:bg-gray-700 dark:text-white border-gray-300 dark:border-gray-600 rounded-md shadow-sm" required>
                </div>
                <div>
                    <label for="modalStok" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Stok (pcs)</label>
                    <input type="number" id="modalStok" class="mt-1 block w-full dark:bg-gray-700 dark:text-white border-gray-300 dark:border-gray-600 rounded-md" required>
                </div>
            </div>

            <div id="modalError" class="text-red-500 text-sm mb-4 hidden"></div>

            <div class="flex justify-end gap-4">
                <button type="button" id="cancelButton" class="px-4 py-2 bg-gray-200 dark:bg-gray-600 text-gray-800 dark:text-gray-200 rounded-md hover:bg-gray-300">
                    Batal
                </button>
                <button type="submit" id="saveButton" class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">
                    <span id="saveSpinner" class="hidden animate-spin rounded-full h-5 w-5 border-b-2 border-white"></span>
                    <span id="saveLabel">Simpan ke Toko</span>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const searchButton = document.getElementById('searchButton');
        const searchInput = document.getElementById('searchInput');
        const resultsArea = document.getElementById('resultsArea');
        const searchSpinner = document.getElementById('searchSpinner');
        const searchLabel = document.getElementById('searchLabel');

        const importModal = document.getElementById('importModal');
        const importForm = document.getElementById('importForm');
        const cancelButton = document.getElementById('cancelButton');
        const saveButton = document.getElementById('saveButton');
        const saveSpinner = document.getElementById('saveSpinner');
        const saveLabel = document.getElementById('saveLabel');
        const modalError = document.getElementById('modalError');

        // === 1. LOGIKA PENCARIAN (MEMANGGIL AI) ===
        searchButton.addEventListener('click', async () => {
            const query = searchInput.value;
            if (!query) return;

            // Tampilkan loading di tombol Cari
            toggleSearchLoading(true);
            resultsArea.innerHTML = '';
            
            // Definisikan API dan Skema JSON
            const apiKey = ""; // API Key akan diinjeksi oleh Canvas
            const apiUrl = `https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash-preview-09-2025:generateContent?key=${apiKey}`;
            const systemPrompt = `Anda adalah asisten pencari mainan. Cari 6 mainan terpopuler berdasarkan kueri pengguna. Untuk setiap mainan, berikan nama yang jelas, deskripsi singkat (1-2 kalimat), dan URL gambar berkualitas tinggi. Pastikan gambar valid dan dapat diakses. Gunakan Google Search.`;
            
            const payload = {
                contents: [{ parts: [{ text: `${systemPrompt}\n\nKueri: ${query}` }] }],
                tools: [{ "google_search": {} }],
                generationConfig: {
                    responseMimeType: "application/json",
                    responseSchema: {
                        type: "OBJECT",
                        properties: {
                            mainan: {
                                type: "ARRAY",
                                items: {
                                    type: "OBJECT",
                                    properties: {
                                        nama: { type: "STRING" },
                                        deskripsi: { type: "STRING" },
                                        imageUrl: { type: "STRING" }
                                    },
                                    required: ["nama", "deskripsi", "imageUrl"]
                                }
                            }
                        }
                    }
                }
            };

            try {
                const response = await fetch(apiUrl, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(payload)
                });

                if (!response.ok) {
                    throw new Error(`API error! status: ${response.status}`);
                }

                const result = await response.json();
                const jsonText = result.candidates[0].content.parts[0].text;
                const data = JSON.parse(jsonText);

                if (data.mainan && data.mainan.length > 0) {
                    renderResults(data.mainan);
                } else {
                    resultsArea.innerHTML = `<p class="text-gray-500 dark:text-gray-400 col-span-full text-center">Tidak ada mainan yang ditemukan untuk kueri "${query}".</p>`;
                }

            } catch (error) {
                console.error('Error fetching toys:', error);
                resultsArea.innerHTML = `<p class="text-red-500 col-span-full text-center">Gagal mencari mainan. Silakan coba lagi. ${error.message}</p>`;
            } finally {
                toggleSearchLoading(false);
            }
        });

        // Fungsi untuk merender hasil pencarian
        function renderResults(mainan) {
            mainan.forEach(item => {
                const card = document.createElement('div');
                card.className = 'bg-white dark:bg-gray-800 rounded-lg shadow-md overflow-hidden flex flex-col';
                card.innerHTML = `
                    <img src="${item.imageUrl}" alt="${item.nama}" class="w-full h-48 object-cover" onerror="this.src='https://placehold.co/400x400/gray/white?text=Gambar+Rusak'; this.onerror=null;">
                    <div class="p-4 flex flex-col flex-grow">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white truncate">${item.nama}</h3>
                        <p class="text-sm text-gray-600 dark:text-gray-400 my-2 flex-grow">${item.deskripsi}</p>
                        <button class="import-button mt-auto w-full px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 text-sm font-medium">
                            Impor ke Toko
                        </button>
                    </div>
                `;
                // Simpan data di elemen tombol
                const importButton = card.querySelector('.import-button');
                importButton.dataset.nama = item.nama;
                importButton.dataset.deskripsi = item.deskripsi;
                importButton.dataset.imageurl = item.imageUrl;

                importButton.addEventListener('click', () => openImportModal(item));
                
                resultsArea.appendChild(card);
            });
        }

        // === 2. LOGIKA MODAL (MENGISI HARGA & STOK) ===
        function openImportModal(item) {
            // Isi data ke modal
            document.getElementById('modalImage').src = item.imageUrl;
            document.getElementById('modalName').innerText = item.nama;
            document.getElementById('modalDesc').innerText = item.deskripsi;
            // Isi data ke form tersembunyi
            document.getElementById('modalImageUrlHidden').value = item.imageUrl;
            document.getElementById('modalNameHidden').value = item.nama;
            document.getElementById('modalDescHidden').value = item.deskripsi;
            // Reset form
            document.getElementById('modalHarga').value = '';
            document.getElementById('modalStok').value = '';
            modalError.classList.add('hidden');
            // Tampilkan modal
            importModal.classList.remove('hidden');
        }
        
        cancelButton.addEventListener('click', () => {
            importModal.classList.add('hidden');
        });

        // === 3. LOGIKA SIMPAN (MENGIRIM KE CONTROLLER) ===
        importForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            toggleSaveLoading(true);
            modalError.classList.add('hidden');

            const dataToSave = {
                nama: document.getElementById('modalNameHidden').value,
                deskripsi: document.getElementById('modalDescHidden').value,
                imageUrl: document.getElementById('modalImageUrlHidden').value,
                harga: document.getElementById('modalHarga').value,
                stok: document.getElementById('modalStok').value,
                _token: '{{ csrf_token() }}' // Kirim CSRF token
            };

            try {
                const response = await fetch('{{ route("admin.import.save") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(dataToSave)
                });

                const result = await response.json();

                if (!response.ok) {
                    throw new Error(result.message || 'Gagal menyimpan.');
                }

                // Sukses! Tutup modal dan reset
                importModal.classList.add('hidden');
                alert('Sukses! Mainan berhasil diimpor ke toko Anda.');

            } catch (error) {
                modalError.innerText = error.message;
                modalError.classList.remove('hidden');
            } finally {
                toggleSaveLoading(false);
            }
        });

        // Helper loading state
        function toggleSearchLoading(isLoading) {
            searchSpinner.classList.toggle('hidden', !isLoading);
            searchLabel.classList.toggle('hidden', isLoading);
            searchButton.disabled = isLoading;
        }
        function toggleSaveLoading(isLoading) {
            saveSpinner.classList.toggle('hidden', !isLoading);
            saveLabel.classList.toggle('hidden', isLoading);
            saveButton.disabled = isLoading;
            cancelButton.disabled = isLoading;
        }
    });
</script>
@endsection
