@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-slate-50 dark:bg-slate-900 py-12 transition-colors duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Page Header -->
        <div class="text-center mb-12 animate-fade-in-down">
            <h1 class="text-4xl md:text-5xl font-black text-slate-800 dark:text-white mb-4">
                Checkout
            </h1>
            <p class="text-lg text-slate-600 dark:text-slate-400">
                Selesaikan pesanan Anda dengan metode pembayaran yang tersedia.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            
            <!-- Left Column: Forms -->
            <div class="lg:col-span-8 space-y-8">
                
                <!-- Step 1: Shipping Info -->
                <div class="bg-white dark:bg-slate-800 rounded-3xl p-8 shadow-xl border border-slate-100 dark:border-slate-700 relative overflow-hidden group">
                    <div class="absolute top-0 left-0 w-2 h-full bg-purple-500"></div>
                    <div class="flex items-center gap-4 mb-6">
                        <div class="w-12 h-12 rounded-full bg-purple-100 dark:bg-purple-900/30 flex items-center justify-center text-purple-600 dark:text-purple-400 font-bold text-xl">1</div>
                        <h2 class="text-2xl font-bold text-slate-800 dark:text-white">Informasi Pengiriman</h2>
                    </div>

                    <div class="space-y-6">
                        <div>
                            <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Nama Penerima</label>
                            <input type="text" id="nama_pembeli" value="{{ Auth::user()->name }}" class="w-full px-4 py-3 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 focus:ring-2 focus:ring-purple-500 focus:border-transparent outline-none transition dark:text-white" placeholder="Nama Lengkap">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Alamat Lengkap</label>
                            <textarea id="alamat_pembeli" rows="3" class="w-full px-4 py-3 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 focus:ring-2 focus:ring-purple-500 focus:border-transparent outline-none transition dark:text-white" placeholder="Jalan, Nomor Rumah, Kota, Kode Pos...">{{ Auth::user()->alamat ?? '' }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Step 2: Payment Method -->
                <div class="bg-white dark:bg-slate-800 rounded-3xl p-8 shadow-xl border border-slate-100 dark:border-slate-700 relative overflow-hidden">
                    <div class="absolute top-0 left-0 w-2 h-full bg-pink-500"></div>
                    <div class="flex items-center gap-4 mb-6">
                        <div class="w-12 h-12 rounded-full bg-pink-100 dark:bg-pink-900/30 flex items-center justify-center text-pink-600 dark:text-pink-400 font-bold text-xl">2</div>
                        <h2 class="text-2xl font-bold text-slate-800 dark:text-white">Metode Pembayaran</h2>
                    </div>

                    <!-- Payment Options Grid -->
                    <div class="space-y-4">
                        
                        <!-- Option: E-Wallet -->
                        <div class="payment-option-card border-2 border-slate-200 dark:border-slate-700 rounded-2xl p-5 cursor-pointer hover:border-purple-500 transition-all duration-300 group" data-category="ewallet">
                            <div class="flex items-center gap-4 pointer-events-none">
                                <div class="w-6 h-6 rounded-full border-2 border-slate-300 dark:border-slate-500 flex items-center justify-center radio-indicator transition-colors duration-300">
                                    <div class="w-3 h-3 rounded-full bg-purple-600 hidden"></div>
                                </div>
                                <div class="flex-1">
                                    <h3 class="font-bold text-slate-800 dark:text-white text-lg group-hover:text-purple-600 dark:group-hover:text-purple-400 transition-colors">E-Wallet</h3>
                                    <p class="text-sm text-slate-500 dark:text-slate-400">Pembayaran instan melalui dompet digital</p>
                                </div>
                                <div class="flex gap-2 text-2xl group-hover:scale-110 transition-transform duration-300">📱</div>
                            </div>
                            <!-- E-Wallet Sub-options -->
                            <div id="ewallet-options" class="hidden mt-6 pl-2 sm:pl-10 grid grid-cols-2 gap-4 animate-fade-in-down">
                                <button type="button" class="sub-method-btn relative overflow-hidden p-4 bg-slate-50 dark:bg-slate-800 border-2 border-slate-200 dark:border-slate-600 rounded-xl text-center transition-all duration-300 hover:scale-[1.02] hover:shadow-md hover:border-purple-400 dark:hover:border-purple-400 group/btn" data-value="gopay">
                                    <span class="font-bold text-slate-700 dark:text-slate-200 group-hover/btn:text-purple-600 dark:group-hover/btn:text-purple-400 transition-colors">GoPay</span>
                                    <div class="absolute inset-0 bg-purple-50 dark:bg-purple-900/10 opacity-0 group-hover/btn:opacity-100 transition-opacity duration-300"></div>
                                </button>
                                <button type="button" class="sub-method-btn relative overflow-hidden p-4 bg-slate-50 dark:bg-slate-800 border-2 border-slate-200 dark:border-slate-600 rounded-xl text-center transition-all duration-300 hover:scale-[1.02] hover:shadow-md hover:border-purple-400 dark:hover:border-purple-400 group/btn" data-value="ovo">
                                    <span class="font-bold text-slate-700 dark:text-slate-200 group-hover/btn:text-purple-600 dark:group-hover/btn:text-purple-400 transition-colors">OVO</span>
                                    <div class="absolute inset-0 bg-purple-50 dark:bg-purple-900/10 opacity-0 group-hover/btn:opacity-100 transition-opacity duration-300"></div>
                                </button>
                                <button type="button" class="sub-method-btn relative overflow-hidden p-4 bg-slate-50 dark:bg-slate-800 border-2 border-slate-200 dark:border-slate-600 rounded-xl text-center transition-all duration-300 hover:scale-[1.02] hover:shadow-md hover:border-purple-400 dark:hover:border-purple-400 group/btn" data-value="dana">
                                    <span class="font-bold text-slate-700 dark:text-slate-200 group-hover/btn:text-purple-600 dark:group-hover/btn:text-purple-400 transition-colors">Dana</span>
                                    <div class="absolute inset-0 bg-purple-50 dark:bg-purple-900/10 opacity-0 group-hover/btn:opacity-100 transition-opacity duration-300"></div>
                                </button>
                                <button type="button" class="sub-method-btn relative overflow-hidden p-4 bg-slate-50 dark:bg-slate-800 border-2 border-slate-200 dark:border-slate-600 rounded-xl text-center transition-all duration-300 hover:scale-[1.02] hover:shadow-md hover:border-purple-400 dark:hover:border-purple-400 group/btn" data-value="shopeepay">
                                    <span class="font-bold text-slate-700 dark:text-slate-200 group-hover/btn:text-purple-600 dark:group-hover/btn:text-purple-400 transition-colors">ShopeePay</span>
                                    <div class="absolute inset-0 bg-purple-50 dark:bg-purple-900/10 opacity-0 group-hover/btn:opacity-100 transition-opacity duration-300"></div>
                                </button>
                            </div>
                        </div>

                        <!-- Option: Bank Transfer -->
                        <div class="payment-option-card border-2 border-slate-200 dark:border-slate-700 rounded-2xl p-5 cursor-pointer hover:border-purple-500 transition-all duration-300 group" data-category="bank_transfer">
                            <div class="flex items-center gap-4 pointer-events-none">
                                <div class="w-6 h-6 rounded-full border-2 border-slate-300 dark:border-slate-500 flex items-center justify-center radio-indicator transition-colors duration-300">
                                    <div class="w-3 h-3 rounded-full bg-purple-600 hidden"></div>
                                </div>
                                <div class="flex-1">
                                    <h3 class="font-bold text-slate-800 dark:text-white text-lg group-hover:text-purple-600 dark:group-hover:text-purple-400 transition-colors">Virtual Account</h3>
                                    <p class="text-sm text-slate-500 dark:text-slate-400">Transfer otomatis, cek otomatis</p>
                                </div>
                                <div class="flex gap-2 text-2xl group-hover:scale-110 transition-transform duration-300">🏦</div>
                            </div>
                             <!-- VA Sub-options -->
                            <div id="bank-options" class="hidden mt-6 pl-2 sm:pl-10 grid grid-cols-2 gap-4 animate-fade-in-down">
                                <button type="button" class="sub-method-btn relative overflow-hidden p-4 bg-slate-50 dark:bg-slate-800 border-2 border-slate-200 dark:border-slate-600 rounded-xl text-center transition-all duration-300 hover:scale-[1.02] hover:shadow-md hover:border-purple-400 dark:hover:border-purple-400 group/btn" data-value="bca">
                                    <span class="font-bold text-slate-700 dark:text-slate-200 group-hover/btn:text-purple-600 dark:group-hover/btn:text-purple-400 transition-colors">BCA</span>
                                    <div class="absolute inset-0 bg-purple-50 dark:bg-purple-900/10 opacity-0 group-hover/btn:opacity-100 transition-opacity duration-300"></div>
                                </button>
                                <button type="button" class="sub-method-btn relative overflow-hidden p-4 bg-slate-50 dark:bg-slate-800 border-2 border-slate-200 dark:border-slate-600 rounded-xl text-center transition-all duration-300 hover:scale-[1.02] hover:shadow-md hover:border-purple-400 dark:hover:border-purple-400 group/btn" data-value="mandiri">
                                    <span class="font-bold text-slate-700 dark:text-slate-200 group-hover/btn:text-purple-600 dark:group-hover/btn:text-purple-400 transition-colors">Mandiri</span>
                                    <div class="absolute inset-0 bg-purple-50 dark:bg-purple-900/10 opacity-0 group-hover/btn:opacity-100 transition-opacity duration-300"></div>
                                </button>
                                <button type="button" class="sub-method-btn relative overflow-hidden p-4 bg-slate-50 dark:bg-slate-800 border-2 border-slate-200 dark:border-slate-600 rounded-xl text-center transition-all duration-300 hover:scale-[1.02] hover:shadow-md hover:border-purple-400 dark:hover:border-purple-400 group/btn" data-value="bni">
                                    <span class="font-bold text-slate-700 dark:text-slate-200 group-hover/btn:text-purple-600 dark:group-hover/btn:text-purple-400 transition-colors">BNI</span>
                                    <div class="absolute inset-0 bg-purple-50 dark:bg-purple-900/10 opacity-0 group-hover/btn:opacity-100 transition-opacity duration-300"></div>
                                </button>
                                <button type="button" class="sub-method-btn relative overflow-hidden p-4 bg-slate-50 dark:bg-slate-800 border-2 border-slate-200 dark:border-slate-600 rounded-xl text-center transition-all duration-300 hover:scale-[1.02] hover:shadow-md hover:border-purple-400 dark:hover:border-purple-400 group/btn" data-value="bri">
                                    <span class="font-bold text-slate-700 dark:text-slate-200 group-hover/btn:text-purple-600 dark:group-hover/btn:text-purple-400 transition-colors">BRI</span>
                                    <div class="absolute inset-0 bg-purple-50 dark:bg-purple-900/10 opacity-0 group-hover/btn:opacity-100 transition-opacity duration-300"></div>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Summary -->
            <div class="lg:col-span-4">
                <div class="bg-white dark:bg-slate-800 rounded-3xl p-6 shadow-xl border border-slate-100 dark:border-slate-700 sticky top-24">
                    <h3 class="text-xl font-black text-slate-800 dark:text-white mb-6">Ringkasan Pesanan</h3>
                    
                    <div class="space-y-4 mb-6 max-h-96 overflow-y-auto custom-scrollbar">
                        @foreach($cartItems as $item)
                        <div class="flex gap-4">
                            <div class="w-16 h-16 rounded-lg bg-slate-100 overflow-hidden flex-shrink-0">
                                @if($item->mainan->gambar)
                                    <img src="{{ asset('storage/' . $item->mainan->gambar) }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-xl">🎁</div>
                                @endif
                            </div>
                            <div class="flex-1">
                                <h4 class="font-bold text-slate-800 dark:text-white text-sm line-clamp-2">{{ $item->mainan->nama }}</h4>
                                <div class="flex justify-between items-center mt-1">
                                    <span class="text-xs text-slate-500">Qty: {{ $item->jumlah }}</span>
                                    <span class="font-bold text-purple-600">Rp {{ number_format($item->mainan->harga * $item->jumlah, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <div class="border-t border-dashed border-slate-200 dark:border-slate-700 pt-6 space-y-3">
                        <div class="flex justify-between text-slate-600 dark:text-slate-400">
                            <span>Subtotal</span>
                            <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-slate-600 dark:text-slate-400">
                            <span>Biaya Layanan</span>
                            <span>Rp 0</span>
                        </div>
                        <div class="flex justify-between text-lg font-black text-slate-800 dark:text-white pt-3 border-t border-slate-100 dark:border-slate-700">
                            <span>Total Bayar</span>
                            <span class="text-purple-600">Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <button id="btn-pay-now" class="w-full mt-8 bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-700 hover:to-pink-700 text-white font-bold py-4 rounded-xl shadow-lg transform hover:scale-[1.02] transition-all duration-200 flex items-center justify-center gap-2 group disabled:opacity-50 disabled:cursor-not-allowed">
                        <span>Bayar Sekarang</span>
                        <svg class="w-5 h-5 group-hover:translate-x-1 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        
                        <!-- Spinner -->
                        <svg class="animate-spin h-5 w-5 text-white hidden" id="loading-spinner" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                    </button>
                    
                    <div id="global-error" class="hidden mt-4 p-3 bg-red-100 border border-red-200 text-red-700 rounded-lg text-sm text-center"></div>

                    <p class="text-center text-xs text-slate-400 mt-4 flex items-center justify-center gap-1">
                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"></path></svg>
                        Transaksi Aman & Terenkripsi
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    // State
    let selectedCategory = null;
    let selectedSubMethod = null;

    const cards = document.querySelectorAll('.payment-option-card');
    const subBtns = document.querySelectorAll('.sub-method-btn'); // Select all visible sub-buttons regardless of parent

    // Handle Category Selection (Card Click)
    cards.forEach(card => {
        card.addEventListener('click', (e) => {
            // Ignore if clicking a sub-button directly
            if(e.target.closest('.sub-method-btn')) return;

            const category = card.dataset.category;
            
            // Check if already active (toggle behavior or keep active?)
            // We'll keep active but maybe reset submethod if desired. 
            // For now, let's just act as a selector.

            selectedCategory = category;
            selectedSubMethod = null; // Reset specific selection when changing category

            // Visual Updates for Cards
            cards.forEach(c => {
                c.classList.remove('border-purple-500', 'bg-purple-50', 'dark:bg-slate-700');
                c.querySelector('.radio-indicator div').classList.add('hidden');
                
                // Keep sub-options visible ONLY for active card
                const optionsDiv = c.querySelector('div[id$="-options"]');
                if(optionsDiv) optionsDiv.classList.add('hidden');
            });

            // Activate current card
            card.classList.add('border-purple-500', 'bg-purple-50', 'dark:bg-slate-700');
            card.querySelector('.radio-indicator div').classList.remove('hidden');

            // Show options for current card
            const activeOptions = card.querySelector('div[id$="-options"]');
            if(activeOptions) activeOptions.classList.remove('hidden');

            // Reset sub-buttons visual state globally
            subBtns.forEach(btn => {
                const val = btn.dataset.value;
                btn.className = 'sub-method-btn relative overflow-hidden p-4 bg-slate-50 dark:bg-slate-800 border-2 border-slate-200 dark:border-slate-600 rounded-xl text-center transition-all duration-300 hover:scale-[1.02] hover:shadow-md hover:border-purple-400 dark:hover:border-purple-400 group/btn';
                 btn.innerHTML = `
                    <span class="font-bold text-slate-700 dark:text-slate-200 group-hover/btn:text-purple-600 dark:group-hover/btn:text-purple-400 transition-colors">${val.toUpperCase()}</span>
                    <div class="absolute inset-0 bg-purple-50 dark:bg-purple-900/10 opacity-0 group-hover/btn:opacity-100 transition-opacity duration-300"></div>
                `;
            });
        });
    });

    // Handle Sub-method Selection
    subBtns.forEach(btn => {
        btn.addEventListener('click', (e) => {
            // Stop propagation so we don't re-trigger card click which resets submethod
            e.stopPropagation(); 
            
            const parentCard = btn.closest('.payment-option-card');
            
            // Ensure parent category is selected effectively (in case user jumps straight to button if logic allows)
            // But visually we should update everything just to be safe:
            if(parentCard.dataset.category !== selectedCategory) {
                 // Trigger card selection logic manually or just update state
                 selectedCategory = parentCard.dataset.category;
                 // (Ideally we trigger the card click logic, but let's just update styles locally to avoid complexity)
                 
                 // Update Cards Visuals
                 cards.forEach(c => {
                    c.classList.remove('border-purple-500', 'bg-purple-50', 'dark:bg-slate-700');
                    c.querySelector('.radio-indicator div').classList.add('hidden');
                    const o = c.querySelector('div[id$="-options"]');
                    if(o && c !== parentCard) o.classList.add('hidden');
                });
                parentCard.classList.add('border-purple-500', 'bg-purple-50', 'dark:bg-slate-700');
                parentCard.querySelector('.radio-indicator div').classList.remove('hidden');
                const ao = parentCard.querySelector('div[id$="-options"]');
                if(ao) ao.classList.remove('hidden');
            }

            selectedSubMethod = btn.dataset.value;

            // Reset all sub-buttons
            subBtns.forEach(b => {
                b.className = 'sub-method-btn relative overflow-hidden p-4 bg-slate-50 dark:bg-slate-800 border-2 border-slate-200 dark:border-slate-600 rounded-xl text-center transition-all duration-300 hover:scale-[1.02] hover:shadow-md hover:border-purple-400 dark:hover:border-purple-400 group/btn';
                b.innerHTML = `
                    <span class="font-bold text-slate-700 dark:text-slate-200 group-hover/btn:text-purple-600 dark:group-hover/btn:text-purple-400 transition-colors">${b.dataset.value.toUpperCase()}</span>
                    <div class="absolute inset-0 bg-purple-50 dark:bg-purple-900/10 opacity-0 group-hover/btn:opacity-100 transition-opacity duration-300"></div>
                `;
            });

            // Highlight clicked button
            btn.className = 'sub-method-btn relative overflow-hidden p-4 bg-gradient-to-r from-purple-600 to-pink-600 border-2 border-transparent rounded-xl text-center transition-all duration-300 shadow-lg scale-[1.02]';
            btn.innerHTML = `
                <span class="font-bold text-white">${btn.dataset.value.toUpperCase()}</span>
                <div class="absolute top-2 right-2 w-2 h-2 bg-white rounded-full animate-pulse"></div>
            `;
        });
    });

    // Handle Payment Submission
    document.getElementById('btn-pay-now').addEventListener('click', async () => {
        const nama = document.getElementById('nama_pembeli').value;
        const alamat = document.getElementById('alamat_pembeli').value;
        const errorBox = document.getElementById('global-error');
        const btn = document.getElementById('btn-pay-now');
        const spinner = document.getElementById('loading-spinner');

        errorBox.classList.add('hidden');
        
        if (!nama || !alamat) {
            errorBox.textContent = 'Mohon lengkapi Nama dan Alamat pengiriman.';
            errorBox.classList.remove('hidden');
            return;
        }

        if (!selectedCategory) {
            errorBox.textContent = 'Mohon pilih metode pembayaran.';
            errorBox.classList.remove('hidden');
            return;
        }

        if (!selectedSubMethod) {
            errorBox.textContent = 'Mohon pilih opsi pembayaran spesifik (Gopay/BCA/dll).';
            errorBox.classList.remove('hidden');
            return;
        }

        // Processing State
        btn.disabled = true;
        btn.querySelector('span').textContent = 'Memproses...';
        spinner.classList.remove('hidden');

        try {
            const payload = {
                nama_pembeli: nama,
                alamat_pembeli: alamat,
                payment_method: selectedCategory, 
                payment_submethod: selectedSubMethod
            };

            const res = await fetch('{{ route("payment.confirm") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify(payload)
            });

            const data = await res.json();

            if (res.ok && data.success) {
                window.location.href = data.redirect;
            } else {
                throw new Error(data.error || 'Gagal memproses pesanan.');
            }

        } catch (err) {
            console.error(err);
            errorBox.textContent = err.message;
            errorBox.classList.remove('hidden');
            btn.disabled = false;
            btn.querySelector('span').textContent = 'Bayar Sekarang';
            spinner.classList.add('hidden');
        }
    });
});
</script>
@endsection
