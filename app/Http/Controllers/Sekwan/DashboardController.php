<?php

namespace App\Http\Controllers\Sekwan;

use App\Http\Controllers\Controller;
use App\Models\Pengajuan;

class DashboardController extends Controller
{
    public function index()
    {
        $butuhDiteruskan = Pengajuan::where('status_saat_ini', 'Disposisi Sekwan')->count();

        $sudahDiteruskan = Pengajuan::whereHas('trackings', function($q) {
            $q->where('tahap', 'Distribusi ke Kabag Umum');
        })->count();

        $pengajuans = Pengajuan::with('user')
            ->where(function($q) {
                $q->where('status_saat_ini', 'Disposisi Sekwan')
                  ->orWhereHas('trackings', function($qt) {
                      $qt->where('tahap', 'Distribusi ke Kabag Umum');
                  });
            })
            ->orderBy('updated_at', 'desc')
            ->take(5)
            ->get();

        return view('sekwan.dashboard', compact('butuhDiteruskan', 'sudahDiteruskan', 'pengajuans'));
    }
}
