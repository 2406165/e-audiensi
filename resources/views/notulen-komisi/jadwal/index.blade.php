@extends('layouts.notulen-komisi')
@section('title', 'Kalender & Pengecekan Jadwal')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-900 tracking-tight">Kalender Dewan & Pengecekan Jadwal</h1>
        <p class="text-sm text-gray-500 mt-1">Pantau ketersediaan jadwal audiensi anggota dewan.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <!-- KALENDER INTERAKTIF -->
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6"
             x-data="{
                 bulan: {{ $bulan }},
                 tahun: {{ $tahun }},
                 hariAktif: null,
                 namaBulan: ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'],
                 tanggalAudiensi: @json($sudahDijadwalkan->pluck('tanggal_audiensi')->filter()->map(fn($d) => \Carbon\Carbon::parse($d)->format('Y-m-d'))->values()),
                 get firstDayOfMonth() {
                     return new Date(this.tahun, this.bulan - 1, 1).getDay();
                 },
                 get daysInMonth() {
                     return new Date(this.tahun, this.bulan, 0).getDate();
                 },
                 isBooked(day) {
                     const dateStr = this.tahun + '-' + String(this.bulan).padStart(2,'0') + '-' + String(day).padStart(2,'0');
                     return this.tanggalAudiensi.includes(dateStr);
                 },
                 prevMonth() {
                     if(this.bulan === 1) { this.bulan = 12; this.tahun--; } else { this.bulan--; }
                 },
                 nextMonth() {
                     if(this.bulan === 12) { this.bulan = 1; this.tahun++; } else { this.bulan++; }
                 }
             }">
            <div class="flex items-center justify-between mb-5">
                <h3 class="text-base font-bold text-gray-900" x-text="namaBulan[bulan-1] + ' ' + tahun"></h3>
                <div class="flex gap-2">
                    <button @click="prevMonth()" class="w-8 h-8 rounded-lg flex items-center justify-center text-gray-500 hover:bg-rose-50 hover:text-rose-600 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                    </button>
                    <button @click="nextMonth()" class="w-8 h-8 rounded-lg flex items-center justify-center text-gray-500 hover:bg-rose-50 hover:text-rose-600 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </button>
                </div>
            </div>

            <!-- Header hari -->
            <div class="grid grid-cols-7 mb-2">
                <template x-for="h in ['Min','Sen','Sel','Rab','Kam','Jum','Sab']">
                    <div class="text-center text-xs font-bold text-gray-400 py-1" x-text="h"></div>
                </template>
            </div>

            <!-- Grid tanggal -->
            <div class="grid grid-cols-7 gap-1">
                <!-- Offset hari pertama -->
                <template x-for="i in firstDayOfMonth">
                    <div></div>
                </template>
                <!-- Tanggal -->
                <template x-for="day in daysInMonth" :key="day">
                    <button @click="hariAktif = day"
                            :class="{
                                'bg-rose-600 text-white': isBooked(day),
                                'bg-rose-100 text-rose-600 ring-2 ring-rose-500': hariAktif === day && !isBooked(day),
                                'hover:bg-gray-100': !isBooked(day),
                                'text-gray-800': !isBooked(day)
                            }"
                            class="w-full aspect-square rounded-lg text-sm font-medium flex items-center justify-center transition-all duration-150"
                            x-text="day">
                    </button>
                </template>
            </div>

            <!-- Legenda -->
            <div class="mt-5 pt-4 border-t border-gray-100 flex items-center gap-5 text-xs text-gray-500">
                <div class="flex items-center gap-2">
                    <div class="w-3 h-3 rounded-sm bg-rose-600"></div>
                    <span>Sudah Ada Audiensi</span>
                </div>
                <div class="flex items-center gap-2">
                    <div class="w-3 h-3 rounded-sm bg-gray-100 border border-gray-300"></div>
                    <span>Tersedia</span>
                </div>
            </div>
        </div>

        <!-- DAFTAR SURAT MENUNGGU PENGECEKAN -->
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100 bg-gray-50/50">
                <h3 class="text-base font-bold text-gray-900">Surat Perlu Dicek Jadwalnya</h3>
                <p class="text-xs text-gray-500 mt-0.5">Dihubungi oleh Kabag Umum — status: Pengecekan Jadwal</p>
            </div>

            <!-- Search -->
            <div class="px-5 py-3 border-b border-gray-100">
                <form method="GET">
                    <input type="text" name="search" value="{{ request('search') }}"
                           class="block w-full px-4 py-2 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-rose-500 focus:border-rose-500 bg-gray-50"
                           placeholder="Cari perihal atau pemohon...">
                </form>
            </div>

            <div class="divide-y divide-gray-100 max-h-[500px] overflow-y-auto">
                @forelse($pengajuans as $item)
                <div class="px-5 py-4 hover:bg-rose-50/30 transition-colors flex items-start justify-between gap-3">
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            <div class="w-6 h-6 rounded-full bg-rose-100 flex items-center justify-center text-rose-600 font-bold text-xs flex-shrink-0">{{ substr($item->user->name, 0, 1) }}</div>
                            <span class="text-sm font-semibold text-gray-900">{{ $item->user->name }}</span>
                        </div>
                        <p class="text-sm text-gray-700 font-medium ml-8">{{ Str::limit($item->perihal, 50) }}</p>
                        <p class="text-xs text-gray-400 mt-1 ml-8">{{ $item->created_at->format('d M Y') }}</p>
                    </div>
                    <a href="{{ route('notulen-komisi.tindak-lanjut.index') }}" class="flex-shrink-0 inline-flex items-center px-3 py-1.5 text-xs font-semibold text-rose-700 bg-rose-100 rounded-lg hover:bg-rose-200 transition-colors whitespace-nowrap">
                        Putuskan →
                    </a>
                </div>
                @empty
                <div class="px-5 py-12 text-center">
                    <svg class="w-12 h-12 text-gray-300 mb-3 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <p class="text-gray-500 font-medium">Tidak ada surat yang menunggu.</p>
                    <p class="text-gray-400 text-sm mt-1">Semua jadwal sudah dicek.</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
