@extends('layouts.pimpinan')
@section('title', 'Telaah & Disposisi')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Telaah & Disposisi</h1>
            <p class="text-sm text-gray-500 mt-1">Berikan arahan atau instruksi disposisi untuk diteruskan kembali ke Tata Usaha.</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 border-b border-gray-100 flex flex-col gap-4">
            <h3 class="text-lg font-bold text-gray-900">Antrean Surat untuk Ditelaah</h3>
            
            <form action="{{ route('pimpinan.disposisi.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-3">
                <!-- Search -->
                <div class="md:col-span-4 relative">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari perihal / instansi..." class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                    <svg class="w-5 h-5 text-gray-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>

                <!-- Bulan -->
                <div class="md:col-span-3">
                    <select name="bulan" class="w-full py-2 px-3 border border-gray-300 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 text-sm bg-white">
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
                <div class="md:col-span-3">
                    <select name="tahun" class="w-full py-2 px-3 border border-gray-300 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 text-sm bg-white">
                        <option value="">Semua Tahun</option>
                        @foreach(range(date('Y')-2, date('Y')+1) as $y)
                            <option value="{{ $y }}" {{ request('tahun') == $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Action Buttons -->
                <div class="md:col-span-2 flex gap-2">
                    <button type="submit" class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white py-2 rounded-xl text-sm font-semibold transition-colors">
                        Filter
                    </button>
                    @if(request()->anyFilled(['search', 'bulan', 'tahun']))
                        <a href="{{ route('pimpinan.disposisi.index') }}" class="px-3 py-2 bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-xl flex items-center justify-center transition-colors" title="Reset Filter">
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
                        <th class="px-6 py-4">Instansi</th>
                        <th class="px-6 py-4">Perihal</th>
                        <th class="px-6 py-4">Status Saat Ini</th>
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
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800">
                                    {{ $item->status_saat_ini }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right" x-data="{ showModal: false }">
                                @if($item->status_saat_ini === 'Menelaah Surat Masuk')
                                    <button @click="showModal = true" class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium text-indigo-700 bg-indigo-100 rounded-lg hover:bg-indigo-200 transition-colors">
                                        Berikan Arahan
                                    </button>
                                    
                                    <template x-teleport="body">
                                        <div x-show="showModal" style="display: none;" class="fixed inset-0 z-[100] flex items-center justify-center p-4 sm:p-0">
                                            <!-- Backdrop -->
                                            <div x-show="showModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="absolute inset-0 bg-gray-900/75 backdrop-blur-sm" @click="showModal = false"></div>

                                            <!-- Modal Content -->
                                            <div x-show="showModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="relative z-10 w-full max-w-lg bg-white rounded-2xl shadow-2xl p-6 text-left overflow-hidden">
                                                
                                                <div class="flex items-center justify-between mb-5 border-b border-gray-100 pb-4">
                                                    <h3 class="text-lg font-bold text-gray-900" id="modal-title">Form Arahan Disposisi Pimpinan</h3>
                                                    <button @click="showModal = false" class="text-gray-400 hover:text-gray-500 focus:outline-none">
                                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                                    </button>
                                                </div>

                                                <form action="{{ route('pimpinan.disposisi.forward', $item->id) }}" method="POST">
                                                    @csrf
                                                    <div class="space-y-4">
                                                        <div class="bg-gray-50 p-4 rounded-xl border border-gray-100 mb-4">
                                                            <p class="text-xs text-gray-500 mb-1">Perihal Pengajuan:</p>
                                                            <p class="text-sm font-semibold text-gray-900">{{ $item->perihal }}</p>
                                                        </div>

                                                        <div class="p-3 bg-indigo-50 text-indigo-800 rounded-lg text-sm mb-2 font-medium flex items-center gap-2">
                                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                            Arahan ini akan diserahkan kembali ke TU untuk diteruskan ke Sekwan.
                                                        </div>

                                                        <div>
                                                            <label class="block text-sm font-medium text-gray-700 mb-1">Instruksi / Arahan Utama <span class="text-red-500">*</span></label>
                                                            <textarea name="instruksi" rows="3" required class="w-full rounded-xl border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-sm placeholder-gray-400" placeholder="Tulis instruksi utama..."></textarea>
                                                        </div>

                                                        <div>
                                                            <label class="block text-sm font-medium text-gray-700 mb-1">Catatan Tambahan (Opsional)</label>
                                                            <textarea name="catatan" rows="2" class="w-full rounded-xl border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-sm placeholder-gray-400" placeholder="Tulis catatan jika ada..."></textarea>
                                                        </div>

                                                        <div class="pt-4 flex gap-3 justify-end border-t border-gray-100">
                                                            <button type="button" @click="showModal = false" class="px-4 py-2 text-sm font-bold text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-xl transition-colors">Batal</button>
                                                            <button type="submit" class="px-6 py-2 text-sm font-bold text-white bg-indigo-600 hover:bg-indigo-700 rounded-xl shadow-sm transition-colors">Kirim Arahan</button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </template>
                                @else
                                    <button disabled class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium text-gray-500 bg-gray-100 rounded-lg cursor-not-allowed">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                        Selesai Ditelaah
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                                <div class="flex flex-col items-center justify-center">
                                    <svg class="w-12 h-12 text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                                    <p>Tidak ada surat yang perlu ditelaah saat ini.</p>
                                </div>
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
