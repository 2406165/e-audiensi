@extends('layouts.pemohon')
@section('title', 'Kotak Masuk / Dokumen')

@section('content')
<div class="space-y-6 pb-10">
    
    <!-- Page Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 tracking-tight">Kotak Masuk Dokumen</h1>
            <p class="text-sm text-gray-500 mt-1">Kumpulan surat balasan resmi dari Sekretariat DPRD terkait pengajuan Anda.</p>
        </div>
    </div>

    <!-- Fitur Pencarian dan Filter -->
    <div class="bg-white p-4 rounded-2xl border border-gray-200 shadow-sm" x-data="{ 
        search: '{{ request('search') }}', 
        month: '{{ request('month') }}',
        isLoading: false,
        fetchData() {
            this.isLoading = true;
            const params = new URLSearchParams({
                search: this.search,
                month: this.month
            });
            fetch(`{{ route('pemohon.kotak-masuk.index') }}?${params.toString()}`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(res => res.text())
            .then(html => {
                $refs.gridContainer.innerHTML = html;
            })
            .finally(() => {
                this.isLoading = false;
            });
        }
    }">
        <div class="flex flex-col md:flex-row gap-4">
            <!-- Input Pencarian -->
            <div class="flex-1">
                <label for="search" class="sr-only">Cari Dokumen</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                    <input type="text" x-model="search" @input.debounce.500ms="fetchData()" 
                           class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-xl leading-5 bg-white placeholder-gray-500 focus:outline-none focus:placeholder-gray-400 focus:ring-1 focus:ring-blue-500 focus:border-blue-500 sm:text-sm transition-colors" 
                           placeholder="Cari Jenis Surat / Perihal Pengajuan...">
                </div>
            </div>

            <!-- Filter Bulan & Tahun -->
            <div class="w-full md:w-48 relative">
                <input type="month" x-model="month" @change="fetchData()"
                       class="block w-full py-2 px-3 text-sm border-gray-300 rounded-xl focus:outline-none focus:ring-blue-500 focus:border-blue-500 text-gray-600">
            </div>

            <!-- Loading Indicator -->
            <div class="flex items-center justify-center w-10" x-show="isLoading" style="display: none;">
                <svg class="animate-spin h-5 w-5 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
            </div>
        </div>
    </div>

    <!-- Grid Dokumen -->
    <div x-ref="gridContainer">
        @include('pemohon.kotak-masuk._grid')
    </div>
</div>
@endsection
