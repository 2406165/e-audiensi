<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <link rel="icon" href="{{ asset('images/Logo_DPRD_Kabupaten_Garut.png') }}" type="image/png">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Notulen Komisi') - E-Audiensi</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="font-sans antialiased text-gray-900 bg-gray-50 flex h-screen overflow-hidden" x-data="{ sidebarOpen: false }">

    <!-- Sidebar -->
    <div :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
         class="fixed inset-y-0 left-0 z-50 w-72 bg-rose-700 text-white transition-transform duration-300 ease-in-out lg:translate-x-0 lg:static lg:inset-0 flex flex-col shadow-xl">

        <!-- Logo -->
        <div class="flex items-center justify-between h-16 px-6 bg-rose-800/50 border-b border-rose-600/50">
            <div class="flex items-center gap-3">
                <img src="{{ asset('images/Logo_DPRD_Kabupaten_Garut.png') }}" alt="Logo" class="w-8 h-8 object-contain">
                <span class="font-bold text-lg tracking-wide">Notulen Komisi</span>
            </div>
            <button @click="sidebarOpen = false" class="lg:hidden text-rose-200 hover:text-white focus:outline-none">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
            <a href="{{ route('notulen-komisi.dashboard') }}"
               class="{{ request()->routeIs('notulen-komisi.dashboard') ? 'bg-rose-800 text-white shadow-inner' : 'text-rose-100 hover:bg-rose-600 hover:text-white' }} flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                <span class="font-medium text-sm">Dashboard</span>
            </a>

            <a href="{{ route('notulen-komisi.jadwal.index') }}"
               class="{{ request()->routeIs('notulen-komisi.jadwal.*') ? 'bg-rose-800 text-white shadow-inner' : 'text-rose-100 hover:bg-rose-600 hover:text-white' }} flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                <span class="font-medium text-sm">Kalender & Jadwal</span>
            </a>

            <a href="{{ route('notulen-komisi.tindak-lanjut.index') }}"
               class="{{ request()->routeIs('notulen-komisi.tindak-lanjut.*') ? 'bg-rose-800 text-white shadow-inner' : 'text-rose-100 hover:bg-rose-600 hover:text-white' }} flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                <span class="font-medium text-sm">Tindak Lanjut & Keputusan</span>
            </a>
        </nav>

        <!-- Sidebar Footer -->
        <div class="p-4 border-t border-rose-600/50">
            <div class="flex items-center gap-3 px-2 mb-4">
                @if(Auth::user()->photo)
                    <img src="{{ Storage::url(Auth::user()->photo) }}" alt="Avatar" class="w-10 h-10 rounded-full object-cover border-2 border-rose-400">
                @else
                    <div class="w-10 h-10 rounded-full bg-rose-100 flex items-center justify-center text-rose-700 font-bold">
                        {{ substr(Auth::user()->name ?? 'U', 0, 1) }}
                    </div>
                @endif
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-white truncate">{{ Auth::user()->name ?? 'User' }}</p>
                    <p class="text-xs text-rose-200 truncate">Notulen Komisi</p>
                </div>
            </div>

            <div class="space-y-2">
                <a href="{{ route('notulen-komisi.profile.index') }}" class="w-full flex items-center gap-3 px-4 py-3 text-sm font-medium text-rose-100 rounded-xl hover:bg-rose-600 hover:text-white transition-colors duration-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    Profil Saya
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 text-sm font-medium text-rose-200 rounded-xl hover:bg-red-600 hover:text-white transition-colors duration-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Mobile Backdrop -->
    <div x-show="sidebarOpen"
         x-transition:enter="transition-opacity ease-linear duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         x-transition:leave="transition-opacity ease-linear duration-300" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
         @click="sidebarOpen = false"
         class="fixed inset-0 z-40 bg-gray-900/80 backdrop-blur-sm lg:hidden" style="display: none;"></div>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col h-full overflow-hidden">
        <header class="h-16 bg-white border-b border-gray-200 flex items-center px-4 sm:px-6 z-10 shadow-sm lg:hidden">
            <button @click="sidebarOpen = true" class="p-2 rounded-lg text-gray-500 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-rose-500">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"></path></svg>
            </button>
            <div class="ml-4 font-bold text-lg text-gray-900">Notulen Komisi</div>
        </header>

        <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 p-4 sm:p-6 lg:p-8">
            @yield('content')
        </main>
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
         }" class="fixed top-5 right-5 z-[70] flex flex-col gap-3">
        <div x-show="showSuccess" style="display: none;"
             x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform translate-x-full" x-transition:enter-end="opacity-100 transform translate-x-0"
             x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 transform translate-x-0" x-transition:leave-end="opacity-0 transform translate-x-full"
             class="flex items-start gap-3 p-4 bg-white border-l-4 border-rose-500 rounded-xl shadow-lg w-80">
            <div class="w-8 h-8 bg-rose-100 text-rose-500 rounded-full flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            </div>
            <div class="flex-1">
                <h4 class="text-sm font-bold text-gray-900">Berhasil!</h4>
                <p class="text-sm text-gray-600 mt-0.5" x-text="successMessage"></p>
            </div>
            <button @click="showSuccess = false" class="text-gray-400 hover:text-gray-600">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
        <div x-show="showError" style="display: none;"
             x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform translate-x-full" x-transition:enter-end="opacity-100 transform translate-x-0"
             x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 transform translate-x-0" x-transition:leave-end="opacity-0 transform translate-x-full"
             class="flex items-start gap-3 p-4 bg-white border-l-4 border-red-500 rounded-xl shadow-lg w-80">
            <div class="w-8 h-8 bg-red-100 text-red-500 rounded-full flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div class="flex-1">
                <h4 class="text-sm font-bold text-gray-900">Terjadi Kesalahan</h4>
                <p class="text-sm text-gray-600 mt-0.5" x-text="errorMessage"></p>
            </div>
            <button @click="showError = false" class="text-gray-400 hover:text-gray-600">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
    </div>
</body>
</html>
