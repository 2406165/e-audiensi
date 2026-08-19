<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cara Kerja & Panduan - E-Audiensi DPRD Kabupaten Garut</title>
    <link rel="icon" href="{{ asset('images/Logo_DPRD_Kabupaten_Garut.png') }}" type="image/png">
    <meta name="description" content="Panduan lengkap alur pengajuan audiensi dan pelacakan status disposisi surat di Sistem Informasi E-Audiensi DPRD Kabupaten Garut.">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="font-['Inter'] text-gray-800 antialiased bg-slate-50 flex flex-col min-h-screen selection:bg-[#173A87] selection:text-white">

    {{-- ================================================================ --}}
    {{-- NAVBAR: Serasi dengan Halaman Welcome --}}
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
                    <a href="{{ url('/') }}" class="text-sm font-semibold text-gray-600 hover:text-[#173A87] hover:bg-gray-100 px-4 py-2 rounded-xl transition-all">Beranda</a>
                    <a href="{{ route('cara-kerja') }}" class="text-sm font-bold text-[#173A87] px-4 py-2 rounded-xl bg-blue-50/60">Cara Kerja</a>
                    
                    <div class="h-5 w-[1px] bg-gray-200 mx-3"></div>

                    @auth
                        <a href="{{ url('/dashboard') }}" class="inline-flex items-center justify-center px-5 py-2.5 text-sm font-bold rounded-xl text-white bg-[#173A87] hover:bg-[#133070] transition-all transform hover:-translate-y-0.5">Dasbor</a>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-bold text-gray-600 hover:text-[#173A87] px-4 py-2 transition-colors">Masuk</a>
                        <a href="{{ route('register') }}" class="inline-flex items-center justify-center px-5 py-2.5 text-sm font-bold rounded-xl text-white bg-amber-500 hover:bg-amber-600 shadow-md transition-all transform hover:-translate-y-0.5">Daftar Sekarang</a>
                    @endauth
                </nav>

                <button @click="mobileMenuOpen = !mobileMenuOpen" class="flex md:hidden items-center justify-center p-2 rounded-xl text-gray-600 hover:text-[#173A87] hover:bg-gray-100 focus:outline-none transition-all">
                    <svg x-show="!mobileMenuOpen" class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" /></svg>
                    <svg x-show="mobileMenuOpen" style="display: none;" class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>
        </div>

        <div x-show="mobileMenuOpen" style="display: none;" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" class="md:hidden bg-white shadow-xl absolute top-full w-full border-t border-gray-100 left-0">
            <div class="px-4 pt-3 pb-6 space-y-2">
                <a href="{{ url('/') }}" class="block px-4 py-3 rounded-xl font-semibold text-gray-700 hover:bg-gray-50">Beranda</a>
                <a href="{{ route('cara-kerja') }}" class="block px-4 py-3 rounded-xl font-bold text-[#173A87] bg-blue-50">Cara Kerja</a>
                <div class="border-t border-gray-100 my-2 pt-2"></div>
                @auth
                    <a href="{{ url('/dashboard') }}" class="block w-full text-center py-3 rounded-xl font-bold text-white bg-[#173A87]">Dasbor Saya</a>
                @else
                    <a href="{{ route('login') }}" class="block w-full text-center py-3 rounded-xl font-bold text-gray-700 hover:bg-gray-50 border border-gray-200 mb-2">Masuk</a>
                    <a href="{{ route('register') }}" class="block w-full text-center py-3 rounded-xl font-bold text-white bg-amber-500">Daftar Sekarang</a>
                @endauth
            </div>
        </div>
    </header>

    {{-- ================================================================ --}}
    {{-- HERO SECTION PANDUAN --}}
    {{-- ================================================================ --}}
    <main class="pt-20">
        <section class="bg-gradient-to-br from-[#173A87] via-[#133070] to-[#0f275c] text-white relative overflow-hidden rounded-b-[3rem] lg:rounded-b-[5rem]">
            <div class="absolute inset-0 pointer-events-none opacity-20">
                <div class="absolute -top-20 -right-20 w-96 h-96 rounded-full bg-blue-400 blur-3xl"></div>
                <div class="absolute bottom-0 left-0 w-80 h-80 rounded-full bg-amber-400 blur-3xl"></div>
            </div>
            
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-24 text-center relative z-10 space-y-6">
                <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/10 border border-white/20 text-amber-400 text-xs font-bold tracking-wide shadow-sm">
                    Alur Pelayanan Publik Digital
                </div>
                <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight leading-tight">
                    Panduan & Cara Kerja <span class="text-amber-400">E-Audiensi</span>
                </h1>
                <p class="text-sm sm:text-lg text-blue-100 max-w-2xl mx-auto leading-relaxed font-medium">
                    Pelajari langkah mudah mengajukan permohonan aspirasi resmi serta memahami alur verifikasi internal pada Sekretariat DPRD Kabupaten Garut.
                </p>
            </div>
        </section>

        {{-- ================================================================ --}}
        {{-- STATS BAR (FLOATING CARDS) --}}
        {{-- ================================================================ --}}
        <section class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8 sm:-mt-12 relative z-20">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3 sm:gap-6">
                <!-- Stat 1 -->
                <div class="bg-white rounded-2xl border border-gray-100 p-3 sm:p-5 shadow-xl shadow-blue-900/5 text-center flex flex-col justify-center transform hover:-translate-y-1 transition-transform duration-300 group">
                    <div class="text-xl sm:text-3xl font-black text-[#173A87] mb-1 group-hover:scale-110 transition-transform">24/7</div>
                    <div class="text-[9px] sm:text-xs font-bold text-gray-500 uppercase tracking-widest">Akses Online</div>
                </div>
                <!-- Stat 2 -->
                <div class="bg-white rounded-2xl border border-gray-100 p-3 sm:p-5 shadow-xl shadow-blue-900/5 text-center flex flex-col justify-center transform hover:-translate-y-1 transition-transform duration-300 group">
                    <div class="text-xl sm:text-3xl font-black text-amber-500 mb-1 group-hover:scale-110 transition-transform">6</div>
                    <div class="text-[9px] sm:text-xs font-bold text-gray-500 uppercase tracking-widest">Tahap Validasi</div>
                </div>
                <!-- Stat 3 -->
                <div class="bg-white rounded-2xl border border-gray-100 p-3 sm:p-5 shadow-xl shadow-blue-900/5 text-center flex flex-col justify-center transform hover:-translate-y-1 transition-transform duration-300 group">
                    <div class="text-xl sm:text-3xl font-black text-emerald-500 mb-1 group-hover:scale-110 transition-transform">100%</div>
                    <div class="text-[9px] sm:text-xs font-bold text-gray-500 uppercase tracking-widest">Transparan</div>
                </div>
                <!-- Stat 4 -->
                <div class="bg-white rounded-2xl border border-gray-100 p-3 sm:p-5 shadow-xl shadow-blue-900/5 text-center flex flex-col justify-center transform hover:-translate-y-1 transition-transform duration-300 group">
                    <div class="text-xl sm:text-3xl font-black text-[#173A87] mb-1 group-hover:scale-110 transition-transform">1x24</div>
                    <div class="text-[9px] sm:text-xs font-bold text-gray-500 uppercase tracking-widest">Jam Respons</div>
                </div>
            </div>
        </section>

        {{-- ================================================================ --}}
        {{-- SECTION 1: 5 LANGKAH PEMOHON (USER-FRIENDLY TIMELINE) --}}
        {{-- ================================================================ --}}
        <section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-24">
            <div class="text-center mb-16 space-y-2">
                <h2 class="text-2xl font-extrabold text-gray-900 tracking-tight">5 Langkah Mudah Bagi Masyarakat</h2>
                <p class="text-sm text-gray-500 max-w-md mx-auto">Prosedur sederhana penyampaian aspirasi mulai dari pembuatan akun hingga hasil putusan.</p>
                <div class="h-1 w-12 bg-[#173A87] mx-auto rounded-full mt-3"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
                
                <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm hover:shadow-md transition-shadow relative overflow-hidden group">
                    <div class="absolute top-0 left-0 w-full h-1.5 bg-amber-500"></div>
                    <span class="text-4xl font-extrabold text-amber-500/20 absolute right-4 top-4 group-hover:scale-110 transition-transform">01</span>
                    <div class="space-y-3">
                        <div class="w-10 h-10 rounded-xl bg-amber-50 flex items-center justify-center text-amber-600 font-bold text-sm">1</div>
                        <h3 class="text-base font-bold text-gray-900">Registrasi Akun</h3>
                        <p class="text-xs text-gray-500 leading-relaxed">
                            Pemohon mendaftarkan data diri secara resmi dengan memasukkan <strong class="text-gray-700">NIK 16 digit</strong> yang valid sesuai KTP serta email aktif ke dalam sistem.
                        </p>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm hover:shadow-md transition-shadow relative overflow-hidden group">
                    <div class="absolute top-0 left-0 w-full h-1.5 bg-[#173A87]"></div>
                    <span class="text-4xl font-extrabold text-blue-900/10 absolute right-4 top-4 group-hover:scale-110 transition-transform">02</span>
                    <div class="space-y-3">
                        <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center text-[#173A87] font-bold text-sm">2</div>
                        <h3 class="text-base font-bold text-gray-900">Masuk ke Dasbor</h3>
                        <p class="text-xs text-gray-500 leading-relaxed">
                            Lakukan otentikasi log masuk dengan akun terdaftar untuk mengakses ruang kendali utama, pembuatan formulir, dan pelacakan arsip digital.
                        </p>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm hover:shadow-md transition-shadow relative overflow-hidden group">
                    <div class="absolute top-0 left-0 w-full h-1.5 bg-[#173A87]"></div>
                    <span class="text-4xl font-extrabold text-blue-900/10 absolute right-4 top-4 group-hover:scale-110 transition-transform">03</span>
                    <div class="space-y-3">
                        <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center text-[#173A87] font-bold text-sm">3</div>
                        <h3 class="text-base font-bold text-gray-900">Unggah Surat PDF</h3>
                        <p class="text-xs text-gray-500 leading-relaxed">
                            Isi formulir perihal audiensi atau aksi masyarakat secara jelas, lalu wajib lampirkan berkas permohonan resmi dalam <strong class="text-gray-700">format PDF (maksimal 5MB)</strong>.
                        </p>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm hover:shadow-md transition-shadow relative overflow-hidden group">
                    <div class="absolute top-0 left-0 w-full h-1.5 bg-[#173A87]"></div>
                    <span class="text-4xl font-extrabold text-blue-900/10 absolute right-4 top-4 group-hover:scale-110 transition-transform">04</span>
                    <div class="space-y-3">
                        <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center text-[#173A87] font-bold text-sm">4</div>
                        <h3 class="text-base font-bold text-gray-900">Pantau Posisi Surat</h3>
                        <p class="text-xs text-gray-500 leading-relaxed">
                            Gunakan menu <strong class="text-gray-700">"Riwayat & Lacak Status"</strong> untuk memantau pergerakan berkas yang sedang berjalan secara berjenjang di lingkup internal dewan.
                        </p>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm hover:shadow-md transition-shadow relative overflow-hidden group">
                    <div class="absolute top-0 left-0 w-full h-1.5 bg-emerald-500"></div>
                    <span class="text-4xl font-extrabold text-emerald-500/20 absolute right-4 top-4 group-hover:scale-110 transition-transform">05</span>
                    <div class="space-y-3">
                        <div class="w-10 h-10 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-600 font-bold text-sm">5</div>
                        <h3 class="text-base font-bold text-gray-900">Unduh Surat Balasan</h3>
                        <p class="text-xs text-gray-500 leading-relaxed">
                            Dapatkan dokumen keputusan final administrasi berupa <strong class="text-gray-700">Surat Penerimaan Audiensi</strong> atau <strong class="text-gray-700">Surat Penjadwalan Ulang</strong> resmi langsung dari sistem.
                        </p>
                    </div>
                </div>

            </div>
        </section>

        {{-- ================================================================ --}}
        {{-- SECTION 2: ALUR STATUS INTERNAL (7 TAHAPAN BIROKRASI DEWAN) --}}
        {{-- ================================================================ --}}
        <section class="bg-[#173A87] text-white py-16 sm:py-20 relative overflow-hidden">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                
                <div class="text-center mb-12 space-y-2">
                    <h2 class="text-2xl font-extrabold tracking-tight">Mekanisme Alur Tracking Disposisi Intern</h2>
                    <p class="text-xs text-blue-200">Perjalanan data surat melewati 6 jabatan operasional resmi berdasarkan diagram tata kerja dewan.</p>
                </div>

                @php
                $steps = [
                    ['num' => '1', 'title' => 'Pemohon', 'desc' => 'Upload Surat Permohonan (PDF)'],
                    ['num' => '2', 'title' => 'Tata Usaha (TU)', 'desc' => 'Verifikasi & Registrasi Masuk'],
                    ['num' => '3', 'title' => 'Pimpinan (Pim)', 'desc' => 'Telaah & Input Arahan Disposisi'],
                    ['num' => '4', 'title' => 'Tata Usaha (TU)', 'desc' => 'Distribusi Lembar Disposisi'],
                    ['num' => '5', 'title' => 'Sekwan', 'desc' => 'Penerusan Berkas Struktural'],
                    ['num' => '6', 'title' => 'Kabag Umum', 'desc' => 'Disposisi ke Sub-Bagian Teknis'],
                    ['num' => '7', 'title' => 'Notulen Komisi', 'desc' => 'Pengecekan Kalender Jadwal'],
                ];
                @endphp

                <!-- Desktop: Fit to Screen Timeline -->
                <div class="hidden md:flex items-start justify-between w-full pb-6 pt-4">
                    @foreach ($steps as $index => $step)
                    <div class="flex flex-col items-center flex-1 relative group px-1">
                        <!-- Connecting Line with Arrow -->
                        @if (!$loop->last)
                        <div class="absolute top-6 left-[50%] w-full h-[2px] bg-blue-400/30 z-0 group-hover:bg-blue-400/50 transition-colors"></div>
                        <div class="absolute top-6 left-[100%] -translate-x-1/2 -translate-y-1/2 text-blue-400 z-0">
                            <svg class="w-5 h-5 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"></path></svg>
                        </div>
                        @endif
                        
                        <div class="w-12 h-12 rounded-full bg-white/10 border-2 border-white/20 flex items-center justify-center text-amber-400 font-extrabold text-base group-hover:border-amber-400 group-hover:bg-white/20 group-hover:scale-110 transition-all duration-300 shadow-inner relative z-10">
                            {{ $step['num'] }}
                        </div>
                        <h4 class="text-sm font-bold text-white tracking-wide mt-3 text-center leading-tight">{{ $step['title'] }}</h4>
                        <p class="text-xs text-blue-200 font-medium mt-1 leading-tight text-center max-w-[140px]">{{ $step['desc'] }}</p>
                    </div>
                    @endforeach
                </div>

                <!-- Mobile: Vertical Timeline -->
                <div class="md:hidden relative pt-4 pb-2 px-2 mt-4">
                    <!-- Vertical Line -->
                    <div class="absolute left-[31px] top-10 bottom-10 w-[2px] bg-blue-400/30"></div>
                    
                    <div class="flex flex-col gap-6 relative z-10">
                        @foreach ($steps as $index => $step)
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 rounded-full bg-[#133070] border-2 border-amber-400 flex items-center justify-center text-amber-400 font-extrabold text-sm flex-shrink-0 shadow-lg mt-1 relative z-10">
                                {{ $step['num'] }}
                            </div>
                            <div class="flex-1 bg-white/10 border border-white/20 rounded-2xl p-4 shadow-sm backdrop-blur-sm relative before:absolute before:right-full before:top-[27px] before:w-4 before:h-[2px] before:bg-white/20">
                                <h4 class="text-sm font-bold text-white tracking-wide">{{ $step['title'] }}</h4>
                                <p class="text-[11px] text-blue-200 mt-1 leading-relaxed font-medium">{{ $step['desc'] }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

            </div>
        </section>

        {{-- ================================================================ --}}
        {{-- SECTION 3: FAQ / ACCORDION PANDUAN INTERAKTIF --}}
        {{-- ================================================================ --}}
        <section class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-24" x-data="{ openFaq: null }">
            <div class="text-center mb-12 space-y-2">
                <h2 class="text-2xl font-extrabold text-gray-900 tracking-tight">Pertanyaan yang Sering Diajukan</h2>
                <p class="text-sm text-gray-500">Informasi tambahan penting seputar validasi dan regulasi aturan sistem.</p>
                <div class="h-1 w-12 bg-[#173A87] mx-auto rounded-full mt-3"></div>
            </div>

            <div class="space-y-4">
                @php
                $faqs = [
                    ['q' => 'Apa saja dokumen yang wajib diunggah oleh Pemohon?', 'a' => 'Pemohon wajib mengunggah file dokumen berupa surat permohonan resmi berformat PDF dengan tanda tangan pihak penanggung jawab asli. Batas kapasitas dokumen maksimal adalah 5 Megabyte (5MB).'],
                    ['q' => 'Bagaimana jika usulan waktu jadwal audiensi saya mengalami bentrok?', 'a' => 'Jika Notulen Komisi mendeteksi adanya bentrok jadwal pada kalender dewan, sistem akan mengirimkan laporan berjenjang melalui Kabag Umum hingga Pimpinan. Selanjutnya, Pimpinan mengarahkan pembuatan Surat Penjadwalan Ulang resmi yang akan dikirimkan langsung ke akun Pemohon Anda.'],
                    ['q' => 'Apakah pelacakan status tracking disposisi bersifat valid?', 'a' => 'Ya, 100% valid. Setiap pergerakan surat dari meja Tata Usaha (TU), penelaahan Pimpinan, disposisi Sekwan, hingga pengecekan Komisi dicatat secara otomatis dalam log database sistem secara kronologis.'],
                    ['q' => 'Apakah instansi selain Aparatur ASN dewan diperkenankan menggunakan NIP?', 'a' => 'Tidak. Atribut identitas login berbasis NIP (Nomor Induk Pegawai 18 digit) hanya diperuntukkan bagi jajaran internal aparatur Sekretariat DPRD Garut (TU, Sekwan, Kabag, Komisi). Untuk masyarakat atau kelompok instansi luar wajib mendaftar menggunakan NIK.'],
                ];
                @endphp
                @foreach ($faqs as $idx => $faq)
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden hover:border-blue-200 transition-all duration-200">
                    <button @click="openFaq = openFaq === {{ $idx }} ? null : {{ $idx }}" 
                        class="w-full text-left flex items-center justify-between px-6 py-4.5 focus:outline-none group select-none py-4">
                        <span class="font-bold text-gray-800 text-xs sm:text-sm group-hover:text-[#173A87] transition-colors leading-tight">{{ $faq['q'] }}</span>
                        <svg :class="openFaq === {{ $idx }} ? 'rotate-180 text-[#173A87]' : 'text-gray-400'" class="w-4 h-4 flex-shrink-0 transition-transform duration-300 ml-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path></svg>
                    </button>
                    <div x-show="openFaq === {{ $idx }}" 
                         style="display: none;"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 transform scale-y-95"
                         x-transition:enter-end="opacity-100 transform scale-y-100"
                         class="px-6 pb-5 border-t border-gray-50 pt-3">
                        <p class="text-xs sm:text-sm text-gray-500 leading-relaxed font-medium">{{ $faq['a'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </section>

        {{-- ================================================================ --}}
        {{-- SECTION 4: BANNER CTA BAWAH --}}
        {{-- ================================================================ --}}
        <section class="bg-gradient-to-r from-[#173A87] to-[#0f275c] py-16 relative overflow-hidden text-white">
            <div class="absolute inset-0 opacity-10 pointer-events-none">
                <div class="absolute -top-10 -right-10 w-72 h-72 rounded-full bg-white blur-2xl"></div>
            </div>
            <div class="max-w-3xl mx-auto text-center px-4 space-y-6 relative z-10">
                <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Sudah Paham Mengenai Prosedur Sistem?</h2>
                <p class="text-blue-200 max-w-xl mx-auto text-xs sm:text-sm leading-relaxed font-medium">
                    Mulai sampaikan usulan aspirasi Anda secara tertib, aman, dan digital langsung ke Sekretariat DPRD Kabupaten Garut.
                </p>
                <div class="pt-2 flex flex-col sm:flex-row gap-3 justify-center">
                    @guest
                    <a href="{{ route('register') }}" class="inline-flex items-center justify-center px-6 py-3.5 rounded-xl font-bold text-[#173A87] bg-amber-500 hover:bg-amber-400 shadow-xl shadow-amber-500/20 transition-all text-xs sm:text-sm">
                        Mulai Registrasi Pemohon
                    </a>
                    @else
                    <a href="{{ url('/dashboard') }}" class="inline-flex items-center justify-center px-6 py-3.5 rounded-xl font-bold text-[#173A87] bg-amber-500 hover:bg-amber-400 shadow-xl shadow-amber-500/20 transition-all text-xs sm:text-sm">
                        Masuk ke Dasbor Saya
                    </a>
                    @endguest
                </div>
            </div>
        </section>
    </main>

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