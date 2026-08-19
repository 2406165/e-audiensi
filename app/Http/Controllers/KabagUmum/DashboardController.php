<?php

namespace App\Http\Controllers\KabagUmum;

use App\Http\Controllers\Controller;
use App\Models\Pengajuan;

class DashboardController extends Controller
{
    public function index()
    {
        // Skenario A: Disposisi masuk dari Sekwan
        $butuhDisposisi = Pengajuan::where('status_saat_ini', 'Disposisi Kabag Umum')->count();
        $sudahDiteruskan = Pengajuan::whereHas('trackings', function($q) {
            $q->where('tahap', 'Instruksi ke Notulen Komisi');
        })->count();

        // Skenario B: Instruksi penjadwalan ulang dari Pimpinan
        $butuhReschedule = Pengajuan::where('status_saat_ini', 'Arahan Penjadwalan Ulang')
            ->whereHas('trackings', function($q) {
                $q->where('tahap', 'Arahan Pimpinan (Reschedule)');
            })
            ->whereDoesntHave('trackings', function($q) {
                $q->where('tahap', 'Perintah TU Buat Surat Reschedule');
            })
            ->count();

        $pengajuans = Pengajuan::with('user')
            ->where(function($q) {
                $q->whereIn('status_saat_ini', ['Disposisi Kabag Umum', 'Arahan Penjadwalan Ulang'])
                  ->orWhereHas('trackings', function($qt) {
                      $qt->where('tahap', 'Instruksi ke Notulen Komisi');
                  });
            })
            ->orderBy('updated_at', 'desc')
            ->take(5)
            ->get();

        return view('kabag-umum.dashboard', compact(
            'butuhDisposisi', 'sudahDiteruskan', 'butuhReschedule', 'pengajuans'
        ));
    }
}
