@extends('layouts.kabag-umum')
@section('title', 'Dashboard Kabag Umum')

@section('content')
<div class="space-y-8">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 tracking-tight">Dashboard Kabag Umum</h1>
            <p class="text-sm text-gray-500 mt-1">Pantau disposisi masuk dan instruksi penjadwalan ulang.</p>
        </div>
    </div>

    <!-- Banner -->
    <div class="bg-gradient-to-br from-amber-700 to-amber-500 rounded-3xl p-6 md:p-8 text-white shadow-lg shadow-amber-500/20 relative overflow-hidden flex flex-col md:flex-row items-center justify-between gap-6">
        <div class="absolute -top-32 -right-16 w-64 h-64 bg-white opacity-10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-32 -left-16 w-80 h-80 bg-amber-400 opacity-20 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10 max-w-xl">
            <h2 class="text-2xl md:text-3xl font-extrabold mb-2 tracking-tight">Selamat Datang, Kepala Bagian Umum</h2>
            <p class="text-amber-50 text-base font-medium opacity-90">
                Koordinasikan disposisi ke Notulen Komisi dan tangani instruksi penjadwalan ulang dari Pimpinan.
            </p>
        </div>

        <div class="relative z-10 flex gap-3 flex-wrap">
            <a href="{{ route('kabag-umum.disposisi.index') }}" class="inline-flex items-center gap-2 bg-white text-amber-700 px-5 py-2.5 rounded-xl font-bold shadow-sm hover:shadow-md hover:-translate-y-0.5 hover:bg-gray-50 transition-all duration-300 text-sm group whitespace-nowrap">
                <span>Lihat Disposisi</span>
                <svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
            </a>
            <a href="{{ route('kabag-umum.reschedule.index') }}" class="inline-flex items-center gap-2 bg-amber-900/40 text-white px-5 py-2.5 rounded-xl font-bold hover:bg-amber-900/60 transition-all duration-300 text-sm whitespace-nowrap">
                <span>Instruksi Jadwal Ulang</span>
            </a>
        </div>
    </div>

    <!-- Metrik Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex items-center gap-4 hover:shadow-md transition-shadow">
            <div class="w-14 h-14 bg-amber-50 text-amber-600 rounded-2xl flex items-center justify-center flex-shrink-0">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500">Disposisi Perlu Diteruskan</p>
                <h3 class="text-2xl font-bold text-gray-900">{{ $butuhDisposisi }}</h3>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex items-center gap-4 hover:shadow-md transition-shadow">
            <div class="w-14 h-14 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center flex-shrink-0">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500">Sudah ke Notulen Komisi</p>
                <h3 class="text-2xl font-bold text-gray-900">{{ $sudahDiteruskan }}</h3>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex items-center gap-4 hover:shadow-md transition-shadow">
            <div class="w-14 h-14 bg-rose-50 text-rose-600 rounded-2xl flex items-center justify-center flex-shrink-0">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500">Instruksi Jadwal Ulang</p>
                <h3 class="text-2xl font-bold text-gray-900">{{ $butuhReschedule }}</h3>
            </div>
        </div>
    </div>

    <!-- Tabel Terbaru -->
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-100 bg-gray-50/50 flex justify-between items-center">
            <h3 class="text-lg font-bold text-gray-900">Aktivitas Terbaru</h3>
            <a href="{{ route('kabag-umum.disposisi.index') }}" class="text-sm font-medium text-amber-600 hover:text-amber-700 flex items-center gap-1">
                Lihat Semua <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50/50 border-b border-gray-100 text-xs uppercase tracking-wider text-gray-500 font-semibold">
                        <th class="px-6 py-4">Pemohon</th>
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
                                <div class="w-8 h-8 rounded-full bg-amber-100 flex items-center justify-center text-amber-600 font-bold text-xs">{{ substr($item->user->name, 0, 1) }}</div>
                                <span class="font-semibold text-gray-900 text-sm">{{ $item->user->name }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-700 font-medium">{{ Str::limit($item->perihal, 40) }}</td>
                        <td class="px-6 py-4 text-sm text-gray-500">{{ $item->updated_at->format('d M Y') }}</td>
                        <td class="px-6 py-4">
                            @php
                                $statusColor = match($item->status_saat_ini) {
                                    'Disposisi Kabag Umum' => 'bg-amber-50 text-amber-700 border-amber-200',
                                    'Arahan Penjadwalan Ulang' => 'bg-rose-50 text-rose-700 border-rose-200',
                                    default => 'bg-gray-50 text-gray-600 border-gray-200',
                                };
                            @endphp
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium border {{ $statusColor }}">
                                {{ $item->status_saat_ini }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-8 text-center text-gray-500">
                            <svg class="w-12 h-12 text-gray-300 mb-3 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                            <p>Belum ada aktivitas.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
