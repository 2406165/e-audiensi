<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>E-Audiensi DPRD Kabupaten Garut - Portal Aspirasi Masyarakat</title>
    <link rel="icon" href="{{ asset('images/Logo_DPRD_Kabupaten_Garut.png') }}" type="image/png">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="font-['Inter'] text-gray-800 antialiased bg-slate-50 flex flex-col min-h-screen selection:bg-[#173A87] selection:text-white">

    {{-- ================================================================ --}}
    {{-- NAVBAR: Efek Transparan ke Solid saat di-Scroll --}}
    {{-- ================================================================ --}}
    <header x-data="{ scrolled: false, mobileMenuOpen: false }" 
            @scroll.window="scrolled = (window.pageYOffset > 20)" 
            :class="{ 'bg-white shadow-md py-3': scrolled, 'bg-transparent py-5': !scrolled }"
            class="fixed w-full top-0 z-50 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                
                <div class="flex-shrink-0">
                    <a href="{{ url('/') }}" class="flex items-center gap-3 group">
                        <div>
                            <img src="{{ asset('images/Logo_DPRD_Kabupaten_Garut.png') }}" alt="Logo DPRD" class="w-10 h-10 object-contain drop-shadow-sm group-hover:scale-105 transition-transform">
                        </div>
                        <div>
                            <span class="block text-lg font-extrabold text-[#173A87] tracking-tight leading-none">E-Audiensi</span>
                            <span class="block text-[10px] font-bold text-amber-600 tracking-widest uppercase mt-1">DPRD Kab. Garut</span>
                        </div>
                    </a>
                </div>

                <nav class="hidden md:flex items-center space-x-1">
                    <a href="{{ url('/') }}" class="text-sm font-bold text-[#173A87] px-4 py-2 rounded-xl bg-blue-50/60">Beranda</a>
                    <a href="{{ route('cara-kerja') }}" class="text-sm font-semibold text-gray-600 hover:text-[#173A87] hover:bg-gray-100 px-4 py-2 rounded-xl transition-all">Cara Kerja</a>
                    
                    <div class="h-5 w-[1px] bg-gray-200 mx-3"></div>

                    @auth
                        <a href="{{ url('/dashboard') }}" class="inline-flex items-center justify-center px-5 py-2.5 text-sm font-bold rounded-xl text-white bg-[#173A87] hover:bg-[#133070] shadow-md hover:shadow-lg transition-all transform hover:-translate-y-0.5">
                            Kembali ke Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-bold text-gray-600 hover:text-[#173A87] px-4 py-2 transition-colors">Masuk</a>
                        <a href="{{ route('register') }}" class="inline-flex items-center justify-center px-5 py-2.5 text-sm font-bold rounded-xl text-white bg-amber-500 hover:bg-amber-600 shadow-md hover:shadow-amber-500/20 transition-all transform hover:-translate-y-0.5">
                            Daftar Akun
                        </a>
                    @endauth
                </nav>

                <div class="flex items-center md:hidden">
                    <button @click="mobileMenuOpen = !mobileMenuOpen" type="button" 
                        class="inline-flex items-center justify-center p-2 rounded-xl text-gray-600 hover:text-[#173A87] hover:bg-gray-100 focus:outline-none transition-all">
                        <svg x-show="!mobileMenuOpen" class="block h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                        <svg x-show="mobileMenuOpen" style="display: none;" class="block h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <div x-show="mobileMenuOpen" 
             style="display: none;" 
             x-transition:enter="transition ease-out duration-200" 
             x-transition:enter-start="opacity-0 -translate-y-4" 
             x-transition:enter-end="opacity-100 translate-y-0" 
             x-transition:leave="transition ease-in duration-150" 
             x-transition:leave-start="opacity-100 translate-y-0" 
             x-transition:leave-end="opacity-0 -translate-y-4" 
             class="md:hidden bg-white shadow-xl absolute w-full border-t border-gray-100 left-0">
            <div class="px-4 pt-3 pb-6 space-y-2">
                <a href="{{ url('/') }}" class="block px-4 py-3 rounded-xl font-bold text-[#173A87] bg-blue-50">Beranda</a>
                <a href="{{ route('cara-kerja') }}" class="block px-4 py-3 rounded-xl font-semibold text-gray-700 hover:bg-gray-50">Cara Kerja</a>
                
                <div class="border-t border-gray-100 my-2 pt-2"></div>
                
                @auth
                    <a href="{{ url('/dashboard') }}" class="block w-full text-center py-3 rounded-xl font-bold text-white bg-[#173A87]">Dashboard Saya</a>
                @else
                    <a href="{{ route('login') }}" class="block w-full text-center py-3 rounded-xl font-bold text-gray-700 hover:bg-gray-50 border border-gray-200 mb-2">Masuk</a>
                    <a href="{{ route('register') }}" class="block w-full text-center py-3 rounded-xl font-bold text-white bg-amber-500">Daftar Akun Baru</a>
                @endauth
            </div>
        </div>
    </header>

    {{-- ================================================================ --}}
    {{-- HERO SECTION --}}
    {{-- ================================================================ --}}
    <main class="flex-grow pt-28 pb-20 lg:pt-36 lg:pb-32 overflow-hidden relative">
        <!-- Style untuk animasi float custom -->
        <style>
            @keyframes floatSlow {
                0%, 100% { transform: translateY(0px); }
                50% { transform: translateY(-15px); }
            }
            @keyframes floatFast {
                0%, 100% { transform: translateY(0px); }
                50% { transform: translateY(-20px); }
            }
            .animate-float-slow { animation: floatSlow 6s ease-in-out infinite; }
            .animate-float-fast { animation: floatFast 4s ease-in-out infinite; }
        </style>

        <!-- Background blobs -->
        <div class="absolute inset-0 z-0 overflow-hidden pointer-events-none">
            <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[800px] h-[600px] bg-gradient-to-br from-[#173A87]/10 to-transparent rounded-full blur-3xl"></div>
            <div class="absolute top-20 right-[-10%] w-[500px] h-[500px] rounded-full bg-amber-400/10 blur-3xl"></div>
            <div class="absolute bottom-0 left-[-10%] w-[400px] h-[400px] rounded-full bg-blue-400/5 blur-3xl"></div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
            
            <!-- Central Text & CTAs -->
            <div class="max-w-4xl mx-auto space-y-7">
                <div class="inline-flex items-center px-4 py-1.5 rounded-full bg-white text-[#173A87] text-xs font-bold tracking-wide border border-gray-200 shadow-sm mx-auto">
                    <span class="flex h-2 w-2 rounded-full bg-amber-500 mr-2 animate-pulse"></span>
                    Portal Aspirasi Resmi Sekretariat DPRD Kab. Garut
                </div>
                
                <h1 class="text-4xl sm:text-5xl md:text-6xl lg:text-[4rem] font-extrabold text-gray-900 tracking-tight leading-[1.15]">
                    Suara Anda, Pembangunan Garut:<br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#173A87] to-blue-500">Portal E-Audiensi</span>
                </h1>
                
                <p class="text-base sm:text-lg md:text-xl text-gray-600 max-w-2xl mx-auto leading-relaxed">
                    Sistem digital terpadu untuk pengajuan surat permohonan audiensi dan penyampaian aksi masyarakat secara transparan, terukur, dan real-time.
                </p>
                
                <div class="flex flex-col sm:flex-row gap-4 justify-center pt-6">
                    <a href="{{ route('register') }}" class="inline-flex items-center justify-center px-8 py-4 border border-transparent text-base font-bold rounded-2xl text-white bg-amber-500 hover:bg-amber-600 shadow-xl shadow-amber-500/25 transition-all transform hover:-translate-y-1 group">
                        Ajukan Audiensi Sekarang
                        <svg class="ml-2 w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </a>
                    <a href="{{ route('cara-kerja') }}" class="inline-flex items-center justify-center px-8 py-4 border border-gray-200 text-base font-bold rounded-2xl text-gray-700 bg-white hover:bg-gray-50 hover:border-gray-300 transition-all shadow-sm group">
                        Pelajari Alur Kerja
                    </a>
                </div>
            </div>

            <!-- Floating UI Cards Area (Desktop Only) -->
            <div class="relative mt-24 sm:mt-28 max-w-5xl mx-auto h-[450px] hidden md:block perspective-[2000px]">
                
                <!-- Main Center Card (Dashboard Mockup) -->
                <div class="absolute left-1/2 -translate-x-1/2 top-0 w-[650px] bg-white rounded-[2rem] shadow-[0_20px_60px_rgba(23,58,135,0.12)] border border-gray-100 overflow-hidden transform hover:-translate-y-3 transition-transform duration-500 z-20">
                    <div class="bg-slate-50 border-b border-gray-100 px-5 py-4 flex items-center gap-3">
                        <div class="flex gap-1.5">
                            <div class="w-3 h-3 rounded-full bg-red-400"></div>
                            <div class="w-3 h-3 rounded-full bg-amber-400"></div>
                            <div class="w-3 h-3 rounded-full bg-green-400"></div>
                        </div>
                        <div class="flex-grow flex justify-center">
                            <div class="bg-white px-4 py-1.5 rounded-lg text-[10px] font-mono text-gray-400 font-bold tracking-widest border border-gray-100 w-2/3 text-center shadow-sm">E-AUDIENSI / DASHBOARD PIMPINAN</div>
                        </div>
                    </div>
                    <div class="p-8">
                        <div class="flex items-center justify-between mb-8">
                            <div>
                                <h3 class="font-extrabold text-gray-900 text-xl tracking-tight">Statistik Pengajuan</h3>
                                <p class="text-xs text-gray-500 mt-1 font-medium">Periode Bulan Ini</p>
                            </div>
                            <span class="px-4 py-1.5 bg-green-50 text-green-700 font-bold text-xs rounded-full border border-green-100">+12% Aktif</span>
                        </div>
                        <div class="grid grid-cols-3 gap-6 mb-8">
                            <div class="bg-blue-50/50 p-5 rounded-2xl border border-blue-100/50 relative overflow-hidden group hover:bg-blue-50 transition-colors">
                                <div class="absolute right-0 top-0 opacity-10 transform translate-x-2 -translate-y-2 group-hover:scale-110 transition-transform">
                                    <svg class="w-16 h-16 text-[#173A87]" fill="currentColor" viewBox="0 0 20 20"><path d="M2 5a2 2 0 012-2h7a2 2 0 012 2v4a2 2 0 01-2 2H9l-3 3v-3H4a2 2 0 01-2-2V5z"></path></svg>
                                </div>
                                <div class="text-[#173A87] font-black text-3xl">45</div>
                                <div class="text-[10px] font-bold text-blue-600/80 uppercase mt-2 tracking-widest">Total Masuk</div>
                            </div>
                            <div class="bg-amber-50/50 p-5 rounded-2xl border border-amber-100/50 relative overflow-hidden group hover:bg-amber-50 transition-colors">
                                <div class="text-amber-600 font-black text-3xl">12</div>
                                <div class="text-[10px] font-bold text-amber-700/80 uppercase mt-2 tracking-widest">Diproses</div>
                            </div>
                            <div class="bg-emerald-50/50 p-5 rounded-2xl border border-emerald-100/50 relative overflow-hidden group hover:bg-emerald-50 transition-colors">
                                <div class="text-emerald-600 font-black text-3xl">28</div>
                                <div class="text-[10px] font-bold text-emerald-700/80 uppercase mt-2 tracking-widest">Selesai</div>
                            </div>
                        </div>
                        <div class="space-y-4">
                            <div class="flex items-center gap-4">
                                <div class="h-12 bg-gray-50 rounded-xl border border-gray-100 w-full relative overflow-hidden">
                                    <div class="absolute left-0 top-0 bottom-0 w-2/3 bg-gradient-to-r from-[#173A87] to-blue-500 opacity-20"></div>
                                </div>
                            </div>
                            <div class="flex items-center gap-4">
                                <div class="h-12 bg-gray-50 rounded-xl border border-gray-100 w-full relative overflow-hidden">
                                    <div class="absolute left-0 top-0 bottom-0 w-1/3 bg-gradient-to-r from-amber-500 to-yellow-400 opacity-20"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Left Floating Card (Notification/File) -->
                <div class="absolute left-[2%] top-24 z-10 animate-float-slow delay-100">
                    <div class="w-[300px] bg-white/90 backdrop-blur-lg rounded-2xl shadow-2xl border border-white/40 p-5 transform -rotate-6 hover:rotate-0 hover:scale-[1.03] transition-all duration-500">
                        <div class="flex items-center gap-4 mb-4">
                            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-amber-400 to-amber-500 flex items-center justify-center text-white shadow-lg shadow-amber-500/30">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            </div>
                            <div class="text-left">
                                <h4 class="text-sm font-extrabold text-gray-900">Dokumen Masuk</h4>
                                <p class="text-[11px] font-semibold text-gray-500 mt-0.5">Baru saja diunggah</p>
                            </div>
                        </div>
                        <div class="bg-gray-50/80 rounded-xl p-4 border border-gray-100/50">
                            <p class="text-xs text-gray-600 font-medium leading-relaxed italic">"Permohonan Audiensi terkait Perbaikan Infrastruktur Jalan Kedung..."</p>
                        </div>
                    </div>
                </div>

                <!-- Right Floating Card (Status Tracking) -->
                <div class="absolute right-[2%] top-16 z-30 animate-float-fast delay-300">
                    <div class="w-[300px] bg-white/90 backdrop-blur-lg rounded-2xl shadow-2xl border border-white/40 p-6 transform rotate-6 hover:rotate-0 hover:scale-[1.03] transition-all duration-500">
                        <h4 class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-5 text-left border-b border-gray-100 pb-2">Live Tracking</h4>
                        <div class="space-y-5 text-left">
                            <div class="flex items-start gap-4">
                                <div class="w-7 h-7 rounded-full bg-emerald-500 text-white flex items-center justify-center font-bold text-xs shrink-0 mt-0.5 shadow-md shadow-emerald-500/20">✓</div>
                                <div>
                                    <p class="text-sm font-bold text-gray-900">Registrasi Berhasil</p>
                                    <p class="text-[11px] font-semibold text-emerald-600 mt-1">2 jam yang lalu</p>
                                </div>
                            </div>
                            <div class="flex items-start gap-4">
                                <div class="w-7 h-7 rounded-full bg-[#173A87] text-white flex items-center justify-center font-bold text-xs shrink-0 mt-0.5 shadow-md shadow-blue-900/20">2</div>
                                <div>
                                    <p class="text-sm font-bold text-[#173A87]">Verifikasi Tata Usaha</p>
                                    <div class="flex items-center gap-2 mt-1.5">
                                        <span class="flex h-2 w-2 rounded-full bg-[#173A87] animate-pulse"></span>
                                        <p class="text-[11px] font-semibold text-[#173A87]/70">Sedang diproses staf...</p>
                                    </div>
                                </div>
                            </div>
                            <div class="flex items-start gap-4 opacity-40 grayscale filter transition-all hover:grayscale-0 hover:opacity-100">
                                <div class="w-7 h-7 rounded-full bg-gray-200 text-gray-400 flex items-center justify-center font-bold text-xs shrink-0 mt-0.5 border border-gray-300">3</div>
                                <div>
                                    <p class="text-sm font-bold text-gray-600">Disposisi Pimpinan</p>
                                    <p class="text-[11px] font-semibold text-gray-400 mt-1">Menunggu antrean</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Small Floating Badge (Bottom Left) -->
                <div class="absolute left-[15%] bottom-5 z-40 animate-float-slow delay-500">
                    <div class="bg-white/90 backdrop-blur-md px-6 py-4 rounded-2xl shadow-[0_10px_40px_rgba(0,0,0,0.1)] border border-white/50 flex items-center gap-4 transform -rotate-3 hover:rotate-0 transition-transform">
                        <span class="relative flex h-3 w-3">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-3 w-3 bg-emerald-500"></span>
                        </span>
                        <div class="text-left">
                            <span class="block text-sm font-extrabold text-gray-900">Sistem Online 24/7</span>
                            <span class="block text-[10px] font-bold text-gray-500 uppercase tracking-wider mt-0.5">SLA Respons 1x24 Jam</span>
                        </div>
                    </div>
                </div>

            </div>
            
            <!-- Mobile Fallback for UI Area -->
            <div class="md:hidden mt-16 w-full max-w-sm mx-auto">
                <div class="bg-white rounded-3xl shadow-2xl border border-gray-100 overflow-hidden transform hover:-translate-y-1 transition-transform relative">
                    <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-[#173A87] to-amber-500"></div>
                    <div class="bg-slate-50 border-b border-gray-100 px-5 py-4 flex items-center justify-between">
                        <div class="flex gap-1.5">
                            <div class="w-2.5 h-2.5 rounded-full bg-red-400"></div>
                            <div class="w-2.5 h-2.5 rounded-full bg-amber-400"></div>
                            <div class="w-2.5 h-2.5 rounded-full bg-green-400"></div>
                        </div>
                        <span class="text-[10px] font-mono text-gray-400 font-bold tracking-widest">LIVE TRACKING</span>
                    </div>
                    <div class="p-6 space-y-5 text-left">
                        <div class="flex items-start gap-4">
                            <div class="w-7 h-7 rounded-full bg-emerald-500 text-white flex items-center justify-center font-bold text-xs shrink-0 mt-0.5">✓</div>
                            <div>
                                <p class="text-sm font-bold text-gray-900">Registrasi Pemohon</p>
                                <p class="text-[10px] text-emerald-600 mt-1 font-semibold">Telah Diverifikasi</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="w-7 h-7 rounded-full bg-[#173A87] text-white flex items-center justify-center font-bold text-xs shrink-0 mt-0.5 shadow-md shadow-blue-900/20">2</div>
                            <div>
                                <p class="text-sm font-bold text-[#173A87]">Verifikasi Berkas Masuk</p>
                                <p class="text-[10px] text-[#173A87]/70 mt-1 font-semibold flex items-center gap-1.5">
                                    <span class="flex h-1.5 w-1.5 rounded-full bg-[#173A87] animate-pulse"></span>
                                    Sedang diproses staf TU...
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </main>

    {{-- ================================================================ --}}
    {{-- SECTION: NILAI UTAMA / KEUANGGULAN --}}
    {{-- ================================================================ --}}
    <section class="bg-white py-16 sm:py-24 border-y border-gray-100 relative z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="text-center max-w-3xl mx-auto mb-16 space-y-3">
                <h2 class="text-xs font-bold text-amber-600 uppercase tracking-widest">Kualitas Pelayanan</h2>
                <p class="text-2xl sm:text-3xl font-extrabold text-gray-900 tracking-tight">Prinsip Utama Tata Kelola E-Audiensi</p>
                <div class="h-1 w-16 bg-[#173A87] mx-auto rounded-full"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 sm:gap-12">
                <div class="p-6 bg-slate-50 rounded-2xl border border-gray-100 space-y-4 hover:shadow-md transition-shadow">
                    <div class="w-12 h-12 rounded-xl bg-blue-100 flex items-center justify-center text-[#173A87]">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900">Transparansi Penuh</h3>
                    <p class="text-sm text-gray-500 leading-relaxed">
                        Masyarakat pemohon dapat memantau pergerakan lembar disposisi secara *real-time* dari satu meja jabatan ke jabatan berikutnya tanpa blind-spot.
                    </p>
                </div>

                <div class="p-6 bg-slate-50 rounded-2xl border border-gray-100 space-y-4 hover:shadow-md transition-shadow">
                    <div class="w-12 h-12 rounded-xl bg-amber-100 flex items-center justify-center text-amber-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900">Bebas Antrean Fisik</h3>
                    <p class="text-sm text-gray-500 leading-relaxed">
                        Proses administrasi pengajuan surat resmi kini terdigitalisasi penuh. Cukup unggah dokumen berformat PDF langsung dari rumah Anda.
                    </p>
                </div>

                <div class="p-6 bg-slate-50 rounded-2xl border border-gray-100 space-y-4 hover:shadow-md transition-shadow">
                    <div class="w-12 h-12 rounded-xl bg-emerald-100 flex items-center justify-center text-emerald-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900">Alur Birokrasi Terstruktur</h3>
                    <p class="text-sm text-gray-500 leading-relaxed">
                        Sistem terintegrasi secara runtut melibatkan 6 peran penting: Pemohon, TU, Pimpinan, Sekwan, Kabag Umum, hingga Notulen Komisi DPRD.
                    </p>
                </div>
            </div>

        </div>
    </section>

    {{-- ================================================================ --}}
    {{-- ACTION BANNER BOTTOM --}}
    {{-- ================================================================ --}}
    <section class="bg-gradient-to-r from-[#173A87] to-[#0f275c] text-white py-16 relative overflow-hidden z-10">
        <div class="absolute inset-0 opacity-10 pointer-events-none">
            <div class="absolute -bottom-10 -left-10 w-80 h-80 rounded-full bg-white blur-2xl"></div>
        </div>
        
        <div class="max-w-4xl mx-auto text-center px-4 space-y-6 relative z-10">
            <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight">
                Mari Wujudkan Transparansi Demokrasi Digital Bersama
            </h2>
            <p class="text-blue-100 max-w-xl mx-auto text-sm sm:text-base leading-relaxed">
                Buat akun pemohon Anda sekarang untuk mulai mengirimkan surat pengajuan aspirasi resmi ke Sekretariat DPRD Kabupaten Garut.
            </p>
            <div class="pt-2">
                <a href="{{ route('register') }}" class="inline-flex items-center justify-center px-8 py-3.5 border border-transparent text-sm font-bold rounded-xl text-[#173A87] bg-amber-500 hover:bg-amber-400 shadow-xl shadow-amber-500/30 transition-all transform hover:-translate-y-0.5">
                    Daftar Akun Sekarang
                </a>
            </div>
        </div>
    </section>

    {{-- ================================================================ --}}
    {{-- FOOTER --}}
    {{-- ================================================================ --}}
    <footer class="bg-white py-8 border-t border-gray-100 mt-auto relative z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row justify-between items-center gap-4 text-center md:text-left">
            <div class="flex items-center gap-3 justify-center md:justify-start">
                <img src="{{ asset('images/Logo_DPRD_Kabupaten_Garut.png') }}" alt="Logo Garut" class="w-6 h-6 object-contain">
                <p class="text-xs text-gray-500 font-medium">
                    &copy; {{ date('Y') }} Sekretariat DPRD Kabupaten Garut. Hak Cipta Dilindungi Undang-Undang.
                </p>
            </div>
            <div class="flex items-center gap-5 text-xs font-semibold text-gray-500">
                <a href="{{ url('/') }}" class="hover:text-[#173A87] transition-colors">Beranda</a>
                <a href="{{ route('cara-kerja') }}" class="hover:text-[#173A87] transition-colors">Cara Kerja</a>
                <a href="{{ route('login') }}" class="hover:text-[#173A87] transition-colors">Masuk Portal</a>
            </div>
        </div>
    </footer>

</body>
</html>