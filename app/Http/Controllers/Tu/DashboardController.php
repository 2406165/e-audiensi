<?php

namespace App\Http\Controllers\Tu;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalSuratMasuk = \App\Models\Pengajuan::count();
        $menungguVerifikasi = \App\Models\Pengajuan::where('status_verifikasi', 'Pending')->count();
        $dalamDisposisi = \App\Models\Pengajuan::where('status_verifikasi', 'Terverifikasi')
            ->where('status_saat_ini', '!=', 'Selesai')
            ->count();
        $selesai = \App\Models\Pengajuan::where('status_saat_ini', 'Selesai')->count();

        $pengajuanTerbaru = \App\Models\Pengajuan::with('user')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('tu.dashboard', compact(
            'totalSuratMasuk',
            'menungguVerifikasi',
            'dalamDisposisi',
            'selesai',
            'pengajuanTerbaru'
        ));
    }
}
