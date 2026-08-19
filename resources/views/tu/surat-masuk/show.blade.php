@extends('layouts.tu')
@section('title', 'Detail & Verifikasi Surat')

@section('content')
<div class="space-y-8">
    <!-- Breadcrumb & Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <a href="{{ route('tu.surat-masuk.index') }}" class="group w-10 h-10 bg-white rounded-full flex items-center justify-center text-gray-500 hover:text-emerald-600 hover:bg-emerald-50 transition-all duration-300 shadow-sm border border-gray-100 hover:shadow-md">
                <svg class="w-5 h-5 transform group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-900 tracking-tight">Verifikasi Dokumen</h1>
                <p class="text-sm text-gray-500 mt-1">Tinjau dan proses permohonan audiensi</p>
            </div>
        </div>
        
        <div class="flex items-center gap-2 bg-white px-4 py-2 rounded-full border border-gray-100 shadow-sm">
            <div class="w-2 h-2 rounded-full {{ $pengajuan->status_verifikasi === 'Terverifikasi' ? 'bg-emerald-500' : ($pengajuan->status_verifikasi === 'Ditolak' ? 'bg-red-500' : 'bg-amber-500 animate-pulse') }}"></div>
            <span class="text-sm font-semibold text-gray-700">Status: {{ $pengajuan->status_verifikasi }}</span>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <!-- Kolom Kiri: Info & Form (Lebar 4 kolom) -->
        <div class="lg:col-span-4 space-y-6">
            
            <!-- Card Informasi -->
            <div class="bg-white rounded-3xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-gray-100 overflow-hidden relative">
                <!-- Aksen Dekoratif -->
                <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-emerald-50 to-emerald-100/50 rounded-bl-full -z-10"></div>
                
                <div class="p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-6 flex items-center gap-2">
                        <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Ringkasan Pemohon
                    </h3>
                    
                    <div class="space-y-5">
                        <div class="group">
                            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Nama Instansi</p>
                            <div class="flex items-start gap-3">
                                <div class="mt-0.5 w-8 h-8 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center flex-shrink-0 group-hover:bg-emerald-600 group-hover:text-white transition-colors duration-300">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                                </div>
                                <p class="font-bold text-gray-900">{{ $pengajuan->user->name }}</p>
                            </div>
                        </div>

                        <div class="group border-t border-gray-50 pt-5">
                            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Perihal Audiensi</p>
                            <div class="flex items-start gap-3">
                                <div class="mt-0.5 w-8 h-8 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center flex-shrink-0 group-hover:bg-blue-600 group-hover:text-white transition-colors duration-300">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
                                </div>
                                <p class="text-gray-700 leading-relaxed">{{ $pengajuan->perihal }}</p>
                            </div>
                        </div>

                        <div class="group border-t border-gray-50 pt-5">
                            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Waktu Masuk</p>
                            <div class="flex items-start gap-3">
                                <div class="mt-0.5 w-8 h-8 rounded-full bg-purple-50 text-purple-600 flex items-center justify-center flex-shrink-0 group-hover:bg-purple-600 group-hover:text-white transition-colors duration-300">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-900">{{ $pengajuan->created_at->translatedFormat('l, d F Y') }}</p>
                                    <p class="text-sm text-gray-500">{{ $pengajuan->created_at->format('H:i') }} WIB</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form Verifikasi -->
            @if($pengajuan->status_verifikasi === 'Pending')
            <div class="bg-gradient-to-br from-white to-gray-50 rounded-3xl p-6 border border-gray-200 shadow-[0_8px_30px_rgb(0,0,0,0.04)]">
                <h3 class="text-lg font-bold text-gray-900 mb-2">Tindak Lanjut</h3>
                <p class="text-sm text-gray-500 mb-6">Pastikan dokumen permohonan sudah lengkap dan sesuai sebelum memberikan keputusan.</p>
                
                <form action="{{ route('tu.surat-masuk.verifikasi', $pengajuan->id) }}" method="POST" 
                      x-data="{ selected: '{{ old('status_verifikasi') }}', showConfirmModal: false }"
                      @submit.prevent="showConfirmModal = true">
                    @csrf
                    
                    @if($errors->any())
                    <div class="mb-5 p-4 rounded-xl bg-red-50 border border-red-100">
                        <ul class="list-disc list-inside text-sm text-red-600">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <div class="space-y-5">
                        
                        <!-- Pilihan Keputusan via Custom Radio -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-3">Keputusan Verifikasi</label>
                            <div class="grid grid-cols-1 gap-3">
                                <!-- Option Terima -->
                                <label class="relative flex items-center justify-between p-4 rounded-xl border-2 cursor-pointer transition-all duration-200"
                                       :class="selected === 'Terverifikasi' ? 'border-emerald-500 bg-emerald-50/50' : 'border-gray-100 bg-white hover:border-emerald-200 hover:bg-gray-50'">
                                    <input type="radio" name="status_verifikasi" value="Terverifikasi" x-model="selected" class="sr-only">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-full flex items-center justify-center"
                                             :class="selected === 'Terverifikasi' ? 'bg-emerald-500 text-white' : 'bg-gray-100 text-gray-400'">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                        </div>
                                        <div>
                                            <p class="font-bold text-gray-900">Terima & Registrasi</p>
                                            <p class="text-xs text-gray-500 mt-0.5">Berkas dinyatakan lengkap</p>
                                        </div>
                                    </div>
                                    <!-- Checked Icon -->
                                    <div x-show="selected === 'Terverifikasi'" class="text-emerald-500" style="display: none;">
                                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                                    </div>
                                </label>

                                <!-- Option Tolak -->
                                <label class="relative flex items-center justify-between p-4 rounded-xl border-2 cursor-pointer transition-all duration-200"
                                       :class="selected === 'Ditolak' ? 'border-red-500 bg-red-50/50' : 'border-gray-100 bg-white hover:border-red-200 hover:bg-gray-50'">
                                    <input type="radio" name="status_verifikasi" value="Ditolak" x-model="selected" class="sr-only">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-full flex items-center justify-center"
                                             :class="selected === 'Ditolak' ? 'bg-red-500 text-white' : 'bg-gray-100 text-gray-400'">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                        </div>
                                        <div>
                                            <p class="font-bold text-gray-900">Tolak Permohonan</p>
                                            <p class="text-xs text-gray-500 mt-0.5">Berkas tidak memenuhi syarat</p>
                                        </div>
                                    </div>
                                    <!-- Checked Icon -->
                                    <div x-show="selected === 'Ditolak'" class="text-red-500" style="display: none;">
                                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <div x-show="selected === 'Ditolak'" 
                             x-transition:enter="transition ease-out duration-300"
                             x-transition:enter-start="opacity-0 -translate-y-2"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             style="display: none;">
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Catatan Penolakan (Wajib)</label>
                            <p class="text-xs text-gray-500 mb-2">Tuliskan alasan spesifik mengapa permohonan ini ditolak.</p>
                            <textarea name="catatan" rows="3" x-bind:required="selected === 'Ditolak'" class="w-full rounded-2xl border-gray-200 shadow-sm focus:ring-emerald-500 focus:border-emerald-500 text-sm transition-all" placeholder="Tuliskan detail catatan untuk pemohon...">{{ old('catatan') }}</textarea>
                        </div>
                        
                        <button type="submit" 
                                x-bind:disabled="!selected"
                                :class="{'opacity-50 cursor-not-allowed': !selected, 'hover:bg-black hover:shadow-xl': selected}"
                                class="w-full flex items-center justify-center gap-2 py-3.5 px-4 bg-gray-900 text-white font-bold rounded-2xl shadow-lg transition-all duration-300 text-sm group">
                            <span>Simpan Keputusan</span>
                            <svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </button>
                    </div>

                    <!-- Modal Konfirmasi -->
                    <div x-show="showConfirmModal" class="fixed inset-0 z-50 flex items-center justify-center" style="display: none;">
                        <!-- Backdrop -->
                        <div x-show="showConfirmModal" 
                             x-transition:enter="ease-out duration-300" 
                             x-transition:enter-start="opacity-0" 
                             x-transition:enter-end="opacity-100" 
                             x-transition:leave="ease-in duration-200" 
                             x-transition:leave-start="opacity-100" 
                             x-transition:leave-end="opacity-0" 
                             class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm"
                             @click="showConfirmModal = false"></div>
                        
                        <!-- Modal Content -->
                        <div x-show="showConfirmModal" 
                             x-transition:enter="ease-out duration-300" 
                             x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                             x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
                             x-transition:leave="ease-in duration-200" 
                             x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" 
                             x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                             class="relative bg-white rounded-3xl p-8 max-w-sm w-full mx-4 shadow-2xl overflow-hidden">
                             
                             <div class="absolute top-0 right-0 w-32 h-32 bg-emerald-50 rounded-bl-full -z-10"></div>
                             
                             <div class="flex items-center justify-center w-16 h-16 bg-amber-100 text-amber-600 rounded-full mb-6 mx-auto">
                                 <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                             </div>
                             
                             <h3 class="text-xl font-bold text-gray-900 text-center mb-2">Konfirmasi Keputusan</h3>
                             <p class="text-gray-500 text-center mb-8 text-sm leading-relaxed">Apakah Anda yakin ingin menyimpan keputusan ini? Aksi ini akan meneruskan pengajuan ke tahap berikutnya.</p>
                             
                             <div class="flex gap-3">
                                 <button type="button" @click="showConfirmModal = false" class="flex-1 px-4 py-3 rounded-xl font-semibold text-gray-700 bg-gray-100 hover:bg-gray-200 transition-colors">
                                     Batal
                                 </button>
                                 <button type="button" @click="$el.closest('form').submit()" class="flex-1 px-4 py-3 rounded-xl font-bold text-white bg-emerald-600 hover:bg-emerald-700 shadow-lg shadow-emerald-500/30 transition-all">
                                     Ya, Simpan
                                 </button>
                             </div>
                        </div>
                    </div>
                </form>
            </div>
            @endif
        </div>

        <!-- Kolom Kanan: PDF Viewer (Lebar 8 kolom) -->
        <div class="lg:col-span-8">
            <div class="bg-white rounded-3xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-gray-100 flex flex-col overflow-hidden h-[900px]">
                
                <!-- PDF Toolbar Modern -->
                <div class="px-6 py-5 border-b border-gray-100 bg-white flex justify-between items-center z-10">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-red-50 text-red-500 flex items-center justify-center">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M8.267 14.68c-.184 0-.308.018-.372.036v1.178c.076.018.171.023.302.023.479 0 .774-.242.774-.651 0-.366-.254-.586-.704-.586zm3.487.012c-.2 0-.33.018-.407.036v2.61c.077.018.201.018.313.018.817.006 1.349-.444 1.349-1.396.006-.83-.479-1.268-1.255-1.268z"></path><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8l-6-6zM9.498 16.19c-.309.29-.765.42-1.296.42a1.11 1.11 0 01-.308-.036v1.426c0 .243-.166.391-.397.391-.219 0-.403-.148-.403-.391v-3.953c0-.236.184-.396.39-.396.166 0 .409.024.592.054.515.082.912.284 1.137.58.201.272.29.627.29 1.011-.001.373-.107.728-.315 1.004zM14.64 17.066c-.326.302-.823.456-1.468.456-.255 0-.492-.018-.687-.042v.45c0 .243-.166.39-.397.39-.219 0-.403-.148-.403-.39v-4.137c0-.236.184-.396.39-.396.178 0 .474.024.717.054.71.094 1.189.349 1.48.721.261.32.391.758.391 1.255 0 .686-.184 1.195-.539 1.586zm4.172-1.32h-1.634v1.894c0 .243-.166.391-.397.391-.219 0-.403-.148-.403-.391v-3.953c0-.236.184-.396.39-.396h2.043c.231 0 .397.166.397.397s-.166.396-.397.396h-1.634v.994h1.634c.231 0 .397.166.397.397s-.166.396-.397.396z"></path></svg>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900">Dokumen Permohonan</h4>
                            <p class="text-xs text-gray-500">PDF File</p>
                        </div>
                    </div>
                    <a href="{{ Storage::url($pengajuan->file_permohonan) }}" target="_blank" class="flex items-center gap-2 px-4 py-2 bg-gray-50 hover:bg-emerald-50 text-gray-700 hover:text-emerald-700 font-semibold text-sm rounded-xl transition-colors duration-200">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                        Buka Layar Penuh
                    </a>
                </div>
                
                <!-- Wrapper Iframe -->
                <div class="flex-1 bg-gray-100 p-4 sm:p-6 relative">
                    <div class="w-full h-full rounded-2xl overflow-hidden shadow-[inset_0_2px_10px_rgb(0,0,0,0.05)] border border-gray-200/50 bg-white relative">
                        <!-- Loading State (tampil sebelum iframe selesai) -->
                        <div class="absolute inset-0 flex items-center justify-center bg-gray-50 z-0">
                            <div class="flex flex-col items-center gap-3">
                                <svg class="w-8 h-8 text-emerald-500 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                <p class="text-sm font-medium text-gray-500 animate-pulse">Memuat Dokumen...</p>
                            </div>
                        </div>
                        <iframe src="{{ Storage::url($pengajuan->file_permohonan) }}" class="w-full h-full border-0 relative z-10" onload="this.previousElementSibling.style.display='none'"></iframe>
                    </div>
                </div>
                
            </div>
        </div>
        
    </div>
</div>
@endsection
