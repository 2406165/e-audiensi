@extends('layouts.sekwan')
@section('title', 'Disposisi Masuk')

@section('content')
<div class="space-y-6">

    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 tracking-tight">Disposisi Masuk</h1>
            <p class="text-sm text-gray-500 mt-1">Terima instruksi Pimpinan dan teruskan ke Kepala Bagian Umum.</p>
        </div>
    </div>

    <!-- Filter & Search Bar -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
        <form method="GET" action="{{ route('sekwan.disposisi.index') }}" class="flex flex-col sm:flex-row gap-3">
            <div class="relative flex-1">
                <div class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>
                <input type="text" name="search" value="{{ request('search') }}"
                       class="block w-full pl-10 pr-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-teal-500 bg-gray-50"
                       placeholder="Cari perihal, nomor surat, atau nama...">
            </div>

            <select name="bulan" class="text-sm border border-gray-200 rounded-xl px-3 py-2.5 focus:ring-2 focus:ring-teal-500 focus:border-teal-500 bg-gray-50">
                <option value="">Semua Bulan</option>
                @foreach(range(1,12) as $bulan)
                    <option value="{{ $bulan }}" {{ request('bulan') == $bulan ? 'selected' : '' }}>
                        {{ DateTime::createFromFormat('!m', $bulan)->format('F') }}
                    </option>
                @endforeach
            </select>

            <select name="tahun" class="text-sm border border-gray-200 rounded-xl px-3 py-2.5 focus:ring-2 focus:ring-teal-500 focus:border-teal-500 bg-gray-50">
                <option value="">Semua Tahun</option>
                @foreach(range(date('Y'), date('Y') - 5) as $tahun)
                    <option value="{{ $tahun }}" {{ request('tahun') == $tahun ? 'selected' : '' }}>{{ $tahun }}</option>
                @endforeach
            </select>

            <button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 bg-teal-600 text-white text-sm font-semibold rounded-xl hover:bg-teal-700 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L13 13.414V19a1 1 0 01-.553.894l-4 2A1 1 0 017 21v-7.586L3.293 6.707A1 1 0 013 6V4z"></path></svg>
                Filter
            </button>
            @if(request()->hasAny(['search','bulan','tahun']))
                <a href="{{ route('sekwan.disposisi.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-gray-100 text-gray-600 text-sm font-semibold rounded-xl hover:bg-gray-200 transition-colors">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <!-- Tabel Disposisi -->
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-100 bg-gray-50/50">
            <h3 class="text-base font-bold text-gray-900">Daftar Disposisi Masuk</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50/50 border-b border-gray-100 text-xs uppercase tracking-wider text-gray-500 font-semibold">
                        <th class="px-6 py-4">No. Surat</th>
                        <th class="px-6 py-4">Pemohon</th>
                        <th class="px-6 py-4">Perihal</th>
                        <th class="px-6 py-4">Tanggal Masuk</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($pengajuans as $item)
                    <tr class="{{ $item->status_saat_ini !== 'Disposisi Sekwan' ? 'opacity-70 bg-gray-50/30' : '' }} hover:bg-gray-50/50 transition-colors">
                        <td class="px-6 py-4 font-medium text-gray-900">{{ $item->nomor_surat_masuk ?? '-' }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ $item->user->name }}</td>
                        <td class="px-6 py-4">
                            <p class="text-gray-900 font-medium line-clamp-1">{{ $item->perihal }}</p>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">{{ $item->created_at->format('d M Y') }}</td>
                        <td class="px-6 py-4">
                            @if($item->status_saat_ini === 'Disposisi Sekwan')
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-teal-100 text-teal-800">
                                    Perlu Diteruskan
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-600">
                                    {{ $item->status_saat_ini }}
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right" x-data="{ showModal: false }">
                            @if($item->status_saat_ini === 'Disposisi Sekwan')
                                <button @click="showModal = true"
                                        class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium text-teal-700 bg-teal-100 rounded-lg hover:bg-teal-200 transition-colors">
                                    Teruskan ke Kabag
                                </button>

                                <!-- Modal Konfirmasi -->
                                <template x-teleport="body">
                                    <div x-show="showModal" style="display: none;" class="fixed inset-0 z-[100] flex items-center justify-center p-4">
                                        <div x-show="showModal"
                                             x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                                             x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                                             class="absolute inset-0 bg-gray-900/75 backdrop-blur-sm" @click="showModal = false"></div>

                                        <div x-show="showModal"
                                             x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                                             x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:scale-95"
                                             class="relative z-10 w-full max-w-md bg-white rounded-2xl shadow-2xl p-6 text-left">

                                            <div class="flex items-center gap-4 mb-5 pb-4 border-b border-gray-100">
                                                <div class="w-12 h-12 bg-teal-50 text-teal-600 rounded-xl flex items-center justify-center flex-shrink-0">
                                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path></svg>
                                                </div>
                                                <div>
                                                    <h3 class="text-lg font-bold text-gray-900">Konfirmasi Disposisi</h3>
                                                    <p class="text-sm text-gray-500">Teruskan ke Kepala Bagian Umum</p>
                                                </div>
                                                <button @click="showModal = false" class="ml-auto text-gray-400 hover:text-gray-500 focus:outline-none">
                                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                                </button>
                                            </div>

                                            <div class="bg-gray-50 p-4 rounded-xl border border-gray-100 mb-5">
                                                <p class="text-xs text-gray-500 mb-1">Perihal Pengajuan:</p>
                                                <p class="text-sm font-semibold text-gray-900">{{ $item->perihal }}</p>
                                            </div>

                                            <div class="p-3 bg-teal-50 text-teal-800 rounded-lg text-sm mb-5 font-medium flex items-center gap-2">
                                                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                Tindakan ini akan meneruskan disposisi secara hierarki dari Sekwan ke Kepala Bagian Umum dan tidak dapat dibatalkan.
                                            </div>

                                            <form action="{{ route('sekwan.disposisi.forward', $item->id) }}" method="POST">
                                                @csrf
                                                <div class="flex gap-3 justify-end">
                                                    <button type="button" @click="showModal = false"
                                                            class="px-4 py-2 text-sm font-bold text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-xl transition-colors">
                                                        Batal
                                                    </button>
                                                    <button type="submit"
                                                            class="px-6 py-2 text-sm font-bold text-white bg-teal-600 hover:bg-teal-700 rounded-xl shadow-sm transition-colors">
                                                        Ya, Teruskan ke Kabag Umum
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </template>
                            @else
                                <button disabled class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium text-gray-500 bg-gray-100 rounded-lg cursor-not-allowed">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    Telah Diteruskan
                                </button>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center justify-center">
                                <svg class="w-14 h-14 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                                <p class="text-gray-500 font-medium">Belum ada disposisi masuk.</p>
                                <p class="text-gray-400 text-sm mt-1">Disposisi akan muncul setelah TU mendistribusikan surat dari Pimpinan.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($pengajuans->hasPages())
        <div class="px-6 py-4 border-t border-gray-100">
            {{ $pengajuans->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
