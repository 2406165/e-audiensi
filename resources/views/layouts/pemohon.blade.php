<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <link rel="icon" href="{{ asset('images/Logo_DPRD_Kabupaten_Garut.png') }}" type="image/png">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard Pemohon') - E-Audiensi</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Scripts & Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="font-sans antialiased text-gray-900 bg-gray-50 flex h-screen overflow-hidden lg:flex-row flex-col" x-data="{ profileDropdownOpen: false }">
    @php
        $diprosesCount = 0;
        if(Auth::check()) {
            $diprosesCount = \App\Models\Pengajuan::where('user_id', Auth::id())
                ->where('status_saat_ini', 'not like', '%Selesai%')
                ->where('status_saat_ini', 'not like', '%Ditolak%')
                ->count();
        }
    @endphp

    <!-- Sidebar (Desktop Only) -->
    <div class="hidden lg:flex flex-col w-72 bg-[#0052cc] text-white shadow-2xl relative z-20">
        
        <!-- Logo Area -->
        <div class="flex items-center justify-center h-20 px-6 bg-[#0047b3] border-b border-[#003d99] shadow-inner">
            <div class="flex items-center gap-3">
                <img src="{{ asset('images/Logo_DPRD_Kabupaten_Garut.png') }}" alt="Logo" class="w-10 h-10 object-contain drop-shadow-md">
                <span class="font-extrabold text-xl tracking-wider bg-clip-text text-transparent bg-gradient-to-r from-white to-blue-200">E-Audiensi</span>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 px-4 py-8 space-y-3 overflow-y-auto custom-scrollbar">
            <!-- Link Dashboard -->
            <a href="{{ route('pemohon.dashboard') }}" 
               class="{{ request()->routeIs('pemohon.dashboard') ? 'bg-white/10 text-white shadow-md border-l-4 border-white' : 'text-blue-100 hover:bg-white/5 hover:text-white border-l-4 border-transparent' }} flex items-center gap-4 px-4 py-3.5 rounded-r-xl transition-all duration-300 group">
                <svg class="w-6 h-6 opacity-80 group-hover:opacity-100 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                <span class="font-semibold text-sm tracking-wide">Dashboard</span>
            </a>

            <!-- Link Buat Pengajuan -->
            <a href="{{ route('pemohon.pengajuan.create') }}" 
               class="{{ request()->routeIs('pemohon.pengajuan.create') ? 'bg-white/10 text-white shadow-md border-l-4 border-white' : 'text-blue-100 hover:bg-white/5 hover:text-white border-l-4 border-transparent' }} flex items-center gap-4 px-4 py-3.5 rounded-r-xl transition-all duration-300 group">
                <div class="relative">
                    <svg class="w-6 h-6 opacity-80 group-hover:opacity-100 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m5 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    <span class="absolute -top-1 -right-1 w-2.5 h-2.5 bg-red-500 rounded-full border-2 border-[#0052cc]"></span>
                </div>
                <span class="font-semibold text-sm tracking-wide">Buat Pengajuan</span>
            </a>

            <!-- Link Riwayat & Lacak -->
            <a href="{{ route('pemohon.tracking.index') }}" 
               class="{{ request()->routeIs('pemohon.tracking.*') ? 'bg-white/10 text-white shadow-md border-l-4 border-white' : 'text-blue-100 hover:bg-white/5 hover:text-white border-l-4 border-transparent' }} flex items-center justify-between px-4 py-3.5 rounded-r-xl transition-all duration-300 group">
                <div class="flex items-center gap-4">
                    <svg class="w-6 h-6 opacity-80 group-hover:opacity-100 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span class="font-semibold text-sm tracking-wide">Riwayat & Lacak</span>
                </div>
                @if($diprosesCount > 0)
                    <span class="bg-amber-500 text-white text-xs font-bold px-2 py-0.5 rounded-full shadow-sm" title="Ada {{ $diprosesCount }} pengajuan diproses">{{ $diprosesCount }}</span>
                @endif
            </a>

            <!-- Link Kotak Masuk -->
            <a href="{{ route('pemohon.kotak-masuk.index') }}" 
               class="{{ request()->routeIs('pemohon.kotak-masuk.*') ? 'bg-white/10 text-white shadow-md border-l-4 border-white' : 'text-blue-100 hover:bg-white/5 hover:text-white border-l-4 border-transparent' }} flex items-center gap-4 px-4 py-3.5 rounded-r-xl transition-all duration-300 group">
                <svg class="w-6 h-6 opacity-80 group-hover:opacity-100 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                <span class="font-semibold text-sm tracking-wide">Kotak Masuk</span>
            </a>
        </nav>

        <!-- Sidebar Footer (User Account & Action) -->
        <div class="p-6 bg-[#0047b3] shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.1)]">
            <div class="flex items-center gap-4 mb-5">
                <div class="relative">
                    @if(Auth::user()->photo)
                        <img src="{{ Storage::url(Auth::user()->photo) }}" alt="Avatar" class="w-12 h-12 rounded-full object-cover border-2 border-white shadow-sm">
                    @else
                        <div class="w-12 h-12 rounded-full bg-gradient-to-br from-blue-100 to-blue-200 flex items-center justify-center text-blue-800 font-extrabold text-lg border-2 border-white shadow-sm">
                            {{ substr(Auth::user()->name ?? 'U', 0, 1) }}
                        </div>
                    @endif
                    <div class="absolute bottom-0 right-0 w-3.5 h-3.5 bg-green-400 border-2 border-[#0047b3] rounded-full"></div>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-bold text-white truncate">{{ Auth::user()->name ?? 'User' }}</p>
                    <p class="text-xs text-blue-200 font-medium truncate mt-0.5">Pemohon Audiensi</p>
                </div>
            </div>

            <div class="flex gap-2">
                <a href="{{ route('pemohon.profile.index') }}" title="Pengaturan Profil" class="flex-1 flex items-center justify-center gap-2 px-3 py-2.5 bg-white/10 text-white rounded-xl hover:bg-white/20 transition-all text-xs font-bold backdrop-blur-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    Profil
                </a>
                <form method="POST" action="{{ route('logout') }}" class="flex-1">
                    @csrf
                    <button type="submit" title="Keluar" class="w-full flex items-center justify-center gap-2 px-3 py-2.5 bg-red-500/80 text-white rounded-xl hover:bg-red-600 transition-all text-xs font-bold backdrop-blur-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col h-full overflow-hidden bg-gray-50/50 relative">
        
        <!-- Mobile Top Header (Glassmorphism) -->
        <header class="lg:hidden sticky top-0 z-40 h-16 bg-white/80 backdrop-blur-md border-b border-gray-100 flex items-center justify-between px-5 shadow-sm">
            <div class="flex items-center gap-3">
                <img src="{{ asset('images/Logo_DPRD_Kabupaten_Garut.png') }}" alt="Logo" class="w-8 h-8 object-contain">
                <span class="font-extrabold text-lg text-gray-900 tracking-tight">E-Audiensi</span>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('pemohon.profile.index') }}" class="relative group">
                    @if(Auth::user()->photo)
                        <img src="{{ Storage::url(Auth::user()->photo) }}" alt="Avatar" class="w-9 h-9 rounded-full object-cover border-2 border-blue-50 shadow-sm group-hover:border-blue-500 transition-colors">
                    @else
                        <div class="w-9 h-9 rounded-full bg-gradient-to-br from-blue-500 to-blue-700 flex items-center justify-center text-white font-bold text-sm shadow-sm group-hover:ring-2 ring-blue-300 ring-offset-1 transition-all">
                            {{ substr(Auth::user()->name ?? 'U', 0, 1) }}
                        </div>
                    @endif
                </a>
            </div>
        </header>

        <!-- Main Content -->
        <main class="flex-1 overflow-x-hidden overflow-y-auto w-full p-4 pb-28 lg:pb-8 sm:p-6 lg:p-8">
            @yield('content')
        </main>

        <!-- Mobile Bottom Navigation (App-like feel) -->
        <nav class="lg:hidden fixed bottom-0 left-0 right-0 z-50 bg-white/90 backdrop-blur-xl border-t border-gray-100 shadow-[0_-4px_20px_-5px_rgba(0,0,0,0.05)] px-2 py-2 pb-safe flex items-center justify-around">
            <!-- Home -->
            <a href="{{ route('pemohon.dashboard') }}" class="flex flex-col items-center gap-1 p-2 w-16 {{ request()->routeIs('pemohon.dashboard') ? 'text-blue-600' : 'text-gray-400 hover:text-gray-600' }} transition-colors">
                <div class="{{ request()->routeIs('pemohon.dashboard') ? 'bg-blue-50 p-1.5 rounded-xl' : '' }} transition-all">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="{{ request()->routeIs('pemohon.dashboard') ? '2.5' : '2' }}" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                </div>
                <span class="text-[10px] font-bold tracking-wide">Home</span>
            </a>
            
            <!-- Buat -->
            <a href="{{ route('pemohon.pengajuan.create') }}" class="flex flex-col items-center gap-1 p-2 w-16 {{ request()->routeIs('pemohon.pengajuan.create') ? 'text-blue-600' : 'text-gray-400 hover:text-gray-600' }} transition-colors">
                <div class="{{ request()->routeIs('pemohon.pengajuan.create') ? 'bg-blue-50 p-1.5 rounded-xl' : '' }} transition-all relative">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="{{ request()->routeIs('pemohon.pengajuan.create') ? '2.5' : '2' }}" d="M12 4v16m8-8H4"></path></svg>
                    @if(!request()->routeIs('pemohon.pengajuan.create'))
                        <span class="absolute top-1 right-1 w-2 h-2 bg-red-500 rounded-full border-2 border-white"></span>
                    @endif
                </div>
                <span class="text-[10px] font-bold tracking-wide">Buat Baru</span>
            </a>

            <!-- Lacak -->
            <a href="{{ route('pemohon.tracking.index') }}" class="flex flex-col items-center gap-1 p-2 w-16 {{ request()->routeIs('pemohon.tracking.*') ? 'text-blue-600' : 'text-gray-400 hover:text-gray-600' }} transition-colors relative">
                <div class="{{ request()->routeIs('pemohon.tracking.*') ? 'bg-blue-50 p-1.5 rounded-xl' : '' }} transition-all relative">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="{{ request()->routeIs('pemohon.tracking.*') ? '2.5' : '2' }}" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path></svg>
                    @if($diprosesCount > 0)
                        <span class="absolute -top-1 -right-1 w-4 h-4 bg-amber-500 border-2 border-white text-white text-[9px] font-bold rounded-full flex items-center justify-center shadow-sm">{{ $diprosesCount }}</span>
                    @endif
                </div>
                <span class="text-[10px] font-bold tracking-wide">Lacak</span>
            </a>

            <!-- Kotak Masuk -->
            <a href="{{ route('pemohon.kotak-masuk.index') }}" class="flex flex-col items-center gap-1 p-2 w-16 {{ request()->routeIs('pemohon.kotak-masuk.*') ? 'text-blue-600' : 'text-gray-400 hover:text-gray-600' }} transition-colors">
                <div class="{{ request()->routeIs('pemohon.kotak-masuk.*') ? 'bg-blue-50 p-1.5 rounded-xl' : '' }} transition-all relative">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="{{ request()->routeIs('pemohon.kotak-masuk.*') ? '2.5' : '2' }}" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                </div>
                <span class="text-[10px] font-bold tracking-wide">Inbox</span>
            </a>
        </nav>
    </div>


    <!-- Toast Notifications -->
    <div x-data="{ 
            showSuccess: {{ session('success') ? 'true' : 'false' }}, 
            showError: {{ session('error') || $errors->any() ? 'true' : 'false' }},
            successMessage: '{{ session('success') }}',
            errorMessage: '{{ session('error') ? session('error') : ($errors->any() ? addslashes($errors->first()) : '') }}',
            init() {
                if(this.showSuccess) setTimeout(() => this.showSuccess = false, 4000);
                if(this.showError) setTimeout(() => this.showError = false, 5000);
            }
         }" 
         @notify-error.window="showError = true; errorMessage = $event.detail; setTimeout(() => showError = false, 5000)"
         @notify-success.window="showSuccess = true; successMessage = $event.detail; setTimeout(() => showSuccess = false, 4000)"
         class="fixed top-5 right-5 z-[70] flex flex-col gap-3">
         
        <!-- Success Toast -->
        <div x-show="showSuccess" style="display: none;"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 transform translate-x-full"
             x-transition:enter-end="opacity-100 transform translate-x-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 transform translate-x-0"
             x-transition:leave-end="opacity-0 transform translate-x-full"
             class="flex items-start gap-3 p-4 bg-white border-l-4 border-green-500 rounded-xl shadow-lg w-80">
            <div class="flex-shrink-0">
                <div class="w-8 h-8 bg-green-100 text-green-500 rounded-full flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                </div>
            </div>
            <div class="flex-1">
                <h4 class="text-sm font-bold text-gray-900">Berhasil!</h4>
                <p class="text-sm text-gray-600 mt-0.5" x-text="successMessage"></p>
            </div>
            <button @click="showSuccess = false" class="text-gray-400 hover:text-gray-600 focus:outline-none">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        <!-- Error Toast -->
        <div x-show="showError" style="display: none;"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 transform translate-x-full"
             x-transition:enter-end="opacity-100 transform translate-x-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 transform translate-x-0"
             x-transition:leave-end="opacity-0 transform translate-x-full"
             class="flex items-start gap-3 p-4 bg-white border-l-4 border-red-500 rounded-xl shadow-lg w-80">
            <div class="flex-shrink-0">
                <div class="w-8 h-8 bg-red-100 text-red-500 rounded-full flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
            </div>
            <div class="flex-1">
                <h4 class="text-sm font-bold text-gray-900">Terjadi Kesalahan</h4>
                <p class="text-sm text-gray-600 mt-0.5" x-text="errorMessage"></p>
            </div>
            <button @click="showError = false" class="text-gray-400 hover:text-gray-600 focus:outline-none">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
    </div>
</body>
</html>
