<?php

namespace App\Http\Controllers\NotulenKomisi;

use App\Http\Controllers\Controller;
use App\Models\Pengajuan;

class DashboardController extends Controller
{
    public function index()
    {
        // Surat menunggu pengecekan jadwal (aktif)
        $menungguPengecekan = Pengajuan::where('status_saat_ini', 'Pengecekan Jadwal')->count();

        // Surat yang sudah diputuskan (Diterima)
        $sudahDisetujui = Pengajuan::whereHas('trackings', function($q) {
            $q->where('tahap', 'Keputusan Notulen: Jadwal Cocok');
        })->count();

        // Surat yang dilaporkan jadwal bentrok ke Pimpinan
        $sudahDilaporkan = Pengajuan::whereHas('trackings', function($q) {
            $q->where('tahap', 'Keputusan Notulen: Jadwal Bentrok');
        })->count();

        // Gabungan 5 terbaru untuk tabel dashboard
        $pengajuans = Pengajuan::with('user')
            ->where(function($q) {
                $q->where('status_saat_ini', 'Pengecekan Jadwal')
                  ->orWhereHas('trackings', function($qt) {
                      $qt->whereIn('tahap', [
                          'Keputusan Notulen: Jadwal Cocok',
                          'Keputusan Notulen: Jadwal Bentrok',
                      ]);
                  });
            })
            ->orderBy('updated_at', 'desc')
            ->take(5)
            ->get();

        return view('notulen-komisi.dashboard', compact(
            'menungguPengecekan', 'sudahDisetujui', 'sudahDilaporkan', 'pengajuans'
        ));
    }
}
