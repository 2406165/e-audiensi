<?php

namespace App\Http\Controllers\Pimpinan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $butuhTelaah = \App\Models\Pengajuan::where('status_saat_ini', 'Menelaah Surat Masuk')->count();
        $butuhArahanUlang = \App\Models\Pengajuan::where('status_saat_ini', 'Arahan Penjadwalan Ulang')->count();
        
        $selesaiDitelaah = \App\Models\Pengajuan::whereHas('trackings', function($q) {
            $q->whereIn('tahap', ['Arahan Disposisi Pimpinan', 'Arahan Pimpinan (Reschedule)']);
        })->count();

        $pengajuans = \App\Models\Pengajuan::where(function($q) {
            $q->whereIn('status_saat_ini', [
                'Menelaah Surat Masuk',
                'Arahan Penjadwalan Ulang'
            ])->orWhereHas('trackings', function($qTracking) {
                $qTracking->whereIn('tahap', ['Arahan Disposisi Pimpinan', 'Arahan Pimpinan (Reschedule)']);
            });
        })->orderBy('updated_at', 'desc')->take(5)->get();

        return view('pimpinan.dashboard', compact('butuhTelaah', 'butuhArahanUlang', 'selesaiDitelaah', 'pengajuans'));
    }
}
