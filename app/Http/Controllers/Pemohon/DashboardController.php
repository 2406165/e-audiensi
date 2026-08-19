<?php

namespace App\Http\Controllers\Pemohon;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use App\Models\Pengajuan;

class DashboardController extends Controller
{
    /**
     * Menampilkan halaman dashboard utama untuk Pemohon.
     */
    public function index(): View
    {
        $user = Auth::user();
        
        $totalPengajuan = Pengajuan::where('user_id', $user->id)->count();
        $menunggu = Pengajuan::where('user_id', $user->id)
            ->where('status_saat_ini', 'like', '%Menunggu Registrasi%')
            ->count();
        
        // Asumsi diproses adalah yang sedang berjalan di tahap 2 sampai sebelum selesai
        $diproses = Pengajuan::where('user_id', $user->id)
            ->where('status_saat_ini', 'not like', '%Menunggu Registrasi%')
            ->where('status_saat_ini', 'not like', '%Selesai%')
            ->count();
            
        $selesai = Pengajuan::where('user_id', $user->id)
            ->where('status_saat_ini', 'like', '%Selesai%')
            ->count();
            
        $stats = [
            'total_pengajuan' => $totalPengajuan,
            'menunggu' => $menunggu,
            'sedang_diproses' => $diproses,
            'disetujui' => $selesai,
        ];

        $pengajuansTerbaru = Pengajuan::where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        return view('pemohon.dashboard', compact('user', 'stats', 'pengajuansTerbaru'));
    }
}
