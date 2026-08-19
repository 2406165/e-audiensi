@extends('layouts.pemohon')
@section('title', 'Profil Saya')

@section('content')
<div class="space-y-6 pb-10 max-w-4xl mx-auto">
    
    <!-- Header -->
    <div>
        <h1 class="text-2xl font-bold text-gray-900 tracking-tight">Pengaturan Profil</h1>
        <p class="text-sm text-gray-500 mt-1">Kelola informasi pribadi dan keamanan akun Anda.</p>
    </div>



    <div class="bg-white/80 backdrop-blur-xl rounded-3xl border border-gray-100 overflow-hidden shadow-[0_8px_30px_rgb(0,0,0,0.04)]"
         x-data="{
            originalName: '{{ addslashes($user->name) }}',
            originalNik: '{{ addslashes($maskedNik) }}',
            currentName: '{{ old('name', addslashes($user->name)) }}',
            currentNik: '{{ old('nik', addslashes($maskedNik)) }}',
            showPasswordModal: {{ $errors->has('current_password') ? 'true' : 'false' }},
            showRevealModal: false,
            revealPassword: '',
            isNikRevealed: false,
            revealError: '',
            photoPreview: null,
            
            updatePhotoPreview(event) {
                const file = event.target.files[0];
                if (file) {
                    this.photoPreview = URL.createObjectURL(file);
                } else {
                    this.photoPreview = null;
                }
            },
            
            handleFormSubmit(e) {
                // Periksa apakah NIK berubah
                if (this.currentNik !== this.originalNik && !this.currentNik.includes('*')) {
                    @if(!$user->google_id)
                        if (!this.showPasswordModal) {
                            e.preventDefault();
                            this.showPasswordModal = true;
                        }
                    @endif
                }
            },

            async revealNik() {
                this.revealError = '';
                
                @if($user->google_id && empty($user->password))
                    // Langsung panggil tanpa password jika Google SSO tanpa password diset
                    const response = await fetch('{{ route('pemohon.profile.reveal-nik') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content
                        }
                    });
                    const data = await response.json();
                    if(data.nik) {
                        this.currentNik = data.nik;
                        this.isNikRevealed = true;
                    }
                    return;
                @endif
                
                try {
                    const response = await fetch('{{ route('pemohon.profile.reveal-nik') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content
                        },
                        body: JSON.stringify({ password: this.revealPassword })
                    });
                    
                    const data = await response.json();
                    
                    if (response.ok && data.nik) {
                        this.currentNik = data.nik;
                        this.isNikRevealed = true;
                        this.showRevealModal = false;
                        this.revealPassword = '';
                        window.dispatchEvent(new CustomEvent('notify-success', { detail: 'NIK berhasil ditampilkan.' }));
                    } else {
                        this.revealError = data.error || 'Terjadi kesalahan.';
                        window.dispatchEvent(new CustomEvent('notify-error', { detail: this.revealError }));
                    }
                } catch(err) {
                    this.revealError = 'Gagal menghubungi server.';
                    window.dispatchEvent(new CustomEvent('notify-error', { detail: this.revealError }));
                }
            }
         }">
        <form id="profileForm" action="{{ route('pemohon.profile.update') }}" method="POST" enctype="multipart/form-data" @submit="handleFormSubmit">
            @csrf
            
            <div class="p-5 sm:p-8 space-y-8">
                <!-- Bagian Foto Profil -->
                <div>
                    <h3 class="text-base font-extrabold text-gray-900 mb-4 tracking-tight">Foto Profil</h3>
                    <div class="flex flex-col sm:flex-row items-center sm:items-start gap-4 sm:gap-6">
                        <div class="relative group">
                            <template x-if="photoPreview">
                                <img :src="photoPreview" class="w-24 h-24 sm:w-28 sm:h-28 rounded-3xl object-cover border-4 border-white shadow-lg shadow-blue-900/5">
                            </template>
                            <template x-if="!photoPreview">
                                <div>
                                    @if($user->photo)
                                        <img src="{{ Storage::url($user->photo) }}" alt="{{ $user->name }}" class="w-24 h-24 sm:w-28 sm:h-28 rounded-3xl object-cover border-4 border-white shadow-lg shadow-blue-900/5">
                                    @else
                                        <div class="w-24 h-24 sm:w-28 sm:h-28 rounded-3xl bg-gradient-to-br from-blue-500 to-[#0052cc] text-white flex items-center justify-center text-4xl font-extrabold border-4 border-white shadow-lg shadow-blue-900/5">
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        </div>
                                    @endif
                                </div>
                            </template>
                        </div>
                        
                        <div class="flex-1 text-center sm:text-left">
                            <label class="block text-sm font-extrabold text-gray-700 mb-2">Unggah Foto Baru</label>
                            <input type="file" name="photo" accept="image/*" @change="updatePhotoPreview" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-bold file:bg-[#0052cc] file:text-white hover:file:bg-blue-800 transition-all focus:outline-none file:shadow-md file:cursor-pointer mx-auto sm:mx-0 max-w-[250px] sm:max-w-full">
                            <p class="text-xs text-gray-400 mt-2 font-medium">Format: JPG, PNG. Maksimal 2MB.</p>
                            @error('photo') <p class="text-xs text-red-500 mt-1 font-bold">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                <hr class="border-gray-100/60">

                <!-- Bagian Informasi Pribadi -->
                <div>
                    <h3 class="text-base font-extrabold text-gray-900 mb-4 tracking-tight">Informasi Pribadi</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 sm:gap-6">
                        <!-- NIK -->
                        <div class="md:col-span-2">
                            <label class="block text-sm font-extrabold text-gray-700 mb-1.5">Nomor Induk Kependudukan (NIK)</label>
                            <div class="relative">
                                <input type="text" name="nik" x-model="currentNik" :readonly="!isNikRevealed && currentNik.includes('*')" class="block w-full rounded-2xl border-gray-200 bg-gray-50/50 shadow-sm focus:border-[#0052cc] focus:bg-white focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all px-4 py-3 pr-12 text-sm font-medium" placeholder="Masukkan 16 digit NIK">
                                
                                <button type="button" x-show="!isNikRevealed && currentNik.includes('*')" style="display: none;"
                                        @click="@if($user->google_id && empty($user->password)) revealNik() @else showRevealModal = true @endif" 
                                        class="absolute inset-y-0 right-0 px-3 flex items-center text-[#0052cc] hover:text-blue-800 focus:outline-none transition-colors" title="Lihat NIK Lengkap">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                </button>
                            </div>
                            @error('nik') <p class="text-xs text-red-500 mt-1.5 font-bold">{{ $message }}</p> @enderror
                            <p class="text-[11px] font-medium text-gray-400 mt-1.5" x-show="!isNikRevealed && currentNik.includes('*')" style="display: none;">Klik ikon mata untuk melihat atau mengedit NIK (Memerlukan Kata Sandi).</p>
                        </div>

                        <!-- Nama Lengkap -->
                        <div>
                            <label class="block text-sm font-extrabold text-gray-700 mb-1.5">Nama Lengkap <span class="text-red-500">*</span></label>
                            <input type="text" name="name" x-model="currentName" required class="block w-full rounded-2xl border-gray-200 bg-gray-50/50 shadow-sm focus:border-[#0052cc] focus:bg-white focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all px-4 py-3 text-sm font-medium">
                            @error('name') <p class="text-xs text-red-500 mt-1.5 font-bold">{{ $message }}</p> @enderror
                        </div>

                        <!-- Email -->
                        <div>
                            <label class="block text-sm font-extrabold text-gray-700 mb-1.5">Alamat Email <span class="text-red-500">*</span></label>
                            <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="block w-full rounded-2xl border-gray-200 bg-gray-50/50 shadow-sm focus:border-[#0052cc] focus:bg-white focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all px-4 py-3 text-sm font-medium" {{ $user->google_id ? 'readonly bg-gray-100/80 cursor-not-allowed text-gray-500' : '' }}>
                            @if($user->google_id)
                                <p class="text-[10px] font-bold text-gray-400 mt-1.5 uppercase tracking-wider">Login via Google. Email terkunci.</p>
                            @endif
                            @error('email') <p class="text-xs text-red-500 mt-1.5 font-bold">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                <hr class="border-gray-100/60">

                <!-- Bagian Keamanan -->
                <div>
                    <h3 class="text-base font-extrabold text-gray-900 mb-1 tracking-tight">Ubah Kata Sandi</h3>
                    <p class="text-[11px] font-medium text-gray-400 mb-4">Biarkan kosong jika tidak ingin mengubah kata sandi.</p>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 sm:gap-6">
                        <div x-data="{ show: false }">
                            <label class="block text-sm font-extrabold text-gray-700 mb-1.5">Kata Sandi Baru</label>
                            <div class="relative">
                                <input :type="show ? 'text' : 'password'" name="password" class="block w-full rounded-2xl border-gray-200 bg-gray-50/50 shadow-sm focus:border-[#0052cc] focus:bg-white focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all px-4 py-3 pr-10 text-sm font-medium">
                                <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 px-3 flex items-center text-gray-400 hover:text-[#0052cc] focus:outline-none transition-colors">
                                    <svg x-show="!show" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                    <svg x-show="show" style="display: none;" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"></path></svg>
                                </button>
                            </div>
                            @error('password') <p class="text-xs text-red-500 mt-1.5 font-bold">{{ $message }}</p> @enderror
                        </div>

                        <div x-data="{ show: false }">
                            <label class="block text-sm font-extrabold text-gray-700 mb-1.5">Konfirmasi Kata Sandi</label>
                            <div class="relative">
                                <input :type="show ? 'text' : 'password'" name="password_confirmation" class="block w-full rounded-2xl border-gray-200 bg-gray-50/50 shadow-sm focus:border-[#0052cc] focus:bg-white focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all px-4 py-3 pr-10 text-sm font-medium">
                                <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 px-3 flex items-center text-gray-400 hover:text-[#0052cc] focus:outline-none transition-colors">
                                    <svg x-show="!show" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                    <svg x-show="show" style="display: none;" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"></path></svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer Action -->
            <div class="px-5 py-4 bg-gray-50/80 border-t border-gray-100/80 flex justify-end">
                <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3 bg-[#0052cc] hover:bg-[#0047b3] text-white rounded-xl font-extrabold text-sm transition-all shadow-md hover:shadow-lg focus:ring-4 focus:ring-blue-500/30 active:scale-[0.98]">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path>
                    </svg>
                    Simpan Perubahan
                </button>
            </div>

            <!-- Modal Konfirmasi Password Update -->
            <template x-teleport="body">
                <div x-show="showPasswordModal" style="display: none;" class="fixed inset-0 z-[100] flex items-center justify-center p-4">
                    <div x-show="showPasswordModal" class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm" 
                         x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                         x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"></div>
                         
                    <div x-show="showPasswordModal" class="relative bg-white rounded-2xl shadow-xl w-full max-w-md overflow-hidden"
                         x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                         x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                         @click.outside="showPasswordModal = false">
                         
                        <div class="p-6">
                            <div class="w-12 h-12 bg-amber-100 text-amber-600 rounded-full flex items-center justify-center mb-4">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                            </div>
                            <h3 class="text-lg font-bold text-gray-900 mb-2">Keamanan Berlapis</h3>
                            <p class="text-sm text-gray-500 mb-4">Anda mendeteksi perubahan pada <b>NIK</b>. Demi keamanan, silakan masukkan kata sandi akun Anda untuk memvalidasi perubahan ini.</p>
                            
                            <div x-data="{ show: false }">
                                <label class="block text-sm font-semibold text-gray-700 mb-1">Kata Sandi Saat Ini</label>
                                <div class="relative">
                                    <input :type="show ? 'text' : 'password'" name="current_password" class="block w-full rounded-xl border-gray-300 shadow-sm focus:border-amber-500 focus:ring focus:ring-amber-200 focus:ring-opacity-50 transition-colors px-4 py-2.5 pr-10" placeholder="Masukkan kata sandi...">
                                    <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 px-3 flex items-center text-gray-400 hover:text-gray-600 focus:outline-none">
                                        <svg x-show="!show" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                        <svg x-show="show" style="display: none;" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"></path></svg>
                                    </button>
                                </div>
                                @error('current_password') <p class="text-xs text-red-500 mt-1 font-bold">{{ $message }}</p> @enderror
                            </div>
                        </div>
                        
                        <div class="px-6 py-4 bg-gray-50 flex items-center justify-end gap-3 border-t border-gray-100">
                            <button type="button" @click="showPasswordModal = false" class="px-4 py-2 text-sm font-bold text-gray-600 hover:bg-gray-200 rounded-xl transition-colors">Batal</button>
                            <button type="submit" form="profileForm" class="px-4 py-2 text-sm font-bold text-white bg-amber-600 hover:bg-amber-700 rounded-xl shadow-sm transition-colors focus:ring-4 focus:ring-amber-500/30">Konfirmasi & Simpan</button>
                        </div>
                    </div>
                </div>
            </template>

            <!-- Modal Reveal NIK -->
            <template x-teleport="body">
                <div x-show="showRevealModal" style="display: none;" class="fixed inset-0 z-[100] flex items-center justify-center p-4">
                    <div x-show="showRevealModal" class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm" 
                         x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                         x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"></div>
                         
                    <div x-show="showRevealModal" class="relative bg-white rounded-2xl shadow-xl w-full max-w-sm overflow-hidden"
                         x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                         x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                         @click.outside="showRevealModal = false">
                         
                        <div class="p-6">
                            <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center mb-4">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                            </div>
                            <h3 class="text-lg font-bold text-gray-900 mb-2">Tampilkan NIK</h3>
                            <p class="text-sm text-gray-500 mb-4">Masukkan kata sandi Anda untuk menampilkan dan mengedit Nomor Induk Kependudukan (NIK).</p>
                            
                            <div x-data="{ show: false }" class="relative">
                                <input :type="show ? 'text' : 'password'" x-model="revealPassword" @keydown.enter.prevent="revealNik()" class="block w-full rounded-xl border-gray-300 shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-colors px-4 py-2.5 pr-10" placeholder="Kata Sandi...">
                                <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 px-3 flex items-center text-gray-400 hover:text-gray-600 focus:outline-none">
                                    <svg x-show="!show" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                    <svg x-show="show" style="display: none;" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"></path></svg>
                                </button>
                                <p class="text-xs text-red-500 mt-1 font-bold" x-show="revealError" x-text="revealError"></p>
                            </div>
                        </div>
                        
                        <div class="px-6 py-4 bg-gray-50 flex items-center justify-end gap-3 border-t border-gray-100">
                            <button type="button" @click="showRevealModal = false; revealPassword = ''; revealError = ''" class="px-4 py-2 text-sm font-bold text-gray-600 hover:bg-gray-200 rounded-xl transition-colors">Batal</button>
                            <button type="button" @click="revealNik()" class="px-4 py-2 text-sm font-bold text-white bg-blue-600 hover:bg-blue-700 rounded-xl shadow-sm transition-colors focus:ring-4 focus:ring-blue-500/30">Tampilkan NIK</button>
                        </div>
                    </div>
                </div>
            </template>

        </form>
    </div>
</div>
@endsection
