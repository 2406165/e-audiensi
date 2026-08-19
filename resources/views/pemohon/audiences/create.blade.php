@extends('layouts.pemohon')
@section('title', 'Buat Pengajuan Audiensi')

@section('content')
<div class="max-w-4xl mx-auto space-y-6 pb-10" x-data="fileUploadComponent()">
    
    <!-- Page Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 tracking-tight">Formulir Pengajuan Audiensi</h1>
            <p class="text-sm text-gray-500 mt-1">Lengkapi data di bawah ini untuk mengajukan permohonan audiensi ke DPRD.</p>
        </div>
        <a href="{{ route('pemohon.dashboard') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-gray-600 hover:text-gray-900 bg-white border border-gray-200 px-4 py-2.5 rounded-xl transition-colors shadow-sm focus:ring-4 focus:ring-gray-100">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Kembali ke Dashboard
        </a>
    </div>

    <!-- Alert Component untuk Error (jika ada) -->
    @if ($errors->any() || session('error'))
        <div class="bg-red-50 border border-red-200 rounded-xl p-4 flex items-start gap-3 text-red-800">
            <svg class="w-5 h-5 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <div>
                <h3 class="text-sm font-bold">Gagal Mengirimkan Formulir</h3>
                <ul class="text-xs mt-1.5 list-disc list-inside space-y-1">
                    @if (session('error'))
                        <li>{{ session('error') }}</li>
                    @endif
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <!-- Form Section -->
    <div class="bg-white/80 backdrop-blur-xl rounded-3xl border border-gray-100 shadow-[0_8px_30px_rgb(0,0,0,0.04)] overflow-hidden">
        <form action="{{ route('pemohon.pengajuan.store') }}" method="POST" enctype="multipart/form-data" class="divide-y divide-gray-100/60">
            @csrf

            <!-- Section 1: Informasi Dasar -->
            <div class="p-6 sm:p-8">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-8 h-8 rounded-xl bg-[#0052cc] text-white flex items-center justify-center font-bold text-sm shadow-sm">1</div>
                    <h2 class="text-base font-extrabold text-gray-900 tracking-tight">Informasi Dasar</h2>
                </div>
                
                <div class="space-y-6 pl-0 sm:pl-11">
                    <!-- Perihal -->
                    <div>
                        <label for="subject" class="block text-sm font-extrabold text-gray-700 mb-1.5">
                            Perihal Audiensi <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="subject" name="subject" value="{{ old('subject') }}" required
                            placeholder="Contoh: Permohonan Audiensi Terkait Perbaikan Jalan Desa"
                            class="block w-full rounded-2xl border-gray-200 bg-gray-50/50 text-gray-900 text-sm px-4 py-3.5 transition-all focus:bg-white focus:ring-4 focus:ring-blue-500/20 focus:border-[#0052cc] @error('subject') border-red-300 focus:border-red-500 focus:ring-red-500/20 @enderror">
                    </div>

                    <!-- Tujuan / Deskripsi -->
                    <div>
                        <label for="description" class="block text-sm font-extrabold text-gray-700 mb-1.5">
                            Tujuan Singkat / Deskripsi <span class="text-red-500">*</span>
                        </label>
                        <textarea id="description" name="description" rows="4" required
                            placeholder="Jelaskan secara singkat tujuan atau isu yang ingin disampaikan..."
                            class="block w-full rounded-2xl border-gray-200 bg-gray-50/50 text-gray-900 text-sm px-4 py-3.5 transition-all focus:bg-white focus:ring-4 focus:ring-blue-500/20 focus:border-[#0052cc] @error('description') border-red-300 focus:border-red-500 focus:ring-red-500/20 @enderror">{{ old('description') }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Section 2: Dokumen Pendukung -->
            <div class="p-6 sm:p-8 bg-gradient-to-b from-gray-50/30 to-transparent">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-8 h-8 rounded-xl bg-[#0052cc] text-white flex items-center justify-center font-bold text-sm shadow-sm">2</div>
                    <h2 class="text-base font-extrabold text-gray-900 tracking-tight">Dokumen Lampiran</h2>
                </div>
                
                <div class="space-y-4 pl-0 sm:pl-11">
                    <label class="block text-sm font-extrabold text-gray-700 mb-1.5">
                        Surat Permohonan Resmi (PDF) <span class="text-red-500">*</span>
                    </label>
                    
                    <!-- Drag and Drop Area -->
                    <div class="relative group cursor-pointer"
                         @dragover.prevent="dragover = true"
                         @dragleave.prevent="dragover = false"
                         @drop.prevent="handleDrop($event)">
                        
                        <input type="file" id="document" name="document" accept=".pdf" required
                            class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10"
                            @change="handleFileSelect($event)">
                            
                        <div class="w-full rounded-3xl border-2 border-dashed transition-all duration-300 p-8 text-center flex flex-col items-center justify-center gap-3"
                             :class="{'border-[#0052cc] bg-blue-50/80 shadow-inner': dragover || file, 'border-gray-300 bg-gray-50/50 group-hover:border-[#0052cc] group-hover:bg-blue-50/30': !dragover && !file}">
                            
                            <!-- Icon when no file -->
                            <div x-show="!file" class="w-16 h-16 rounded-2xl bg-white shadow-sm flex items-center justify-center text-[#0052cc] mb-2 group-hover:scale-110 transition-transform duration-300 border border-gray-100">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path></svg>
                            </div>
                            
                            <!-- Text when no file -->
                            <div x-show="!file">
                                <p class="text-sm font-extrabold text-gray-700">Klik untuk unggah atau seret file ke sini</p>
                                <p class="text-xs text-gray-400 mt-1.5 font-medium">Hanya mendukung format PDF (Maks. 2MB)</p>
                            </div>

                            <!-- Show file info when selected -->
                            <div x-show="file" style="display: none;" class="flex flex-col items-center">
                                <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-red-500 to-red-600 flex items-center justify-center text-white mb-3 shadow-md">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                                </div>
                                <p class="text-sm font-extrabold text-gray-900 break-all px-4" x-text="fileName"></p>
                                <p class="text-xs text-[#0052cc] font-bold mt-1" x-text="fileSize"></p>
                                <button type="button" @click.stop.prevent="clearFile()" class="mt-5 px-5 py-2 text-xs font-extrabold text-red-600 bg-red-50 hover:bg-red-100 rounded-xl transition-colors border border-red-200 relative z-20 shadow-sm active:scale-95">
                                    Hapus & Ganti File
                                </button>
                            </div>
                        </div>
                    </div>
                    @error('document')
                        <p class="mt-2 text-xs text-red-600 font-bold">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Footer / Submit Area -->
            <div class="p-5 sm:p-8 bg-gray-50/80 flex flex-col-reverse sm:flex-row items-center justify-end gap-3">
                <a href="{{ route('pemohon.dashboard') }}" class="w-full sm:w-auto text-center px-6 py-3.5 rounded-xl text-sm font-bold text-gray-600 hover:bg-gray-200 transition-colors">
                    Batal
                </a>
                <button type="submit" class="w-full sm:w-auto px-8 py-3.5 rounded-xl text-sm font-extrabold text-white bg-[#0052cc] hover:bg-[#0047b3] transition-all shadow-md hover:shadow-lg focus:ring-4 focus:ring-blue-500/30 flex items-center justify-center gap-2 active:scale-[0.98]">
                    Kirim Pengajuan
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Alpine Script for File Upload -->
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('fileUploadComponent', () => ({
            dragover: false,
            file: null,
            fileName: '',
            fileSize: '',
            
            handleFileSelect(event) {
                const files = event.target.files;
                if (files.length > 0) {
                    this.processFile(files[0]);
                }
            },
            
            handleDrop(event) {
                this.dragover = false;
                const files = event.dataTransfer.files;
                if (files.length > 0) {
                    // Update the input element's files
                    const fileInput = document.getElementById('document');
                    fileInput.files = files;
                    this.processFile(files[0]);
                }
            },
            
            processFile(file) {
                if (file.type !== 'application/pdf') {
                    alert('Hanya file PDF yang diperbolehkan.');
                    this.clearFile();
                    return;
                }
                
                if (file.size > 2 * 1024 * 1024) {
                    alert('Ukuran file maksimal 2MB.');
                    this.clearFile();
                    return;
                }
                
                this.file = file;
                this.fileName = file.name;
                this.fileSize = (file.size / (1024 * 1024)).toFixed(2) + ' MB';
            },
            
            clearFile() {
                this.file = null;
                this.fileName = '';
                this.fileSize = '';
                document.getElementById('document').value = '';
            }
        }));
    });
</script>
@endsection
