@extends('layouts.tu')
@section('title', 'Kelola Surat Masuk')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Kelola Surat Masuk</h1>
            <p class="text-sm text-gray-500 mt-1">Verifikasi pengajuan dari masyarakat/instansi dan lakukan registrasi dokumen.</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 border-b border-gray-100 flex flex-col gap-4">
            <h3 class="text-lg font-bold text-gray-900">Antrean Surat</h3>
            
            <form action="{{ route('tu.surat-masuk.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-3">
                <!-- Search -->
                <div class="md:col-span-4 relative">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari perihal / instansi..." class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-xl focus:ring-emerald-500 focus:border-emerald-500 text-sm">
                    <svg class="w-5 h-5 text-gray-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>
                
                <!-- Status -->
                <div class="md:col-span-2">
                    <select name="status" class="w-full py-2 px-3 border border-gray-300 rounded-xl focus:ring-emerald-500 focus:border-emerald-500 text-sm bg-white">
                        <option value="">Semua Status</option>
                        <option value="Pending" {{ request('status') == 'Pending' ? 'selected' : '' }}>Menunggu</option>
                        <option value="Terverifikasi" {{ request('status') == 'Terverifikasi' ? 'selected' : '' }}>Terverifikasi</option>
                        <option value="Ditolak" {{ request('status') == 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
                    </select>
                </div>

                <!-- Bulan -->
                <div class="md:col-span-2">
                    <select name="bulan" class="w-full py-2 px-3 border border-gray-300 rounded-xl focus:ring-emerald-500 focus:border-emerald-500 text-sm bg-white">
                        <option value="">Semua Bulan</option>
                        @php
                            $months = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
                        @endphp
                        @foreach($months as $index => $month)
                            <option value="{{ $index + 1 }}" {{ request('bulan') == ($index + 1) ? 'selected' : '' }}>{{ $month }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Tahun -->
                <div class="md:col-span-2">
                    <select name="tahun" class="w-full py-2 px-3 border border-gray-300 rounded-xl focus:ring-emerald-500 focus:border-emerald-500 text-sm bg-white">
                        <option value="">Semua Tahun</option>
                        @foreach(range(date('Y')-2, date('Y')+1) as $y)
                            <option value="{{ $y }}" {{ request('tahun') == $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Action Buttons -->
                <div class="md:col-span-2 flex gap-2">
                    <button type="submit" class="flex-1 bg-emerald-600 hover:bg-emerald-700 text-white py-2 rounded-xl text-sm font-semibold transition-colors">
                        Filter
                    </button>
                    @if(request()->anyFilled(['search', 'status', 'bulan', 'tahun']))
                        <a href="{{ route('tu.surat-masuk.index') }}" class="px-3 py-2 bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-xl flex items-center justify-center transition-colors" title="Reset Filter">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 text-gray-600 font-medium border-b border-gray-100">
                    <tr>
                        <th class="px-6 py-4">No. Registrasi</th>
                        <th class="px-6 py-4">Instansi / Pemohon</th>
                        <th class="px-6 py-4">Perihal</th>
                        <th class="px-6 py-4">Status Verifikasi</th>
                        <th class="px-6 py-4">Tanggal Masuk</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($pengajuans as $item)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 font-medium text-gray-900">
                                {{ $item->nomor_surat_masuk ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-gray-600">
                                {{ $item->user->name }}
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-gray-900 font-medium line-clamp-1">{{ $item->perihal }}</p>
                            </td>
                            <td class="px-6 py-4">
                                @if($item->status_verifikasi === 'Pending')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-amber-100 text-amber-800">Menunggu</span>
                                @elseif($item->status_verifikasi === 'Terverifikasi')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">Terverifikasi</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">Ditolak</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-gray-500 whitespace-nowrap">
                                {{ $item->created_at->format('d M Y, H:i') }}
                            </td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('tu.surat-masuk.show', $item->id) }}" class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium text-emerald-700 bg-emerald-100 rounded-lg hover:bg-emerald-200 transition-colors">
                                    Detail & Verifikasi
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                Belum ada surat masuk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($pengajuans->hasPages())
            <div class="p-4 border-t border-gray-100">
                {{ $pengajuans->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
