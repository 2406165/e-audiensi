@if($pengajuans->isEmpty())
    <div class="bg-white/80 backdrop-blur-xl rounded-3xl border border-gray-100 p-12 text-center shadow-[0_8px_30px_rgb(0,0,0,0.04)]">
        <div class="w-20 h-20 bg-gray-50 rounded-2xl flex items-center justify-center mx-auto mb-5 border border-gray-100">
            <svg class="w-10 h-10 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
            </svg>
        </div>
        <h3 class="text-lg font-extrabold text-gray-900 mb-2">Tidak Ada Dokumen</h3>
        <p class="text-sm text-gray-500 max-w-sm mx-auto leading-relaxed">
            Belum ada dokumen balasan atau tidak ada data yang cocok dengan pencarian Anda.
        </p>
    </div>
@else
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5 sm:gap-6">
        @foreach($pengajuans as $pengajuan)
            @foreach($pengajuan->dokumenBalasans as $dokumen)
            <div class="bg-white/80 backdrop-blur-xl rounded-3xl border border-gray-100 overflow-hidden shadow-[0_8px_30px_rgb(0,0,0,0.04)] hover:shadow-[0_8px_30px_rgb(0,0,0,0.08)] transition-all group flex flex-col h-full transform hover:-translate-y-1">
                
                <!-- Card Header -->
                <div class="p-5 border-b border-gray-100/50 bg-gradient-to-b from-gray-50/50 to-transparent flex items-start justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-[#0052cc] to-blue-500 text-white flex items-center justify-center flex-shrink-0 shadow-sm group-hover:scale-105 transition-transform">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-sm font-extrabold text-gray-900 line-clamp-1 tracking-tight" title="{{ $dokumen->jenis_surat }}">{{ $dokumen->jenis_surat }}</h3>
                            <div class="flex items-center gap-1 text-[11px] font-bold text-gray-400 mt-1">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                {{ $dokumen->created_at->format('d M Y, H:i') }}
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card Body -->
                <div class="p-6 flex-1 flex flex-col">
                    <div class="mb-5">
                        <p class="text-[10px] font-extrabold text-[#0052cc] uppercase tracking-wider mb-2">Terkait Pengajuan:</p>
                        <p class="text-sm font-bold text-gray-800 break-words leading-relaxed">{{ $pengajuan->perihal }}</p>
                        <p class="text-[11px] text-gray-500 font-mono mt-2 bg-gray-50 inline-block px-2 py-1 rounded-md">{{ $pengajuan->nomor_registrasi }}</p>
                    </div>

                    @if($dokumen->keterangan)
                    <div class="mt-auto bg-blue-50/50 rounded-2xl p-4 border border-blue-100/50">
                        <p class="text-xs font-semibold text-gray-700 italic leading-relaxed">"{{ Str::limit($dokumen->keterangan, 100) }}"</p>
                    </div>
                    @else
                    <div class="mt-auto"></div>
                    @endif
                </div>

                <!-- Card Footer -->
                <div class="p-5 pt-0 mt-auto">
                    <a href="{{ Storage::url($dokumen->file_path) }}" target="_blank" class="w-full flex items-center justify-center gap-2 px-4 py-3 bg-[#0052cc] hover:bg-[#0047b3] text-white rounded-xl text-sm font-extrabold transition-all shadow-md hover:shadow-lg focus:ring-4 focus:ring-blue-500/30 active:scale-[0.98]">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                        </svg>
                        Unduh PDF
                    </a>
                </div>
            </div>
            @endforeach
        @endforeach
    </div>
@endif
