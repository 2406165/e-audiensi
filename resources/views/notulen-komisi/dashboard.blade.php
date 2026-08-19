@extends('layouts.notulen-komisi')
@section('title', 'Dashboard Notulen Komisi')

@section('content')
<div class="space-y-8">
    <div>
        <h1 class="text-2xl font-bold text-gray-900 tracking-tight">Dashboard Notulen Komisi</h1>
        <p class="text-sm text-gray-500 mt-1">Monitor pengecekan jadwal dan keputusan ketersediaan audiensi.</p>
    </div>

    <!-- Banner -->
    <div class="bg-gradient-to-br from-rose-700 to-rose-500 rounded-3xl p-6 md:p-8 text-white shadow-lg shadow-rose-500/20 relative overflow-hidden flex flex-col md:flex-row items-center justify-between gap-6">
        <div class="absolute -top-32 -right-16 w-64 h-64 bg-white opacity-10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-32 -left-16 w-80 h-80 bg-rose-400 opacity-20 rounded-full blur-3xl pointer-events-none"></div>
        <div class="relative z-10 max-w-xl">
            <h2 class="text-2xl md:text-3xl font-extrabold mb-2 tracking-tight">Selamat Datang, Notulen Komisi</h2>
            <p class="text-rose-50 text-base font-medium opacity-90">
                Anda adalah penentu keputusan akhir. Periksa kalender dewan dan tentukan apakah jadwal audiensi tersedia.
            </p>
        </div>
        <div class="relative z-10 flex gap-3 flex-wrap">
            <a href="{{ route('notulen-komisi.tindak-lanjut.index') }}" class="inline-flex items-center gap-2 bg-white text-rose-700 px-5 py-2.5 rounded-xl font-bold shadow-sm hover:shadow-md hover:-translate-y-0.5 hover:bg-gray-50 transition-all duration-300 text-sm group whitespace-nowrap">
                <span>Ambil Keputusan</span>
                <svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
            </a>
            <a href="{{ route('notulen-komisi.jadwal.index') }}" class="inline-flex items-center gap-2 bg-rose-900/40 text-white px-5 py-2.5 rounded-xl font-bold hover:bg-rose-900/60 transition-all duration-300 text-sm whitespace-nowrap">
                <span>Lihat Kalender</span>
            </a>
        </div>
    </div>

    <!-- Metrik Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex items-center gap-4 hover:shadow-md transition-shadow">
            <div class="w-14 h-14 bg-rose-50 text-rose-600 rounded-2xl flex items-center justify-center flex-shrink-0">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500">Menunggu Pengecekan</p>
                <h3 class="text-2xl font-bold text-gray-900">{{ $menungguPengecekan }}</h3>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex items-center gap-4 hover:shadow-md transition-shadow">
            <div class="w-14 h-14 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center flex-shrink-0">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500">Jadwal Disetujui</p>
                <h3 class="text-2xl font-bold text-gray-900">{{ $sudahDisetujui }}</h3>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex items-center gap-4 hover:shadow-md transition-shadow">
            <div class="w-14 h-14 bg-orange-50 text-orange-600 rounded-2xl flex items-center justify-center flex-shrink-0">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M5.07 19H19a2 2 0 001.75-2.75l-7-12a2 2 0 00-3.5 0l-7 12A2 2 0 005.07 19z"></path></svg>
            </div>
            <div>
                <p class="text-sm font-medium text-gray-500">Dilaporkan ke Pimpinan</p>
                <h3 class="text-2xl font-bold text-gray-900">{{ $sudahDilaporkan }}</h3>
            </div>
        </div>
    </div>

    <!-- Tabel Terbaru -->
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-100 bg-gray-50/50 flex justify-between items-center">
            <h3 class="text-lg font-bold text-gray-900">Antrean Pengecekan Terbaru</h3>
            <a href="{{ route('notulen-komisi.tindak-lanjut.index') }}" class="text-sm font-medium text-rose-600 hover:text-rose-700 flex items-center gap-1">
                Lihat Semua <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50/50 border-b border-gray-100 text-xs uppercase tracking-wider text-gray-500 font-semibold">
                        <th class="px-6 py-4">Pemohon</th>
                        <th class="px-6 py-4">Perihal</th>
                        <th class="px-6 py-4">Tanggal Masuk</th>
                        <th class="px-6 py-4">Status Keputusan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($pengajuans as $item)
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-rose-100 flex items-center justify-center text-rose-600 font-bold text-xs">{{ substr($item->user->name, 0, 1) }}</div>
                                <span class="font-semibold text-gray-900 text-sm">{{ $item->user->name }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-700 font-medium">{{ Str::limit($item->perihal, 40) }}</td>
                        <td class="px-6 py-4 text-sm text-gray-500">{{ $item->created_at->format('d M Y') }}</td>
                        <td class="px-6 py-4">
                            @if($item->status_saat_ini === 'Pengecekan Jadwal')
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-rose-50 text-rose-700 border border-rose-200">Menunggu Keputusan</span>
                            @elseif($item->status_saat_ini === 'Disetujui')
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">Jadwal Cocok ✓</span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-orange-50 text-orange-700 border border-orange-200">Bentrok → ke Pimpinan</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="px-6 py-8 text-center text-gray-500">Belum ada aktivitas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
