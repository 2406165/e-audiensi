@extends('layouts.pimpinan')
@section('title', 'Dashboard Pimpinan')

@section('content')
<div class="space-y-8">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 tracking-tight">Dashboard Pimpinan</h1>
            <p class="text-sm text-gray-500 mt-1">Pantau ringkasan statistik dan aktivitas penelaahan terbaru.</p>
        </div>
    </div>

    <!-- Banner -->
    <div class="bg-gradient-to-br from-indigo-700 to-indigo-500 rounded-3xl p-6 md:p-8 text-white shadow-lg shadow-indigo-500/20 relative overflow-hidden flex flex-col items-center justify-center text-center gap-5">
        <!-- Decorative Background Elements -->
        <div class="absolute -top-32 -right-16 w-64 h-64 bg-white opacity-10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-32 -left-16 w-80 h-80 bg-indigo-400 opacity-20 rounded-full blur-3xl pointer-events-none"></div>
        
        <div class="relative z-10 max-w-2xl flex flex-col items-center">
            <h2 class="text-2xl md:text-3xl font-extrabold mb-2 tracking-tight">
                Selamat Datang di Portal Pimpinan
            </h2>
            <p class="text-indigo-50 text-base font-medium opacity-90 max-w-xl mx-auto">
                Lakukan penelaahan surat audiensi dan berikan instruksi disposisi secara efisien.
            </p>
        </div>
        
        <div class="relative z-10 flex-shrink-0 mt-2 flex gap-4">
            <a href="{{ route('pimpinan.disposisi.index') }}" class="inline-flex items-center justify-center gap-2 bg-white text-indigo-700 px-6 py-3 rounded-xl font-bold shadow-[0_4px_15px_rgb(0,0,0,0.1)] hover:shadow-[0_8px_25px_rgb(0,0,0,0.15)] hover:-translate-y-0.5 hover:bg-gray-50 transition-all duration-300 text-sm group whitespace-nowrap">
                <span>Telaah Surat</span>
                <svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
            </a>
        </div>
    </div>

    <!-- Metrik Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        
        <!-- Butuh Telaah -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex items-center gap-4 hover:shadow-md transition-shadow">
            <div class="w-14 h-14 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center flex-shrink-0">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500">Menunggu Telaah Pimpinan</p>
                <h3 class="text-2xl font-bold text-gray-900">{{ $butuhTelaah }}</h3>
            </div>
        </div>

        <!-- Butuh Arahan Ulang -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex items-center gap-4 hover:shadow-md transition-shadow">
            <div class="w-14 h-14 bg-rose-50 text-rose-600 rounded-2xl flex items-center justify-center flex-shrink-0">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500">Laporan Jadwal Bentrok</p>
                <h3 class="text-2xl font-bold text-gray-900">{{ $butuhArahanUlang }}</h3>
            </div>
        </div>

        <!-- Selesai Ditelaah -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex items-center gap-4 hover:shadow-md transition-shadow">
            <div class="w-14 h-14 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center flex-shrink-0">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500">Selesai Ditelaah</p>
                <h3 class="text-2xl font-bold text-gray-900">{{ $selesaiDitelaah }}</h3>
            </div>
        </div>

    </div>

    <!-- Tabel 5 Pengajuan Terbaru -->
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-100 bg-gray-50/50 flex justify-between items-center">
            <h3 class="text-lg font-bold text-gray-900">Antrean Aktif Pimpinan</h3>
            <a href="{{ route('pimpinan.disposisi.index') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-700 flex items-center gap-1">
                Lihat Semua
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50/50 border-b border-gray-100 text-xs uppercase tracking-wider text-gray-500 font-semibold">
                        <th class="px-6 py-4">Instansi</th>
                        <th class="px-6 py-4">Perihal</th>
                        <th class="px-6 py-4">Tanggal Masuk</th>
                        <th class="px-6 py-4">Status / Keterangan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($pengajuans as $item)
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center text-gray-500 font-bold text-xs">
                                    {{ substr($item->user->name, 0, 1) }}
                                </div>
                                <span class="font-semibold text-gray-900">{{ $item->user->name }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-700 font-medium">
                            {{ Str::limit($item->perihal, 40) }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">
                            {{ $item->updated_at->format('d M Y') }}
                        </td>
                        <td class="px-6 py-4">
                            @if(in_array($item->status_saat_ini, ['Menelaah Surat Masuk', 'Arahan Penjadwalan Ulang']))
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium border
                                    {{ $item->status_saat_ini === 'Menelaah Surat Masuk' ? 'bg-indigo-50 text-indigo-700 border-indigo-200' : 
                                      'bg-rose-50 text-rose-700 border-rose-200' }}">
                                    {{ $item->status_saat_ini }}
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium border bg-gray-50 text-gray-600 border-gray-200">
                                    <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                    Selesai Ditelaah
                                </span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-8 text-center text-gray-500">
                            <div class="flex flex-col items-center justify-center">
                                <svg class="w-12 h-12 text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                                <p>Belum ada antrean tugas aktif.</p>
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
