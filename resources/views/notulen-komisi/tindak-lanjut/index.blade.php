@extends('layouts.notulen-komisi')
@section('title', 'Tindak Lanjut & Keputusan')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-900 tracking-tight">Tindak Lanjut & Keputusan</h1>
        <p class="text-sm text-gray-500 mt-1">Tentukan apakah jadwal audiensi tersedia atau bentrok dengan kegiatan dewan.</p>
    </div>

    <!-- Filter -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
        <form method="GET" action="{{ route('notulen-komisi.tindak-lanjut.index') }}" class="flex flex-col sm:flex-row gap-3">
            <div class="relative flex-1">
                <div class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>
                <input type="text" name="search" value="{{ request('search') }}" class="block w-full pl-10 pr-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-rose-500 focus:border-rose-500 bg-gray-50" placeholder="Cari perihal atau pemohon...">
            </div>
            <select name="bulan" class="text-sm border border-gray-200 rounded-xl px-3 py-2.5 focus:ring-2 focus:ring-rose-500 bg-gray-50">
                <option value="">Semua Bulan</option>
                @foreach(range(1,12) as $b)
                    <option value="{{ $b }}" {{ request('bulan') == $b ? 'selected' : '' }}>{{ DateTime::createFromFormat('!m', $b)->format('F') }}</option>
                @endforeach
            </select>
            <select name="tahun" class="text-sm border border-gray-200 rounded-xl px-3 py-2.5 focus:ring-2 focus:ring-rose-500 bg-gray-50">
                <option value="">Semua Tahun</option>
                @foreach(range(date('Y'), date('Y') - 5) as $t)
                    <option value="{{ $t }}" {{ request('tahun') == $t ? 'selected' : '' }}>{{ $t }}</option>
                @endforeach
            </select>
            <button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 bg-rose-600 text-white text-sm font-semibold rounded-xl hover:bg-rose-700 transition-colors">Filter</button>
            @if(request()->hasAny(['search','bulan','tahun']))
                <a href="{{ route('notulen-komisi.tindak-lanjut.index') }}" class="inline-flex items-center px-4 py-2.5 bg-gray-100 text-gray-600 text-sm font-semibold rounded-xl hover:bg-gray-200 transition-colors">Reset</a>
            @endif
        </form>
    </div>

    <!-- Tabel Keputusan -->
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-100 bg-gray-50/50">
            <h3 class="text-base font-bold text-gray-900">Daftar Pengajuan untuk Diputuskan</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50/50 border-b border-gray-100 text-xs uppercase tracking-wider text-gray-500 font-semibold">
                        <th class="px-6 py-4">Pemohon</th>
                        <th class="px-6 py-4">Perihal</th>
                        <th class="px-6 py-4">Tanggal Pengajuan</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($pengajuans as $item)
                    @php
                        $isActive = $item->status_saat_ini === 'Pengecekan Jadwal';
                        $keputusan = $item->trackings->whereIn('tahap', ['Keputusan Notulen: Jadwal Cocok', 'Keputusan Notulen: Jadwal Bentrok'])->last();
                    @endphp
                    <tr class="{{ !$isActive ? 'opacity-70 bg-gray-50/30' : '' }} hover:bg-gray-50/50 transition-colors" x-data="{ showApprove: false, showReject: false }">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-rose-100 flex items-center justify-center text-rose-600 font-bold text-xs">{{ substr($item->user->name, 0, 1) }}</div>
                                <div>
                                    <p class="text-sm font-semibold text-gray-900">{{ $item->user->name }}</p>
                                    <p class="text-xs text-gray-500">{{ $item->nomor_surat_masuk ?? 'No. -' }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <p class="text-sm font-medium text-gray-900 line-clamp-2">{{ $item->perihal }}</p>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">{{ $item->created_at->format('d M Y') }}</td>
                        <td class="px-6 py-4">
                            @if($isActive)
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-rose-100 text-rose-800">Menunggu Keputusan</span>
                            @elseif($keputusan?->tahap === 'Keputusan Notulen: Jadwal Cocok')
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800">✓ Jadwal Cocok</span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-orange-100 text-orange-800">✕ Bentrok → Pimpinan</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            @if($isActive)
                                <div class="flex items-center justify-center gap-2">
                                    <!-- Tombol JADWAL COCOK -->
                                    <button @click="showApprove = true"
                                            class="inline-flex items-center gap-1.5 px-3 py-2 text-xs font-bold text-emerald-700 bg-emerald-100 rounded-lg hover:bg-emerald-200 transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                        Jadwal Cocok
                                    </button>
                                    <!-- Tombol JADWAL BENTROK -->
                                    <button @click="showReject = true"
                                            class="inline-flex items-center gap-1.5 px-3 py-2 text-xs font-bold text-red-700 bg-red-100 rounded-lg hover:bg-red-200 transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                        Jadwal Bentrok
                                    </button>
                                </div>

                                <!-- ============================================================ -->
                                <!-- MODAL: JADWAL COCOK / DITERIMA                              -->
                                <!-- ============================================================ -->
                                <template x-teleport="body">
                                    <div x-show="showApprove" style="display: none;" class="fixed inset-0 z-[100] flex items-center justify-center p-4">
                                        <div x-show="showApprove"
                                             x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                                             x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                                             class="absolute inset-0 bg-gray-900/75 backdrop-blur-sm" @click="showApprove = false"></div>
                                        <div x-show="showApprove"
                                             x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                                             x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:scale-95"
                                             class="relative z-10 w-full max-w-lg bg-white rounded-2xl shadow-2xl p-6 text-left">

                                            <div class="flex items-center gap-4 mb-5 pb-4 border-b border-gray-100">
                                                <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center flex-shrink-0">
                                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                </div>
                                                <div>
                                                    <h3 class="text-lg font-bold text-gray-900">Jadwal Cocok — Konfirmasi Persetujuan</h3>
                                                    <p class="text-sm text-gray-500">Isi detail jadwal audiensi</p>
                                                </div>
                                                <button @click="showApprove = false" class="ml-auto text-gray-400 hover:text-gray-500"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
                                            </div>

                                            <div class="bg-gray-50 p-4 rounded-xl border border-gray-100 mb-5">
                                                <p class="text-xs text-gray-500 mb-1">Pengajuan:</p>
                                                <p class="text-sm font-semibold text-gray-900">{{ $item->perihal }} — {{ $item->user->name }}</p>
                                            </div>

                                            <form action="{{ route('notulen-komisi.tindak-lanjut.approve', $item->id) }}" method="POST" class="space-y-4">
                                                @csrf
                                                <div>
                                                    <label class="block text-sm font-semibold text-gray-700 mb-1">Tanggal Audiensi <span class="text-red-500">*</span></label>
                                                    <input type="date" name="tanggal_audiensi" required class="block w-full px-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                                                </div>
                                                <div class="grid grid-cols-2 gap-4">
                                                    <div>
                                                        <label class="block text-sm font-semibold text-gray-700 mb-1">Waktu (Jam) <span class="text-red-500">*</span></label>
                                                        <input type="text" name="waktu_audiensi" placeholder="Contoh: 09.00 - 11.00 WIB" required class="block w-full px-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                                                    </div>
                                                    <div>
                                                        <label class="block text-sm font-semibold text-gray-700 mb-1">Tempat / Ruangan <span class="text-red-500">*</span></label>
                                                        <input type="text" name="tempat_audiensi" placeholder="Contoh: Ruang Rapat DPRD" required class="block w-full px-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                                                    </div>
                                                </div>
                                                <div>
                                                    <label class="block text-sm font-semibold text-gray-700 mb-1">Catatan Tambahan</label>
                                                    <textarea name="catatan_notulen" rows="2" class="block w-full px-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500" placeholder="(Opsional) Catatan atau persyaratan khusus..."></textarea>
                                                </div>
                                                <div class="p-3 bg-emerald-50 text-emerald-800 rounded-lg text-sm flex items-start gap-2">
                                                    <svg class="w-5 h-5 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                    Status pengajuan akan berubah menjadi <strong>Disetujui</strong> dan TU akan mendapat instruksi untuk menerbitkan Surat Penerimaan.
                                                </div>
                                                <div class="flex gap-3 justify-end pt-2">
                                                    <button type="button" @click="showApprove = false" class="px-4 py-2 text-sm font-bold text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-xl transition-colors">Batal</button>
                                                    <button type="submit" class="px-6 py-2 text-sm font-bold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl shadow-sm transition-colors">✓ Konfirmasi Jadwal Cocok</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </template>

                                <!-- ============================================================ -->
                                <!-- MODAL: JADWAL BENTROK / TIDAK DITERIMA                     -->
                                <!-- ============================================================ -->
                                <template x-teleport="body">
                                    <div x-show="showReject" style="display: none;" class="fixed inset-0 z-[100] flex items-center justify-center p-4">
                                        <div x-show="showReject"
                                             x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                                             x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                                             class="absolute inset-0 bg-gray-900/75 backdrop-blur-sm" @click="showReject = false"></div>
                                        <div x-show="showReject"
                                             x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                                             x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:scale-95"
                                             class="relative z-10 w-full max-w-md bg-white rounded-2xl shadow-2xl p-6 text-left">

                                            <div class="flex items-center gap-4 mb-5 pb-4 border-b border-gray-100">
                                                <div class="w-12 h-12 bg-red-50 text-red-600 rounded-xl flex items-center justify-center flex-shrink-0">
                                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M5.07 19H19a2 2 0 001.75-2.75l-7-12a2 2 0 00-3.5 0l-7 12A2 2 0 005.07 19z"></path></svg>
                                                </div>
                                                <div>
                                                    <h3 class="text-lg font-bold text-gray-900">Jadwal Bentrok — Lapor ke Pimpinan</h3>
                                                    <p class="text-sm text-gray-500">Isi alasan bentrok jadwal</p>
                                                </div>
                                                <button @click="showReject = false" class="ml-auto text-gray-400 hover:text-gray-500"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
                                            </div>

                                            <div class="bg-gray-50 p-4 rounded-xl border border-gray-100 mb-4">
                                                <p class="text-xs text-gray-500 mb-1">Pengajuan:</p>
                                                <p class="text-sm font-semibold text-gray-900">{{ $item->perihal }} — {{ $item->user->name }}</p>
                                            </div>

                                            <div class="p-3 bg-orange-50 text-orange-800 rounded-lg text-sm mb-4 flex items-start gap-2">
                                                <svg class="w-5 h-5 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                Laporan bentrok akan diteruskan ke <strong>Pimpinan</strong> untuk mendapatkan arahan penjadwalan ulang. Anda TIDAK menyuruh TU membuat surat penolakan langsung.
                                            </div>

                                            <form action="{{ route('notulen-komisi.tindak-lanjut.reject', $item->id) }}" method="POST" class="space-y-4">
                                                @csrf
                                                <div>
                                                    <label class="block text-sm font-semibold text-gray-700 mb-1">Alasan Bentrok Jadwal <span class="text-red-500">*</span></label>
                                                    <textarea name="alasan_bentrok" rows="3" required class="block w-full px-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500" placeholder="Jelaskan mengapa jadwal bentrok, misalnya: jadwal sidang paripurna, kunjungan kerja anggota dewan, dll..."></textarea>
                                                </div>
                                                <div class="flex gap-3 justify-end">
                                                    <button type="button" @click="showReject = false" class="px-4 py-2 text-sm font-bold text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-xl transition-colors">Batal</button>
                                                    <button type="submit" class="px-6 py-2 text-sm font-bold text-white bg-red-600 hover:bg-red-700 rounded-xl shadow-sm transition-colors">✕ Laporkan Bentrok ke Pimpinan</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </template>
                            @else
                                <div class="flex items-center justify-center">
                                    @if($keputusan?->tahap === 'Keputusan Notulen: Jadwal Cocok')
                                        <span class="text-xs text-emerald-600 font-semibold">✓ Disetujui</span>
                                    @else
                                        <span class="text-xs text-orange-600 font-semibold">✕ Dilaporkan</span>
                                    @endif
                                </div>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center">
                                <svg class="w-14 h-14 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                <p class="text-gray-500 font-medium">Tidak ada surat yang menunggu keputusan.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($pengajuans->hasPages())
        <div class="px-6 py-4 border-t border-gray-100">{{ $pengajuans->links() }}</div>
        @endif
    </div>
</div>
@endsection
