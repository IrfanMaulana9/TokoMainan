@extends('layouts.app')

@section('content')
<div class="min-h-[calc(100vh-64px)] flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8 bg-slate-50 dark:bg-slate-900 transition-colors duration-300 relative overflow-hidden">
    
    <!-- Background Decoration -->
    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full h-full max-w-7xl pointer-events-none">
        <div class="absolute top-0 left-0 w-96 h-96 bg-purple-200 dark:bg-purple-900/20 rounded-full blur-3xl opacity-50 -translate-x-1/2 -translate-y-1/2"></div>
        <div class="absolute bottom-0 right-0 w-96 h-96 bg-pink-200 dark:bg-pink-900/20 rounded-full blur-3xl opacity-50 translate-x-1/2 translate-y-1/2"></div>
    </div>

    <!-- Register Card -->
    <div class="w-full max-w-md bg-white dark:bg-slate-800 rounded-3xl shadow-2xl border border-slate-100 dark:border-slate-700 overflow-hidden relative z-10">
        
        <!-- Header -->
        <div class="px-8 pt-10 pb-6 text-center">
            <div class="mx-auto w-16 h-16 bg-gradient-to-br from-purple-600 to-pink-600 rounded-2xl flex items-center justify-center text-3xl shadow-lg mb-6 transform rotate-3">
                🚀
            </div>
            <h2 class="text-3xl font-black text-slate-800 dark:text-white mb-2">Buat Akun Baru</h2>
            <p class="text-slate-500 dark:text-slate-400">Bergabunglah dengan komunitas ToyHub!</p>
        </div>

        <!-- Form -->
        <div class="px-8 pb-10">
            <form method="POST" action="{{ route('register') }}" class="space-y-5">
                @csrf

                <!-- Name Input -->
                <div class="space-y-2">
                    <label for="name" class="text-sm font-bold text-slate-700 dark:text-slate-300">Nama Lengkap</label>
                    <input id="name" class="block w-full px-4 py-3.5 bg-slate-50 dark:bg-slate-700/50 border-2 border-slate-200 dark:border-slate-600 rounded-xl focus:border-purple-500 focus:ring-purple-500/20 text-slate-800 dark:text-white transition-all font-medium" 
                           type="text" name="name" :value="old('name')" required autofocus />
                    <x-input-error :messages="$errors->get('name')" class="text-red-500 text-sm" />
                </div>

                <!-- Email Input -->
                <div class="space-y-2">
                    <label for="email" class="text-sm font-bold text-slate-700 dark:text-slate-300">Alamat Email</label>
                    <input id="email" class="block w-full px-4 py-3.5 bg-slate-50 dark:bg-slate-700/50 border-2 border-slate-200 dark:border-slate-600 rounded-xl focus:border-purple-500 focus:ring-purple-500/20 text-slate-800 dark:text-white transition-all font-medium" 
                           type="email" name="email" :value="old('email')" required />
                    <x-input-error :messages="$errors->get('email')" class="text-red-500 text-sm" />
                </div>

                <!-- Password Input -->
                <div class="space-y-2">
                    <label for="password" class="text-sm font-bold text-slate-700 dark:text-slate-300">Kata Sandi</label>
                    <input id="password" class="block w-full px-4 py-3.5 bg-slate-50 dark:bg-slate-700/50 border-2 border-slate-200 dark:border-slate-600 rounded-xl focus:border-purple-500 focus:ring-purple-500/20 text-slate-800 dark:text-white transition-all font-medium" 
                           type="password" name="password" required autocomplete="new-password" />
                    <x-input-error :messages="$errors->get('password')" class="text-red-500 text-sm" />
                </div>

                <!-- Confirm Password -->
                <div class="space-y-2">
                    <label for="password_confirmation" class="text-sm font-bold text-slate-700 dark:text-slate-300">Konfirmasi Kata Sandi</label>
                    <input id="password_confirmation" class="block w-full px-4 py-3.5 bg-slate-50 dark:bg-slate-700/50 border-2 border-slate-200 dark:border-slate-600 rounded-xl focus:border-purple-500 focus:ring-purple-500/20 text-slate-800 dark:text-white transition-all font-medium" 
                           type="password" name="password_confirmation" required autocomplete="new-password" />
                </div>

                <div class="pt-4">
                    <button type="submit" class="w-full bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-700 hover:to-pink-700 text-white text-lg font-bold py-4 px-6 rounded-xl shadow-lg shadow-purple-500/30 transform hover:-translate-y-1 transition-all duration-300">
                        Daftar Sekarang
                    </button>
                </div>
            </form>

            <div class="mt-8 pt-6 border-t border-slate-100 dark:border-slate-700 text-center">
                <p class="text-slate-500 dark:text-slate-400 mb-2">Sudah punya akun?</p>
                <a href="{{ route('login') }}" class="inline-flex items-center text-purple-600 hover:text-purple-700 dark:text-purple-400 dark:hover:text-purple-300 font-bold transition-colors">
                    Masuk ke Akun Anda
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
