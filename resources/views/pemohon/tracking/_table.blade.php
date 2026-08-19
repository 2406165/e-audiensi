<div>
    <!-- Mobile View (Cards) -->
    <div class="block md:hidden divide-y divide-gray-50">
        @forelse($pengajuans as $pengajuan)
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
                <div class="w-16 h-16 bg-gray-50 rounded-2xl flex items-center justify-center mx-auto mb-3 border border-gray-100">
                    <svg class="w-8 h-8 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                </div>
                <h3 class="text-sm font-bold text-gray-900 mb-1">Tidak Ditemukan</h3>
                <p class="text-xs text-gray-500 max-w-[200px] mx-auto">Data riwayat pengajuan tidak ditemukan untuk filter ini.</p>
            </div>
        @endforelse
    </div>

    <!-- Desktop View (Table) -->
    <div class="hidden md:block w-full">
        <table class="w-full text-left border-collapse min-w-[800px]">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-200">
                    <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">No. Registrasi</th>
                    <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Perihal Audiensi</th>
                    <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Tanggal Kirim</th>
                    <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Status Posisi</th>
                    <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($pengajuans as $pengajuan)
                <tr class="hover:bg-blue-50/30 transition-colors group">
                    <td class="px-6 py-5 whitespace-nowrap">
                        <span class="font-mono text-sm font-bold text-gray-900">{{ $pengajuan->nomor_registrasi }}</span>
                    </td>
                    <td class="px-6 py-5">
                        <p class="text-sm font-bold text-gray-800 line-clamp-1" title="{{ $pengajuan->perihal }}">
                            {{ $pengajuan->perihal }}
                        </p>
                    </td>
                    <td class="px-6 py-5 whitespace-nowrap">
                        <div class="flex items-center gap-2 text-sm text-gray-500 font-medium">
                            <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            {{ $pengajuan->created_at->format('d M Y') }}
                        </div>
                    </td>
                    <td class="px-6 py-5 whitespace-nowrap">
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
                                // Tahap 2, 3, 4, 5 (Diproses)
                                $bg = 'bg-amber-50 text-amber-700 border-amber-200';
                                $dot = 'bg-amber-500 animate-pulse';
                            }
                        @endphp
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold border {{ $bg }}">
                            <span class="w-1.5 h-1.5 rounded-full {{ $dot }}"></span>
                            {{ $pengajuan->status_saat_ini }}
                        </span>
                    </td>
                    <td class="px-6 py-5 whitespace-nowrap text-right">
                        <a href="{{ route('pemohon.tracking.show', $pengajuan->id) }}" class="inline-flex items-center gap-1.5 px-3 py-2 bg-white border border-gray-200 hover:border-blue-300 hover:bg-blue-50 text-blue-600 rounded-lg text-xs font-bold transition-all shadow-sm">
                            Lacak Detail
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-20 text-center">
                        <div class="flex flex-col items-center justify-center">
                            <div class="w-16 h-16 bg-gray-50 rounded-2xl flex items-center justify-center mb-5 border border-gray-100">
                                <svg class="w-8 h-8 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                            </div>
                            <h3 class="text-base font-bold text-gray-900 mb-2">Tidak Ditemukan</h3>
                            <p class="text-sm text-gray-500 max-w-sm mx-auto leading-relaxed">
                                Data riwayat pengajuan tidak ditemukan untuk filter ini.
                            </p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
