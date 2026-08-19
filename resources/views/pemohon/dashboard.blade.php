@extends('layouts.pemohon')
@section('title', 'Beranda Dashboard')

@section('content')
<div class="space-y-6 pb-10" x-data="{ showGreeting: false }" x-init="setTimeout(() => showGreeting = true, 50)">
    
    <!-- Welcome Banner -->
    <div class="relative overflow-hidden rounded-2xl bg-[#1d4ed8] px-6 py-8 sm:p-8 text-white flex flex-col md:flex-row items-start md:items-center justify-between gap-6"
         x-show="showGreeting" 
         x-transition:enter="transition ease-out duration-300 transform"
         x-transition:enter-start="opacity-0 translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         style="display: none;">
        
        <div class="relative z-10 w-full md:w-auto">
            <h1 class="text-2xl font-bold tracking-tight mb-2">
                Halo, {{ $user->name ?? 'Pemohon' }}
            </h1>
            <p class="text-blue-100 text-sm sm:text-base font-medium leading-relaxed max-w-xl">
                Pantau perkembangan dan lacak status pengajuan audiensi Anda.
            </p>
        </div>
        <div class="relative z-10 w-full md:w-auto flex-shrink-0">
            <a href="{{ route('pemohon.pengajuan.create') }}" class="w-full md:w-auto inline-flex items-center justify-center gap-2 px-6 py-3 bg-white text-[#1d4ed8] rounded-xl font-bold text-sm hover:bg-gray-50 transition-colors focus:ring-4 focus:ring-blue-500/30">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Ajukan Audiensi Baru
            </a>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
        
        <!-- Card 1: Total -->
        <div class="bg-white rounded-2xl p-6 border border-gray-200 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-blue-50 flex items-center justify-center text-blue-600 flex-shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
            </div>
            <div>
                <p class="text-[11px] font-bold text-gray-500 tracking-wider uppercase mb-1">Total Pengajuan</p>
                <p class="text-2xl font-black text-gray-900 leading-none">{{ $stats['total_pengajuan'] ?? 0 }}</p>
            </div>
        </div>

        <!-- Card 2: Menunggu -->
        <div class="bg-white rounded-2xl p-6 border border-gray-200 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-amber-50 flex items-center justify-center text-amber-500 flex-shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <div>
                <p class="text-[11px] font-bold text-gray-500 tracking-wider uppercase mb-1">Menunggu</p>
                <p class="text-2xl font-black text-gray-900 leading-none">{{ $stats['menunggu'] ?? 0 }}</p>
            </div>
        </div>

        <!-- Card 3: Diproses -->
        <div class="bg-white rounded-2xl p-6 border border-gray-200 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-indigo-50 flex items-center justify-center text-indigo-500 flex-shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                </svg>
            </div>
            <div>
                <p class="text-[11px] font-bold text-gray-500 tracking-wider uppercase mb-1">Diproses</p>
                <p class="text-2xl font-black text-gray-900 leading-none">{{ $stats['sedang_diproses'] ?? 0 }}</p>
            </div>
        </div>

        <!-- Card 4: Selesai -->
        <div class="bg-white rounded-2xl p-6 border border-gray-200 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-500 flex-shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>
            <div>
                <p class="text-[11px] font-bold text-gray-500 tracking-wider uppercase mb-1">Selesai</p>
                <p class="text-2xl font-black text-gray-900 leading-none">{{ $stats['disetujui'] ?? 0 }}</p>
            </div>
        </div>
    </div>

    <!-- Riwayat Pengajuan Terbaru -->
    <div class="bg-white/80 backdrop-blur-xl rounded-3xl border border-gray-100 shadow-[0_8px_30px_rgb(0,0,0,0.04)] overflow-hidden">
        <div class="px-5 py-5 sm:px-6 sm:py-5 border-b border-gray-100 flex items-center justify-between">
            <div>
                <h2 class="text-base sm:text-lg font-extrabold text-gray-900 tracking-tight">Terbaru</h2>
                <p class="text-xs text-gray-500 mt-0.5">Pengajuan terakhir Anda.</p>
            </div>
            <a href="{{ route('pemohon.tracking.index') }}" class="inline-flex items-center text-xs font-bold text-[#0052cc] bg-blue-50 hover:bg-blue-100 px-3 py-1.5 rounded-lg transition-colors">
                Lihat Semua
            </a>
        </div>
        
        <!-- Mobile View (Cards) -->
        <div class="block md:hidden divide-y divide-gray-50">
            @forelse($pengajuansTerbaru as $pengajuan)
                <a href="{{ route('pemohon.tracking.show', $pengajuan->id) }}" class="block p-5 hover:bg-blue-50/50 transition-colors active:bg-blue-50">
                    <div class="flex justify-between items-start mb-2">
                        <span class="font-mono text-[10px] font-bold text-gray-400 bg-gray-50 px-2 py-0.5 rounded-md">{{ $pengajuan->nomor_registrasi }}</span>
                        @php
                            $statusLower = strtolower($pengajuan->status_saat_ini);
                            if(str_contains($statusLower, 'menunggu registrasi')) {
                                $bg = 'bg-gray-100 text-gray-600';
                            } elseif(str_contains($statusLower, 'selesai') || str_contains($statusLower, 'penerimaan')) {
                                $bg = 'bg-green-100 text-green-700';
                            } elseif(str_contains($statusLower, 'tolak') || str_contains($statusLower, 'ulang')) {
                                $bg = 'bg-red-100 text-red-700';
                            } else {
                                $bg = 'bg-amber-100 text-amber-700';
                            }
                        @endphp
                        <span class="px-2 py-1 rounded-md text-[9px] font-extrabold uppercase tracking-wider {{ $bg }}">
                            {{ Str::limit($pengajuan->status_saat_ini, 15) }}
                        </span>
                    </div>
                    <h3 class="text-sm font-bold text-gray-900 mb-1 leading-snug line-clamp-2">{{ $pengajuan->perihal }}</h3>
                    <div class="flex items-center gap-1.5 text-[11px] text-gray-500 font-medium mt-3">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        {{ $pengajuan->created_at->format('d M Y') }}
                    </div>
                </a>
            @empty
                <div class="p-8 text-center">
                    <div class="w-12 h-12 bg-gray-50 rounded-2xl flex items-center justify-center mx-auto mb-3 border border-gray-100">
                        <svg class="w-6 h-6 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    </div>
                    <h3 class="text-xs font-bold text-gray-900 mb-1">Belum Ada Pengajuan</h3>
                </div>
            @endforelse
        </div>

        <!-- Desktop View (Table) -->
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[600px]">
                <thead>
                    <tr class="border-b border-gray-100 bg-gray-50/50">
                        <th class="px-6 py-4 text-[11px] font-extrabold text-gray-500 uppercase tracking-wider">Nomor Surat</th>
                        <th class="px-6 py-4 text-[11px] font-extrabold text-gray-500 uppercase tracking-wider">Perihal</th>
                        <th class="px-6 py-4 text-[11px] font-extrabold text-gray-500 uppercase tracking-wider">Tgl Pengajuan</th>
                        <th class="px-6 py-4 text-[11px] font-extrabold text-gray-500 uppercase tracking-wider">Status Posisi</th>
                        <th class="px-6 py-4 text-[11px] font-extrabold text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50/80">
                    @forelse($pengajuansTerbaru as $pengajuan)
                    <tr class="hover:bg-blue-50/30 transition-colors group">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="font-mono text-xs font-bold text-gray-900">{{ $pengajuan->nomor_registrasi }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <p class="text-sm font-bold text-gray-800 line-clamp-1" title="{{ $pengajuan->perihal }}">
                                {{ $pengajuan->perihal }}
                            </p>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center gap-2 text-xs text-gray-500 font-medium">
                                {{ $pengajuan->created_at->format('d M Y') }}
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @php
                                $statusLower = strtolower($pengajuan->status_saat_ini);
                                if(str_contains($statusLower, 'menunggu registrasi')) {
                                    $bg = 'bg-gray-100 text-gray-600 border-gray-200';
                                    $dot = 'bg-gray-400';
                                } elseif(str_contains($statusLower, 'selesai') || str_contains($statusLower, 'penerimaan')) {
                                    $bg = 'bg-green-50 text-green-700 border-green-200';
                                    $dot = 'bg-green-500';
                                } elseif(str_contains($statusLower, 'tolak') || str_contains($statusLower, 'ulang')) {
                                    $bg = 'bg-red-50 text-red-700 border-red-200';
                                    $dot = 'bg-red-500';
                                } else {
                                    $bg = 'bg-amber-50 text-amber-700 border-amber-200';
                                    $dot = 'bg-amber-500 animate-pulse';
                                }
                            @endphp
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-[10px] font-bold border {{ $bg }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $dot }}"></span>
                                {{ Str::limit($pengajuan->status_saat_ini, 20) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <a href="{{ route('pemohon.tracking.show', $pengajuan->id) }}" class="text-[#0052cc] hover:text-blue-800 text-xs font-bold transition-colors">
                                Detail &rarr;
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center justify-center">
                                <div class="w-12 h-12 bg-gray-50 rounded-2xl flex items-center justify-center mb-3 border border-gray-100">
                                    <svg class="w-6 h-6 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                </div>
                                <h3 class="text-sm font-bold text-gray-900 mb-1">Belum Ada Pengajuan</h3>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
