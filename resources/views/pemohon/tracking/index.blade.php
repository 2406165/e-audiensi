@extends('layouts.pemohon')
@section('title', 'Riwayat & Lacak Status')

@section('content')
<div class="space-y-6 pb-10">
    
    <!-- Page Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 tracking-tight">Riwayat Pengajuan Anda</h1>
            <p class="text-sm text-gray-500 mt-1">Daftar seluruh surat permohonan audiensi yang pernah Anda kirimkan.</p>
        </div>
        <a href="{{ route('pemohon.pengajuan.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#1d4ed8] text-white rounded-xl font-bold text-sm hover:bg-blue-800 transition-colors shadow-sm focus:ring-4 focus:ring-blue-500/30">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Buat Pengajuan Baru
        </a>
    </div>

    <!-- Fitur Pencarian dan Filter -->
    <div class="bg-white p-4 rounded-2xl border border-gray-200 shadow-sm" x-data="{ 
        search: '{{ request('search') }}', 
        status: '{{ request('status') }}', 
        month: '{{ request('month') }}',
        isLoading: false,
        fetchData() {
            this.isLoading = true;
            const params = new URLSearchParams({
                search: this.search,
                status: this.status,
                month: this.month
            });
            fetch(`{{ route('pemohon.tracking.index') }}?${params.toString()}`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(res => res.text())
            .then(html => {
                $refs.tableContainer.innerHTML = html;
            })
            .finally(() => {
                this.isLoading = false;
            });
        }
    }">
        <div class="flex flex-col md:flex-row gap-4">
            
            <!-- Input Pencarian -->
            <div class="flex-1">
                <label for="search" class="sr-only">Cari Pengajuan</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                    <input type="text" x-model="search" @input.debounce.500ms="fetchData()" 
                           class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-xl leading-5 bg-white placeholder-gray-500 focus:outline-none focus:placeholder-gray-400 focus:ring-1 focus:ring-blue-500 focus:border-blue-500 sm:text-sm transition-colors" 
                           placeholder="Cari No. Registrasi / Perihal...">
                </div>
            </div>

            <!-- Filter Status -->
            <div class="w-full md:w-48">
                <select x-model="status" @change="fetchData()" class="block w-full py-2 pl-3 pr-10 text-sm border-gray-300 rounded-xl focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Semua Status</option>
                    <option value="menunggu">Menunggu</option>
                    <option value="diproses">Diproses</option>
                    <option value="selesai">Selesai / Diterima</option>
                    <option value="ditolak">Ditolak / Reschedule</option>
                </select>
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

    <!-- Tabel Daftar Pengajuan -->
    <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden shadow-sm">
        <div class="overflow-x-auto" x-ref="tableContainer">
            @include('pemohon.tracking._table')
        </div>
    </div>
    </div>
</div>
@endsection
