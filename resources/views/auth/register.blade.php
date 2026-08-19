@extends('layouts.guest')
@section('title', 'Daftar Akun - E-Audiensi DPRD Garut')

@section('content')
<div class="flex w-full min-h-screen font-sans bg-gray-50"
     x-data="{
         showTermsModal: false,
         isLoading: false,
         showPassword: false,
         showConfirmPassword: false,
         termsAccepted: false,
         hasReadTerms: false
     }">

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
                Langkah pertama menuju kemudahan layanan publik. Daftar sekarang untuk mengakses seluruh fitur layanan E-Audiensi.
            </p>

            {{-- Badges --}}
            <div class="flex items-center gap-4 text-sm font-medium">
                <span class="px-4 py-1.5 rounded-full bg-white/10 text-white border border-white/20 backdrop-blur-sm">
                    Aman & Terenkripsi
                </span>
                <span class="px-4 py-1.5 rounded-full bg-white/10 text-white border border-white/20 backdrop-blur-sm">
                    Verifikasi Instan
                </span>
            </div>
        </div>
    </div>

    {{-- ================================================================ --}}
    {{-- KANAN: Form Registrasi Card --}}
    {{-- ================================================================ --}}
    <div class="w-full lg:w-1/2 flex items-center justify-center p-6 sm:p-12">
        <div class="w-full max-w-md bg-white rounded-[2rem] shadow-[0_8px_30px_rgb(0,0,0,0.04)] p-8 sm:p-10 border border-gray-100">

            {{-- Mobile Logo --}}
            <div class="lg:hidden flex justify-center mb-6">
                <img src="{{ asset('images/Logo_DPRD_Kabupaten_Garut.png') }}" alt="Logo DPRD" class="w-20 h-20 object-contain drop-shadow-md">
            </div>

            {{-- Header Form --}}
            <div class="mb-8">
                <h2 class="text-2xl font-bold text-gray-900 tracking-tight">Buat Akun Baru!!</h2>
                <p class="text-sm text-gray-500 mt-2">
                    Lengkapi data diri Anda di bawah ini.
                </p>
            </div>

            {{-- Error Global --}}
            @if ($errors->any())
                <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-100">
                    <p class="text-sm font-bold text-red-800 mb-1">Terdapat kesalahan:</p>
                    <ul class="text-sm text-red-600 list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Flash Message Error --}}
            @if(session('error'))
                <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-100 flex items-start gap-3">
                    <svg class="w-5 h-5 text-red-600 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <p class="text-sm text-red-600 font-medium">{{ session('error') }}</p>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}"
                  @submit="isLoading = true"
                  class="space-y-4">
                @csrf

                {{-- NIK --}}
                <div>
                    <label for="nik" class="block text-sm font-semibold text-gray-800 mb-1.5">
                        NIK <span class="font-normal text-gray-400">(Nomor Induk Kependudukan)</span>
                    </label>
                    <input id="nik" name="nik" type="text" inputmode="numeric" pattern="[0-9]{16}"
                        maxlength="16" value="{{ old('nik') }}" required
                        class="block w-full rounded-xl border-gray-200 bg-gray-50 text-gray-900 text-sm px-4 py-3 transition-all duration-200
                        {{ $errors->has('nik')
                            ? 'border-red-300 focus:ring-4 focus:ring-red-500/20 focus:border-red-500'
                            : 'focus:bg-white focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500' }}"
                        placeholder="16 digit angka">
                </div>

                {{-- Nama Lengkap --}}
                <div>
                    <label for="name" class="block text-sm font-semibold text-gray-800 mb-1.5">Nama Sesuai KTP</label>
                    <input id="name" name="name" type="text" autocomplete="name" required
                        value="{{ old('name') }}"
                        class="block w-full rounded-xl border-gray-200 bg-gray-50 text-gray-900 text-sm px-4 py-3 transition-all duration-200
                        {{ $errors->has('name')
                            ? 'border-red-300 focus:ring-4 focus:ring-red-500/20 focus:border-red-500'
                            : 'focus:bg-white focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500' }}"
                        placeholder="Masukkan nama lengkap">
                </div>

                {{-- Alamat Email --}}
                <div>
                    <label for="email" class="block text-sm font-semibold text-gray-800 mb-1.5">Email Aktif</label>
                    <input id="email" name="email" type="email" autocomplete="email" required
                        value="{{ old('email') }}"
                        class="block w-full rounded-xl border-gray-200 bg-gray-50 text-gray-900 text-sm px-4 py-3 transition-all duration-200
                        {{ $errors->has('email')
                            ? 'border-red-300 focus:ring-4 focus:ring-red-500/20 focus:border-red-500'
                            : 'focus:bg-white focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500' }}"
                        placeholder="contoh@email.com">
                </div>

                {{-- Kata Sandi & Konfirmasi (Grid) --}}
                <div class="grid grid-cols-2 gap-4">
                    {{-- Kata Sandi --}}
                    <div>
                        <label for="password" class="block text-sm font-semibold text-gray-800 mb-1.5">Kata Sandi</label>
                        <div class="relative">
                            <input id="password" name="password" :type="showPassword ? 'text' : 'password'" required
                                class="block w-full rounded-xl border-gray-200 bg-gray-50 text-gray-900 text-sm px-4 py-3 pr-10 transition-all duration-200
                                {{ $errors->has('password')
                                    ? 'border-red-300 focus:ring-4 focus:ring-red-500/20 focus:border-red-500'
                                    : 'focus:bg-white focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500' }}"
                                placeholder="Min. 8 kar">
                            <button type="button" @click="showPassword = !showPassword" tabindex="-1"
                                class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600 focus:outline-none">
                                <svg x-show="!showPassword" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                <svg x-show="showPassword" style="display:none;" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                            </button>
                        </div>
                    </div>
                    
                    {{-- Ulangi Sandi --}}
                    <div>
                        <label for="password_confirmation" class="block text-sm font-semibold text-gray-800 mb-1.5">Ulangi Sandi</label>
                        <div class="relative">
                            <input id="password_confirmation" name="password_confirmation" :type="showConfirmPassword ? 'text' : 'password'" required
                                class="block w-full rounded-xl border-gray-200 bg-gray-50 text-gray-900 text-sm px-4 py-3 pr-10 transition-all duration-200 focus:bg-white focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500"
                                placeholder="Min. 8 kar">
                            <button type="button" @click="showConfirmPassword = !showConfirmPassword" tabindex="-1"
                                class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600 focus:outline-none">
                                <svg x-show="!showConfirmPassword" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                <svg x-show="showConfirmPassword" style="display:none;" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Checkbox Persetujuan --}}
                <div class="flex items-start gap-3 pt-3">
                    <input id="terms" name="terms" type="checkbox" required
                        :checked="termsAccepted"
                        @click="if (!hasReadTerms) { 
                            $event.preventDefault(); 
                            showTermsModal = true; 
                        } else { 
                            termsAccepted = $event.target.checked; 
                        }"
                        class="mt-1 h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded cursor-pointer">
                    <label for="terms" class="text-xs text-gray-500 leading-relaxed select-none">
                        Saya menyetujui 
                        <button type="button" @click="showTermsModal = true"
                            class="font-bold text-blue-600 hover:text-blue-800 underline underline-offset-2 transition-colors focus:outline-none">
                            Syarat & Ketentuan
                        </button>
                        penggunaan portal ini.
                    </label>
                </div>

                {{-- Tombol Submit --}}
                <div class="pt-4">
                    <button type="submit"
                        :disabled="isLoading"
                        class="w-full flex items-center justify-center py-3.5 px-6 rounded-xl text-sm font-bold text-white bg-[#2563EB] hover:bg-[#1D4ED8] focus:outline-none focus:ring-4 focus:ring-blue-500/30 transition-all duration-200 disabled:opacity-70 disabled:cursor-not-allowed shadow-md shadow-blue-500/20">
                        <span x-show="!isLoading">Daftar Akun Sekarang</span>
                        <span x-show="isLoading" style="display:none;" class="flex items-center gap-2">
                            <svg class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            Mendaftarkan...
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
                        <span class="bg-white px-4 text-gray-400 font-medium">Atau daftar instan dengan</span>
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

            {{-- Link Login --}}
            <p class="text-center text-sm text-gray-500 mt-8">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="font-bold text-blue-600 hover:text-blue-800 transition-colors">
                    Masuk di sini
                </a>
            </p>
        </div>
    </div>

    {{-- ================================================================ --}}
    {{-- MODAL: Syarat dan Ketentuan --}}
    {{-- ================================================================ --}}
    <div
        x-show="showTermsModal"
        style="display:none;"
        @keydown.escape.window="showTermsModal = false"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6"
        role="dialog" aria-modal="true">

        {{-- Latar Belakang Gelap (Backdrop) --}}
        <div
            x-show="showTermsModal"
            x-transition.opacity.duration.300ms
            @click="showTermsModal = false"
            class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm">
        </div>

        {{-- Kontainer Modal --}}
        <div
            x-show="showTermsModal"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-95 translate-y-4"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 scale-100 translate-y-0"
            x-transition:leave-end="opacity-0 scale-95 translate-y-4"
            @click.stop
            class="relative bg-gray-50 rounded-3xl shadow-2xl max-w-3xl w-full max-h-[90vh] sm:max-h-[85vh] flex flex-col z-10 overflow-hidden">

            {{-- Header Modal --}}
            <div class="flex items-center justify-between px-6 py-5 border-b border-gray-200 bg-white z-10">
                <h2 class="text-lg font-bold text-gray-900 tracking-tight">Syarat & Ketentuan Penggunaan</h2>
                <button type="button" @click="showTermsModal = false"
                    class="w-8 h-8 flex items-center justify-center rounded-full text-gray-400 hover:text-gray-700 hover:bg-gray-100 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            {{-- Konten Modal (Scrollable) --}}
            <div class="overflow-y-auto p-6 space-y-6">
                
                {{-- Intro --}}
                <div class="bg-blue-50/50 rounded-2xl p-5 border border-blue-100">
                    <p class="text-sm text-gray-700 leading-relaxed">
                        Selamat datang di Layanan <strong>E-Audiensi Dewan Perwakilan Rakyat Daerah (DPRD) Kabupaten Garut</strong>. Dengan mendaftar dan menggunakan sistem ini, Anda dinyatakan setuju untuk tunduk pada seluruh syarat dan ketentuan di bawah ini:
                    </p>
                </div>

                <div class="space-y-4">
                    {{-- Pasal 1 --}}
                    <div class="bg-white rounded-xl p-5 border border-gray-200 shadow-sm">
                        <h3 class="font-bold text-blue-900 mb-3 border-b border-gray-100 pb-2">Pasal 1: Ketentuan Umum</h3>
                        <ul class="list-disc list-outside ml-4 space-y-2 text-gray-600 text-sm leading-relaxed">
                            <li>E-Audiensi adalah fasilitas digital yang disediakan oleh Sekretariat DPRD Kabupaten Garut untuk memfasilitasi penyampaian aspirasi dan permohonan audiensi masyarakat secara tertulis dan terdokumentasi.</li>
                            <li>Pengguna Layanan (Pemohon) adalah Warga Negara Indonesia (WNI), kelompok masyarakat, atau instansi yang sah secara hukum.</li>
                        </ul>
                    </div>

                    {{-- Pasal 2 --}}
                    <div class="bg-white rounded-xl p-5 border border-gray-200 shadow-sm">
                        <h3 class="font-bold text-blue-900 mb-3 border-b border-gray-100 pb-2">Pasal 2: Hak dan Kewajiban Pemohon</h3>
                        <ul class="list-disc list-outside ml-4 space-y-2 text-gray-600 text-sm leading-relaxed">
                            <li>Pemohon wajib memberikan data identitas diri, kelompok, atau instansi yang sebenar-benarnya dan dapat dipertanggungjawabkan secara hukum.</li>
                            <li>Pemohon wajib menggunakan bahasa yang sopan, jelas, tidak provokatif, dan tidak mengandung unsur SARA (Suku, Agama, Ras, dan Antargolongan) dalam setiap pengajuan surat maupun deskripsi audiensi.</li>
                            <li>Pemohon wajib melampirkan dokumen persyaratan berupa surat permohonan resmi berformat PDF yang ditandatangani oleh pihak yang bertanggung jawab.</li>
                        </ul>
                    </div>

                    {{-- Pasal 3 --}}
                    <div class="bg-white rounded-xl p-5 border border-gray-200 shadow-sm">
                        <h3 class="font-bold text-blue-900 mb-3 border-b border-gray-100 pb-2">Pasal 3: Privasi dan Keamanan Data</h3>
                        <ul class="list-disc list-outside ml-4 space-y-2 text-gray-600 text-sm leading-relaxed">
                            <li>Seluruh data diri dan dokumen yang diunggah oleh Pemohon akan dijaga kerahasiaannya oleh Sekretariat DPRD Kabupaten Garut.</li>
                            <li>Data hanya akan digunakan untuk keperluan internal verifikasi, administrasi, dan pelaporan tindak lanjut audiensi masyarakat, sesuai dengan peraturan perundang-undangan mengenai Pelindungan Data Pribadi (PDP).</li>
                        </ul>
                    </div>

                    {{-- Pasal 4 --}}
                    <div class="bg-white rounded-xl p-5 border border-gray-200 shadow-sm">
                        <h3 class="font-bold text-blue-900 mb-3 border-b border-gray-100 pb-2">Pasal 4: Sanksi dan Penyalahgunaan</h3>
                        <ul class="list-disc list-outside ml-4 space-y-2 text-gray-600 text-sm leading-relaxed">
                            <li>Sekretariat DPRD berhak membatalkan sepihak, menolak, atau menghapus permohonan yang terbukti memalsukan identitas atau melanggar norma hukum dan kesusilaan.</li>
                            <li>Penyalahgunaan sistem ini untuk tindakan spamming, peretasan, atau penyebaran informasi palsu (hoaks) dapat dilaporkan dan diproses sesuai ketentuan hukum yang berlaku di Negara Kesatuan Republik Indonesia.</li>
                        </ul>
                    </div>

                    {{-- Pasal 5 --}}
                    <div class="bg-blue-50 rounded-xl p-5 border border-blue-100 shadow-sm">
                        <h3 class="font-bold text-blue-900 mb-3 border-b border-blue-200 pb-2">Pasal 5: Penutup</h3>
                        <p class="text-gray-700 text-sm leading-relaxed">
                            Syarat dan ketentuan ini dapat berubah sewaktu-waktu sesuai dengan kebijakan tata kelola administrasi di lingkungan DPRD Kabupaten Garut tanpa pemberitahuan khusus sebelumnya. Keputusan penerimaan dan penjadwalan audiensi adalah mutlak kewenangan Pimpinan DPRD dan Komisi terkait.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Footer Modal --}}
            <div class="px-6 py-5 border-t border-gray-200 bg-white z-10">
                <button type="button" @click="hasReadTerms = true; termsAccepted = true; showTermsModal = false"
                    class="w-full inline-flex justify-center items-center py-3.5 px-6 rounded-xl text-sm font-bold text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-500/30 transition-all shadow-md">
                    Saya Mengerti & Setuju
                </button>
            </div>
        </div>
    </div>
</div>
@endsection