<?php

namespace App\Http\Controllers\NotulenKomisi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pengajuan;

/**
 * Menampilkan kalender dewan dan daftar surat yang sedang
 * menunggu pengecekan ketersediaan jadwal oleh Notulen Komisi.
 */
class JadwalController extends Controller
{
    public function index(Request $request)
    {
        // Ambil semua surat yang sudah disetujui jadwalnya untuk ditampilkan di kalender
        $sudahDijadwalkan = Pengajuan::with('user')
            ->where('status_saat_ini', 'Disetujui')
            ->get();

        // Ambil surat yang menunggu pengecekan jadwal
        $query = Pengajuan::with('user')
            ->where('status_saat_ini', 'Pengecekan Jadwal')
            ->orderBy('created_at', 'asc');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('perihal', 'like', "%{$search}%")
                  ->orWhereHas('user', fn($qu) => $qu->where('name', 'like', "%{$search}%"));
            });
        }

        $pengajuans = $query->get();

        // Bulan & tahun kalender yang ditampilkan
        $bulan = $request->filled('bulan') ? (int)$request->bulan : (int)date('m');
        $tahun = $request->filled('tahun') ? (int)$request->tahun : (int)date('Y');

        return view('notulen-komisi.jadwal.index', compact(
            'pengajuans', 'sudahDijadwalkan', 'bulan', 'tahun'
        ));
    }
}
