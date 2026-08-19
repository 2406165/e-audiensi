@extends('layouts.tu')
@section('title', 'Pembuatan Surat Balasan')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Pembuatan Surat Balasan</h1>
            <p class="text-sm text-gray-500 mt-1">Unggah dan kirim Surat Penerimaan atau Surat Penjadwalan Ulang ke Pemohon.</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 border-b border-gray-100 flex flex-col gap-4">
            <h3 class="text-lg font-bold text-gray-900">Antrean Surat Balasan</h3>
            
            <form action="{{ route('tu.surat-balasan.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-3">
                <!-- Search -->
                <div class="md:col-span-4 relative">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari perihal / instansi..." class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-xl focus:ring-emerald-500 focus:border-emerald-500 text-sm">
                    <svg class="w-5 h-5 text-gray-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>
                
                <!-- Status -->
                <div class="md:col-span-2">
                    <select name="status" class="w-full py-2 px-3 border border-gray-300 rounded-xl focus:ring-emerald-500 focus:border-emerald-500 text-sm bg-white">
                        <option value="">Semua Status</option>
                        <option value="Disetujui" {{ request('status') == 'Disetujui' ? 'selected' : '' }}>Disetujui</option>
                        <option value="Arahan Penjadwalan Ulang" {{ request('status') == 'Arahan Penjadwalan Ulang' ? 'selected' : '' }}>Penjadwalan Ulang</option>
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
                        <a href="{{ route('tu.surat-balasan.index') }}" class="px-3 py-2 bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-xl flex items-center justify-center transition-colors" title="Reset Filter">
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
                        <th class="px-6 py-4">Instansi</th>
                        <th class="px-6 py-4">Perihal</th>
                        <th class="px-6 py-4">Status / Arahan Akhir</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($pengajuans as $item)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 text-gray-600 font-medium">
                                {{ $item->user->name }}
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-gray-900 font-medium line-clamp-1">{{ $item->perihal }}</p>
                            </td>
                            <td class="px-6 py-4">
                                @if($item->status_saat_ini === 'Disetujui')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        {{ $item->status_saat_ini }} (Terima Jadwal)
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-orange-100 text-orange-800">
                                        {{ $item->status_saat_ini }} (Reschedule)
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right" x-data="{ showModal: false }">
                                <button @click="showModal = true" class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium text-emerald-700 bg-emerald-100 rounded-lg hover:bg-emerald-200 transition-colors">
                                    Upload Balasan
                                </button>

                                <!-- Modal Upload Surat Balasan -->
                                <div x-show="showModal" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
                                    <div class="flex items-end justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
                                        <div x-show="showModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 transition-opacity bg-gray-900/75 backdrop-blur-sm" aria-hidden="true"></div>

                                        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

                                        <div x-show="showModal" @click.outside="showModal = false" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="inline-block w-full max-w-lg px-4 pt-5 pb-4 overflow-hidden text-left align-bottom transition-all transform bg-white rounded-2xl shadow-xl sm:my-8 sm:align-middle sm:p-6 text-gray-900">
                                            
                                            <div class="flex items-center justify-between mb-5 border-b border-gray-100 pb-4">
                                                <h3 class="text-lg font-bold text-gray-900" id="modal-title">Unggah Surat Balasan Resmi</h3>
                                                <button @click="showModal = false" class="text-gray-400 hover:text-gray-500 focus:outline-none">
                                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                                </button>
                                            </div>

                                            <form action="{{ route('tu.surat-balasan.upload', $item->id) }}" method="POST" enctype="multipart/form-data">
                                                @csrf
                                                <div class="space-y-4">
                                                    
                                                    <div>
                                                        <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Surat</label>
                                                        <select name="jenis_surat" class="w-full rounded-xl border-gray-300 shadow-sm focus:ring-emerald-500 focus:border-emerald-500 text-sm">
                                                            <option value="Surat Penerimaan Audiensi" {{ $item->status_saat_ini === 'Disetujui' ? 'selected' : '' }}>Surat Penerimaan Audiensi</option>
                                                            <option value="Surat Penjadwalan Ulang" {{ $item->status_saat_ini === 'Arahan Penjadwalan Ulang' ? 'selected' : '' }}>Surat Penjadwalan Ulang</option>
                                                        </select>
                                                    </div>

                                                    <div>
                                                        <label class="block text-sm font-medium text-gray-700 mb-1">File Surat Balasan (PDF, Maks 5MB)</label>
                                                        <input type="file" name="file_surat" accept=".pdf" required class="w-full text-sm text-gray-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 focus:outline-none border border-gray-300 rounded-xl cursor-pointer">
                                                    </div>

                                                    <div>
                                                        <label class="block text-sm font-medium text-gray-700 mb-1">Keterangan / Pesan ke Pemohon</label>
                                                        <textarea name="keterangan" rows="3" class="w-full rounded-xl border-gray-300 shadow-sm focus:ring-emerald-500 focus:border-emerald-500 text-sm placeholder-gray-400" placeholder="Contoh: Terlampir surat balasan resmi dari DPRD terkait pengajuan audiensi Anda..."></textarea>
                                                    </div>

                                                    <div class="pt-4 flex gap-3 justify-end border-t border-gray-100">
                                                        <button type="button" @click="showModal = false" class="px-4 py-2 text-sm font-bold text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-xl transition-colors">Batal</button>
                                                        <button type="submit" class="px-6 py-2 text-sm font-bold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl shadow-sm transition-colors">Unggah & Kirim</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-8 text-center text-gray-500">
                                Tidak ada surat yang menunggu balasan.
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
