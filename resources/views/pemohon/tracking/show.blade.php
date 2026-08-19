@extends('layouts.pemohon')
@section('title', 'Detail Pelacakan Surat')

@section('content')
<div class="space-y-6 pb-10 max-w-5xl mx-auto">
    
    <!-- Header with Back Button -->
    <div class="flex items-center gap-4 mb-6">
        <a href="{{ route('pemohon.tracking.index') }}" class="p-2 rounded-full hover:bg-gray-200 text-gray-500 transition-colors">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-gray-900 tracking-tight">Detail Pelacakan Surat</h1>
            <p class="text-sm text-gray-500 font-mono mt-0.5">{{ $pengajuan->nomor_registrasi }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Kolom Kiri: Detail Pengajuan -->
        <div class="lg:col-span-1 space-y-6">
            <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm">
                <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-4 border-b border-gray-100 pb-3">Informasi Surat</h3>
                
                <div class="space-y-4">
                    <div>
                        <p class="text-xs text-gray-500 font-medium mb-1">Perihal Audiensi</p>
                        <p class="text-sm font-bold text-gray-900">{{ $pengajuan->perihal }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 font-medium mb-1">Deskripsi Singkat</p>
                        <p class="text-sm text-gray-800 leading-relaxed bg-gray-50 p-3 rounded-xl border border-gray-100">{{ $pengajuan->deskripsi }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 font-medium mb-1">Status Terkini</p>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-blue-50 text-blue-700 border border-blue-200 mt-1">
                            {{ $pengajuan->status_saat_ini }}
                        </span>
                    </div>
                    @if($pengajuan->jadwal_pelaksanaan)
                    <div>
                        <p class="text-xs text-gray-500 font-medium mb-1">Jadwal Pelaksanaan</p>
                        <div class="flex items-center gap-2 text-sm font-bold text-green-700 bg-green-50 p-2.5 rounded-xl border border-green-200 mt-1">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            {{ $pengajuan->jadwal_pelaksanaan->format('d F Y, H:i') }} WIB
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Tautan Unduh Surat Pemohon -->
            <a href="{{ Storage::url($pengajuan->file_permohonan) }}" target="_blank" class="w-full flex items-center justify-center gap-2 px-4 py-3 bg-white border border-gray-200 hover:bg-gray-50 hover:border-gray-300 text-gray-700 rounded-2xl text-sm font-bold transition-all shadow-sm">
                <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                Lihat PDF Permohonan Saya
            </a>

            <!-- Tahapan Birokrasi Indikator -->
            <div class="bg-white rounded-2xl border border-gray-200 p-6 shadow-sm">
                <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-4 border-b border-gray-100 pb-3">Posisi Saat Ini</h3>
                
                @php
                    $statusLower = strtolower($pengajuan->status_saat_ini);
                    
                    $tahapan = [
                        1 => ['title' => 'Registrasi TU', 'active' => false, 'done' => false, 'rejected' => false],
                        2 => ['title' => 'Disposisi Pimpinan', 'active' => false, 'done' => false, 'rejected' => false],
                        3 => ['title' => 'Disposisi Sekwan', 'active' => false, 'done' => false, 'rejected' => false],
                        4 => ['title' => 'Tindak Lanjut Kabag', 'active' => false, 'done' => false, 'rejected' => false],
                    ];

                    $isTahap1 = str_contains($statusLower, 'tahap 1') || str_contains($statusLower, 'menunggu registrasi');
                    $isTahap2 = str_contains($statusLower, 'tahap 2') || str_contains($statusLower, 'menelaah');
                    $isTahap3 = str_contains($statusLower, 'tahap 3') || str_contains($statusLower, 'sekwan');
                    $isTahap4 = str_contains($statusLower, 'tahap 4') || str_contains($statusLower, 'kabag') || str_contains($statusLower, 'jadwal') || str_contains($statusLower, 'setuju');

                    if ($isTahap1) {
                        $tahapan[1]['active'] = true;
                        if (str_contains($statusLower, 'tolak') || str_contains($statusLower, 'ulang') || str_contains($statusLower, 'kembali')) {
                            $tahapan[1]['rejected'] = true;
                            $tahapan[1]['active'] = false;
                        }
                    } elseif ($isTahap2) {
                        $tahapan[1]['done'] = true;
                        $tahapan[2]['active'] = true;
                        if (str_contains($statusLower, 'tolak') || str_contains($statusLower, 'kembali')) {
                            $tahapan[2]['rejected'] = true;
                            $tahapan[2]['active'] = false;
                        }
                    } elseif ($isTahap3) {
                        $tahapan[1]['done'] = true;
                        $tahapan[2]['done'] = true;
                        $tahapan[3]['active'] = true;
                        if (str_contains($statusLower, 'tolak') || str_contains($statusLower, 'kembali')) {
                            $tahapan[3]['rejected'] = true;
                            $tahapan[3]['active'] = false;
                        }
                    } elseif ($isTahap4 && !str_contains($statusLower, 'selesai')) {
                        $tahapan[1]['done'] = true;
                        $tahapan[2]['done'] = true;
                        $tahapan[3]['done'] = true;
                        $tahapan[4]['active'] = true;
                        if (str_contains($statusLower, 'tolak') || str_contains($statusLower, 'ulang') || str_contains($statusLower, 'kembali')) {
                            $tahapan[4]['rejected'] = true;
                            $tahapan[4]['active'] = false;
                        }
                    } elseif (str_contains($statusLower, 'selesai') || str_contains($statusLower, 'penerimaan')) {
                        $tahapan[1]['done'] = true;
                        $tahapan[2]['done'] = true;
                        $tahapan[3]['done'] = true;
                        $tahapan[4]['done'] = true;
                    } elseif (str_contains($statusLower, 'tolak')) {
                        $lastTahap = $pengajuan->trackings->last()->tahap ?? '';
                        if (str_contains(strtolower($lastTahap), 'tu')) { $tahapan[1]['rejected'] = true; }
                        elseif (str_contains(strtolower($lastTahap), 'pimpinan')) { $tahapan[1]['done']=true; $tahapan[2]['rejected'] = true; }
                        elseif (str_contains(strtolower($lastTahap), 'sekwan')) { $tahapan[1]['done']=true; $tahapan[2]['done']=true; $tahapan[3]['rejected'] = true; }
                        else { $tahapan[1]['done']=true; $tahapan[2]['done']=true; $tahapan[3]['done']=true; $tahapan[4]['rejected'] = true; }
                    }
                @endphp

                <div class="space-y-4">
                    @foreach($tahapan as $num => $t)
                        @php
                            if($t['done']) {
                                $color = 'text-blue-600 bg-blue-50 border-blue-200';
                                $icon = '<svg class="w-4 h-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>';
                            } elseif($t['rejected']) {
                                $color = 'text-red-600 bg-red-50 border-red-200';
                                $icon = '<svg class="w-4 h-4 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"></path></svg>';
                            } elseif($t['active']) {
                                $color = 'text-green-600 bg-green-50 border-green-300 ring-4 ring-green-50 shadow-sm';
                                $icon = '<div class="w-2.5 h-2.5 rounded-full bg-green-500 animate-pulse"></div>';
                            } else {
                                $color = 'text-gray-400 bg-gray-50 border-gray-200';
                                $icon = '<div class="w-2 h-2 rounded-full bg-gray-300"></div>';
                            }
                        @endphp
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full border flex items-center justify-center flex-shrink-0 transition-all duration-300 {{ $color }}">
                                {!! $icon !!}
                            </div>
                            <div class="flex-1">
                                <p class="text-sm font-bold {{ $t['done'] || $t['active'] || $t['rejected'] ? 'text-gray-900' : 'text-gray-400' }}">{{ $t['title'] }}</p>
                                <p class="text-xs {{ $t['done'] ? 'text-blue-600' : ($t['active'] ? 'text-green-600 font-bold' : ($t['rejected'] ? 'text-red-600 font-bold' : 'text-gray-400')) }}">
                                    {{ $t['done'] ? 'Terlewati (ACC)' : ($t['active'] ? 'Sedang Diproses' : ($t['rejected'] ? 'Ditolak/Dikembalikan' : 'Menunggu')) }}
                                </p>
                            </div>
                        </div>
                        
                        @if(!$loop->last)
                            <div class="w-px h-6 bg-gray-100 ml-4 my-1"></div>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Vertical Timeline -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl border border-gray-200 p-6 sm:p-8 shadow-sm">
                <h2 class="text-lg font-bold text-gray-900 mb-6 flex items-center gap-2">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                    Alur Pergerakan Surat
                </h2>

                <div class="relative pl-3">
                    <!-- Garis vertikal penghubung -->
                    <div class="absolute top-4 bottom-4 left-[1.3rem] w-px bg-gray-200"></div>

                    <div class="space-y-8">
                        @foreach($pengajuan->trackings as $index => $track)
                            @php
                                $isLast = $loop->last;
                                // Menentukan ikon dan warna berdasarkan status
                                $statusLower = strtolower($track->status);
                                $isSelesai = str_contains($statusLower, 'selesai') || str_contains($statusLower, 'penerimaan');
                                $isDitolak = str_contains($statusLower, 'tolak') || str_contains($statusLower, 'ulang') || str_contains($statusLower, 'kembali');
                                
                                if($isDitolak) {
                                    $iconColor = 'text-red-600';
                                    $bgIcon = 'bg-red-100';
                                    $borderColor = 'border-red-200';
                                    $icon = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>';
                                } elseif($isSelesai) {
                                    $iconColor = 'text-blue-600';
                                    $bgIcon = 'bg-blue-100';
                                    $borderColor = 'border-blue-200';
                                    $icon = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>';
                                } else {
                                    if ($isLast) {
                                        // Aktif (Sedang Diproses)
                                        $iconColor = 'text-green-600';
                                        $bgIcon = 'bg-green-100';
                                        $borderColor = 'border-green-200';
                                        $icon = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>';
                                    } else {
                                        // Terlewati / Selesai (Biru)
                                        $iconColor = 'text-blue-600';
                                        $bgIcon = 'bg-blue-100';
                                        $borderColor = 'border-blue-200';
                                        $icon = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>';
                                    }
                                }
                            @endphp
                            <div class="relative flex items-start gap-4 {{ $isLast ? 'opacity-100' : 'opacity-70 hover:opacity-100 transition-opacity' }}">
                                <!-- Lingkaran Ikon -->
                                <div class="relative z-10 w-10 h-10 rounded-full {{ $bgIcon }} {{ $iconColor }} border-2 {{ $borderColor }} flex items-center justify-center flex-shrink-0 bg-white ring-4 ring-white">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        {!! $icon !!}
                                    </svg>
                                </div>
                                
                                <!-- Konten Timeline -->
                                <div class="flex-1 pt-1.5 pb-2">
                                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1 mb-1">
                                        <h4 class="text-sm font-bold text-gray-900">{{ $track->tahap }}</h4>
                                        <span class="text-xs font-medium text-gray-500 whitespace-nowrap bg-gray-100 px-2 py-0.5 rounded-md">
                                            {{ $track->created_at->format('d M Y, H:i') }}
                                        </span>
                                    </div>
                                    <p class="text-sm font-semibold {{ $isLast ? 'text-gray-800' : 'text-gray-600' }}">{{ $track->status }}</p>
                                    
                                    @if($track->catatan)
                                        <div class="mt-2.5 p-3 bg-gray-50 rounded-xl border border-gray-100 text-sm text-gray-600 leading-relaxed">
                                            <span class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Catatan/Arahan:</span>
                                            {{ $track->catatan }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            
            <!-- Dokumen Balasan jika ada -->
            @if($pengajuan->dokumenBalasans && $pengajuan->dokumenBalasans->count() > 0)
            <div class="mt-6 bg-gradient-to-r from-blue-700 to-blue-800 rounded-2xl p-6 shadow-md text-white">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center backdrop-blur-sm">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold">Surat Balasan Tersedia</h3>
                        <p class="text-sm text-blue-100">Sekretariat DPRD telah mengunggah balasan untuk Anda.</p>
                    </div>
                </div>
                
                <div class="space-y-3">
                    @foreach($pengajuan->dokumenBalasans as $dokumen)
                        <div class="flex items-center justify-between bg-white/10 p-3 rounded-xl border border-white/20">
                            <div>
                                <p class="text-sm font-bold">{{ $dokumen->jenis_surat }}</p>
                                <p class="text-xs text-blue-200">{{ $dokumen->created_at->format('d M Y') }}</p>
                            </div>
                            <a href="{{ Storage::url($dokumen->file_path) }}" target="_blank" class="px-4 py-2 bg-white text-blue-800 hover:bg-blue-50 text-xs font-bold rounded-lg transition-colors shadow-sm">
                                Unduh Dokumen
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>

    </div>
</div>
@endsection
