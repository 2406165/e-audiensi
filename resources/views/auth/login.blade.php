@extends('layouts.guest')
@section('title', 'Masuk - E-Audiensi DPRD Garut')

@section('content')
<div class="flex w-full min-h-screen font-sans bg-gray-50" x-data="{ showPassword: false, isLoading: false }">

    {{-- ================================================================ --}}
    {{-- KIRI: Panel Branding Solid Color --}}
    {{-- ================================================================ --}}
    <div class="hidden lg:flex w-1/2 bg-[#173A87] flex-col justify-center px-16 xl:px-24">
        <div class="max-w-lg">
            {{-- Logo --}}
            <div class="mb-8">
                <img src="{{ asset('images/Logo_DPRD_Kabupaten_Garut.png') }}" alt="Logo DPRD" class="w-20 h-20 object-contain drop-shadow-md">
            </div>

            {{-- Judul --}}
            <h1 class="text-4xl xl:text-5xl font-bold text-white tracking-tight leading-tight mb-6">
                Sistem E-Audiensi<br>
                <span class="text-blue-300">DPRD Kab. Garut</span>
            </h1>
            
            {{-- Deskripsi --}}
            <p class="text-blue-100/80 text-lg leading-relaxed mb-10">
                Platform digital terpadu untuk penyampaian aspirasi masyarakat, transparansi aksi, dan manajemen penjadwalan komisi secara efisien.
            </p>

            {{-- Badges --}}
            <div class="flex items-center gap-4 text-sm font-medium">
                <span class="px-4 py-1.5 rounded-full bg-white/10 text-white border border-white/20 backdrop-blur-sm">
                    Modern UI
                </span>
                <span class="px-4 py-1.5 rounded-full bg-white/10 text-white border border-white/20 backdrop-blur-sm">
                    Real-time Tracking
                </span>
            </div>
        </div>
    </div>

    {{-- ================================================================ --}}
    {{-- KANAN: Form Login Card --}}
    {{-- ================================================================ --}}
    <div class="w-full lg:w-1/2 flex items-center justify-center p-6 sm:p-12">
        <div class="w-full max-w-md bg-white rounded-[2rem] shadow-[0_8px_30px_rgb(0,0,0,0.04)] p-8 sm:p-10 border border-gray-100">
            
            {{-- Mobile Logo --}}
            <div class="lg:hidden flex justify-center mb-8">
                <img src="{{ asset('images/Logo_DPRD_Kabupaten_Garut.png') }}" alt="Logo DPRD" class="w-20 h-20 object-contain drop-shadow-md">
            </div>

            {{-- Header Form --}}
            <div class="mb-8">
                <h2 class="text-2xl font-bold text-gray-900 tracking-tight">Selamat Datang!!</h2>
                <p class="text-sm text-gray-500 mt-2">
                    Silakan masuk untuk mengelola pengajuan Anda.
                </p>
            </div>

            {{-- Flash Message Error --}}
            @if(session('error'))
                <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-100 flex items-start gap-3">
                    <svg class="w-5 h-5 text-red-600 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <p class="text-sm text-red-600 font-medium">{{ session('error') }}</p>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" @submit="isLoading = true" class="space-y-5">
                @csrf
                
                {{-- Email / NIK --}}
                <div>
                    <label for="email" class="block text-sm font-semibold text-gray-800 mb-2">Email / NIK</label>
                    <input id="email" name="email" type="text" autocomplete="email" required value="{{ old('email') }}"
                        class="block w-full rounded-xl border-gray-200 bg-gray-50 text-gray-900 text-sm px-4 py-3.5 transition-all duration-200 
                        {{ $errors->has('email') 
                            ? 'border-red-300 focus:ring-4 focus:ring-red-500/20 focus:border-red-500' 
                            : 'focus:bg-white focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500' }}" 
                        placeholder="Masukkan email atau NIK Anda">
                    @error('email')
                        <p class="mt-2 text-xs text-red-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Kata Sandi --}}
                <div>
                    <div class="flex justify-between items-center mb-2">
                        <label for="password" class="block text-sm font-semibold text-gray-800">Kata Sandi</label>
                        <a href="#" class="text-xs font-bold text-blue-600 hover:text-blue-700 transition-colors">Lupa sandi?</a>
                    </div>
                    <div class="relative">
                        <input id="password" name="password" :type="showPassword ? 'text' : 'password'" autocomplete="current-password" required
                            class="block w-full rounded-xl border-gray-200 bg-gray-50 text-gray-900 text-sm px-4 py-3.5 pr-11 transition-all duration-200 
                            {{ $errors->has('password') 
                                ? 'border-red-300 focus:ring-4 focus:ring-red-500/20 focus:border-red-500' 
                                : 'focus:bg-white focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500' }}" 
                            placeholder="••••••••">
                        <button type="button" @click="showPassword = !showPassword" tabindex="-1"
                            class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-400 hover:text-gray-600 focus:outline-none">
                            <svg x-show="!showPassword" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            <svg x-show="showPassword" style="display:none;" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                        </button>
                    </div>
                    @error('password')
                        <p class="mt-2 text-xs text-red-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Remember Me --}}
                <div class="flex items-center pt-1">
                    <input id="remember_me" name="remember" type="checkbox" 
                        class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded cursor-pointer">
                    <label for="remember_me" class="ml-2 block text-sm text-gray-500 cursor-pointer select-none">
                        Ingat saya di perangkat ini
                    </label>
                </div>

                {{-- Submit Button --}}
                <div class="pt-2">
                    <button type="submit" 
                        :disabled="isLoading"
                        class="w-full flex items-center justify-center py-3.5 px-6 rounded-xl text-sm font-bold text-white bg-[#2563EB] hover:bg-[#1D4ED8] focus:outline-none focus:ring-4 focus:ring-blue-500/30 transition-all duration-200 disabled:opacity-70 disabled:cursor-not-allowed shadow-md shadow-blue-500/20">
                        <span x-show="!isLoading">Masuk Sekarang</span>
                        <span x-show="isLoading" style="display:none;" class="flex items-center gap-2">
                            <svg class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            Memproses...
                        </span>
                    </button>
                </div>
            </form>

            {{-- Google Login Option --}}
            <div class="mt-6 mb-6">
                <div class="relative">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-gray-100"></div>
                    </div>
                    <div class="relative flex justify-center text-xs">
                        <span class="bg-white px-4 text-gray-400 font-medium">Atau lanjutkan dengan</span>
                    </div>
                </div>
                <div class="mt-6">
                    <a href="{{ route('auth.google') }}" class="w-full flex items-center justify-center gap-3 px-4 py-3 border border-gray-200 rounded-xl bg-white text-sm font-bold text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-4 focus:ring-gray-100 transition-all duration-200 shadow-sm hover:shadow">
                        <svg class="w-5 h-5" viewBox="0 0 24 24">
                            <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                            <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                            <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
                            <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
                        </svg>
                        Google
                    </a>
                </div>
            </div>

            {{-- Footer Link --}}
            <p class="text-center text-sm text-gray-500">
                Belum terdaftar? 
                <a href="{{ route('register') }}" class="font-bold text-blue-600 hover:text-blue-800 transition-colors">Daftar Akun Pemohon</a>
            </p>
        </div>
    </div>
</div>
@endsection
