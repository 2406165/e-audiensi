@extends('layouts.sekwan')
@section('title', 'Dashboard Sekwan')

@section('content')
<div class="space-y-8">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 tracking-tight">Dashboard Sekwan</h1>
            <p class="text-sm text-gray-500 mt-1">Pantau disposisi masuk dan teruskan ke Kepala Bagian Umum.</p>
        </div>
    </div>

    <!-- Banner -->
    <div class="bg-gradient-to-br from-teal-700 to-teal-500 rounded-3xl p-6 md:p-8 text-white shadow-lg shadow-teal-500/20 relative overflow-hidden flex flex-col items-center justify-center text-center gap-5">
        <div class="absolute -top-32 -right-16 w-64 h-64 bg-white opacity-10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-32 -left-16 w-80 h-80 bg-teal-400 opacity-20 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10 max-w-2xl flex flex-col items-center">
            <h2 class="text-2xl md:text-3xl font-extrabold mb-2 tracking-tight">
                Selamat Datang, Sekretaris Dewan
            </h2>
            <p class="text-teal-50 text-base font-medium opacity-90 max-w-xl mx-auto">
                Terima disposisi instruksi dari Pimpinan dan teruskan ke Kepala Bagian Umum secara hierarkis.
            </p>
        </div>

        <div class="relative z-10 flex-shrink-0 mt-2 flex gap-4">
            <a href="{{ route('sekwan.disposisi.index') }}" class="inline-flex items-center justify-center gap-2 bg-white text-teal-700 px-6 py-3 rounded-xl font-bold shadow-[0_4px_15px_rgb(0,0,0,0.1)] hover:shadow-[0_8px_25px_rgb(0,0,0,0.15)] hover:-translate-y-0.5 hover:bg-gray-50 transition-all duration-300 text-sm group whitespace-nowrap">
                <span>Lihat Disposisi Masuk</span>
                <svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
            </a>
        </div>
    </div>

    <!-- Metrik Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        <!-- Butuh Diteruskan -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex items-center gap-4 hover:shadow-md transition-shadow">
            <div class="w-14 h-14 bg-teal-50 text-teal-600 rounded-2xl flex items-center justify-center flex-shrink-0">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500">Menunggu Diteruskan</p>
                <h3 class="text-2xl font-bold text-gray-900">{{ $butuhDiteruskan }}</h3>
            </div>
        </div>

        <!-- Sudah Diteruskan -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex items-center gap-4 hover:shadow-md transition-shadow">
            <div class="w-14 h-14 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center flex-shrink-0">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500">Sudah Diteruskan ke Kabag</p>
                <h3 class="text-2xl font-bold text-gray-900">{{ $sudahDiteruskan }}</h3>
            </div>
        </div>
    </div>

    <!-- Tabel 5 Pengajuan Terbaru -->
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-100 bg-gray-50/50 flex justify-between items-center">
            <h3 class="text-lg font-bold text-gray-900">Antrean Disposisi Terbaru</h3>
            <a href="{{ route('sekwan.disposisi.index') }}" class="text-sm font-medium text-teal-600 hover:text-teal-700 flex items-center gap-1">
                Lihat Semua
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50/50 border-b border-gray-100 text-xs uppercase tracking-wider text-gray-500 font-semibold">
                        <th class="px-6 py-4">Instansi / Pemohon</th>
                        <th class="px-6 py-4">Perihal</th>
                        <th class="px-6 py-4">Tanggal</th>
                        <th class="px-6 py-4">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($pengajuans as $item)
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-teal-100 flex items-center justify-center text-teal-600 font-bold text-xs">
                                    {{ substr($item->user->name, 0, 1) }}
                                </div>
                                <span class="font-semibold text-gray-900">{{ $item->user->name }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-700 font-medium">{{ Str::limit($item->perihal, 40) }}</td>
                        <td class="px-6 py-4 text-sm text-gray-500">{{ $item->updated_at->format('d M Y') }}</td>
                        <td class="px-6 py-4">
                            @if($item->status_saat_ini === 'Disposisi Sekwan')
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-teal-50 text-teal-700 border border-teal-200">
                                    {{ $item->status_saat_ini }}
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-gray-50 text-gray-600 border border-gray-200">
                                    <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    Telah Diteruskan
                                </span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-8 text-center text-gray-500">
                            <div class="flex flex-col items-center justify-center">
                                <svg class="w-12 h-12 text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                                <p>Belum ada disposisi masuk.</p>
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
