@extends('layouts.tu')
@section('title', 'Profil Saya')

@section('content')
<div class="space-y-6 pb-10 max-w-4xl mx-auto">
    
    <!-- Header -->
    <div>
        <h1 class="text-2xl font-bold text-gray-900 tracking-tight">Pengaturan Profil</h1>
        <p class="text-sm text-gray-500 mt-1">Kelola informasi akun dan data kepegawaian Anda.</p>
    </div>

    <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden shadow-sm"
         x-data="{
            photoPreview: null,
            updatePhotoPreview(event) {
                const file = event.target.files[0];
                if (file) {
                    this.photoPreview = URL.createObjectURL(file);
                } else {
                    this.photoPreview = null;
                }
            }
         }">
        <form action="{{ route('tu.profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="p-6 sm:p-8 space-y-8">
                <!-- Bagian Foto Profil -->
                <div>
                    <h3 class="text-base font-bold text-gray-900 mb-4">Foto Profil</h3>
                    <div class="flex items-center gap-6">
                        <div class="relative group">
                            <template x-if="photoPreview">
                                <img :src="photoPreview" class="w-24 h-24 rounded-full object-cover border-4 border-white shadow-md">
                            </template>
                            <template x-if="!photoPreview">
                                <div>
                                    @if($user->photo)
                                        <img src="{{ Storage::url($user->photo) }}" alt="{{ $user->name }}" class="w-24 h-24 rounded-full object-cover border-4 border-white shadow-md">
                                    @else
                                        <div class="w-24 h-24 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center text-3xl font-bold border-4 border-white shadow-md">
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        </div>
                                    @endif
                                </div>
                            </template>
                        </div>
                        
                        <div class="flex-1">
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Unggah Foto Baru</label>
                            <input type="file" name="photo" accept="image/*" @change="updatePhotoPreview" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 transition-colors focus:outline-none">
                            <p class="text-xs text-gray-500 mt-2">Format: JPG, PNG. Maksimal 2MB.</p>
                            @error('photo') <p class="text-xs text-red-500 mt-1 font-bold">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                <hr class="border-gray-100">

                <!-- Bagian Informasi Kepegawaian (Read-Only) -->
                <div>
                    <h3 class="text-base font-bold text-gray-900 mb-4">Informasi Kepegawaian</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 bg-gray-50 p-6 rounded-xl border border-gray-100">
                        <div>
                            <label class="block text-sm font-semibold text-gray-500 mb-1">Nomor Induk Pegawai (NIP)</label>
                            <p class="text-base font-medium text-gray-900">{{ $user->pegawai->nip ?? '-' }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-500 mb-1">Peran Sistem (Role)</label>
                            <p class="text-base font-medium text-gray-900">{{ $user->pegawai->role ?? '-' }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-500 mb-1">Pangkat / Golongan</label>
                            <p class="text-base font-medium text-gray-900">{{ $user->pegawai->pangkat_golongan ?? '-' }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-500 mb-1">Jabatan</label>
                            <p class="text-base font-medium text-gray-900">{{ $user->pegawai->jabatan ?? '-' }}</p>
                        </div>
                    </div>
                    <p class="text-xs text-gray-500 mt-2">* Data kepegawaian tidak dapat diubah sendiri. Hubungi Kepegawaian jika ada kesalahan.</p>
                </div>

                <hr class="border-gray-100">

                <!-- Bagian Informasi Akun -->
                <div>
                    <h3 class="text-base font-bold text-gray-900 mb-4">Informasi Kontak & Akun</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Nama Lengkap -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Tampil <span class="text-red-500">*</span></label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="block w-full rounded-xl border-gray-300 shadow-sm focus:border-emerald-500 focus:ring focus:ring-emerald-200 focus:ring-opacity-50 transition-colors px-4 py-2.5">
                            @error('name') <p class="text-xs text-red-500 mt-1 font-bold">{{ $message }}</p> @enderror
                        </div>

                        <!-- Email -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Alamat Email <span class="text-red-500">*</span></label>
                            <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="block w-full rounded-xl border-gray-300 shadow-sm focus:border-emerald-500 focus:ring focus:ring-emerald-200 focus:ring-opacity-50 transition-colors px-4 py-2.5">
                            @error('email') <p class="text-xs text-red-500 mt-1 font-bold">{{ $message }}</p> @enderror
                        </div>

                        <!-- No HP -->
                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Nomor WhatsApp Aktif</label>
                            <input type="text" name="no_hp" value="{{ old('no_hp', $user->pegawai->no_hp ?? '') }}" class="block w-full rounded-xl border-gray-300 shadow-sm focus:border-emerald-500 focus:ring focus:ring-emerald-200 focus:ring-opacity-50 transition-colors px-4 py-2.5" placeholder="Contoh: 08123456789">
                            @error('no_hp') <p class="text-xs text-red-500 mt-1 font-bold">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                <hr class="border-gray-100">

                <!-- Bagian Keamanan -->
                <div>
                    <h3 class="text-base font-bold text-gray-900 mb-4">Ubah Kata Sandi</h3>
                    <p class="text-sm text-gray-500 mb-4">Biarkan kosong jika Anda tidak ingin mengubah kata sandi.</p>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div x-data="{ show: false }">
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Kata Sandi Baru</label>
                            <div class="relative">
                                <input :type="show ? 'text' : 'password'" name="password" class="block w-full rounded-xl border-gray-300 shadow-sm focus:border-emerald-500 focus:ring focus:ring-emerald-200 focus:ring-opacity-50 transition-colors px-4 py-2.5 pr-10">
                                <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 px-3 flex items-center text-gray-400 hover:text-gray-600 focus:outline-none">
                                    <svg x-show="!show" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                    <svg x-show="show" style="display: none;" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"></path></svg>
                                </button>
                            </div>
                            @error('password') <p class="text-xs text-red-500 mt-1 font-bold">{{ $message }}</p> @enderror
                        </div>

                        <div x-data="{ show: false }">
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Konfirmasi Kata Sandi</label>
                            <div class="relative">
                                <input :type="show ? 'text' : 'password'" name="password_confirmation" class="block w-full rounded-xl border-gray-300 shadow-sm focus:border-emerald-500 focus:ring focus:ring-emerald-200 focus:ring-opacity-50 transition-colors px-4 py-2.5 pr-10">
                                <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 px-3 flex items-center text-gray-400 hover:text-gray-600 focus:outline-none">
                                    <svg x-show="!show" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                    <svg x-show="show" style="display: none;" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"></path></svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer Action -->
            <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex justify-end">
                <button type="submit" class="inline-flex items-center justify-center gap-2 px-6 py-2.5 bg-emerald-600 text-white rounded-xl font-bold text-sm hover:bg-emerald-700 transition-colors focus:ring-4 focus:ring-emerald-500/30">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
