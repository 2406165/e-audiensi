<?php

namespace App\Http\Controllers\Pimpinan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pengajuan;
use Illuminate\Support\Facades\DB;

class RescheduleController extends Controller
{
    public function index(Request $request)
    {
        $query = Pengajuan::with('user')
            ->where(function($q) {
                $q->where('status_saat_ini', 'Arahan Penjadwalan Ulang')
                  ->orWhereHas('trackings', function($qTracking) {
                      $qTracking->where('tahap', 'Arahan Pimpinan (Reschedule)');
                  });
            })
            ->orderBy('updated_at', 'desc');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('perihal', 'like', "%{$search}%")
                  ->orWhereHas('user', function($qUser) use ($search) {
                      $qUser->where('name', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('bulan')) {
            $query->whereMonth('created_at', $request->bulan);
        }

        if ($request->filled('tahun')) {
            $query->whereYear('created_at', $request->tahun);
        }

        $pengajuans = $query->paginate(10)->appends($request->query());

        return view('pimpinan.reschedule.index', compact('pengajuans'));
    }

    public function process(Request $request, $id)
    {
        $pengajuan = Pengajuan::findOrFail($id);

        $request->validate([
            'arahan' => 'required|string',
        ]);

        // Catat arahan reschedule dari pimpinan ke sistem.
        // Status surat tetap 'Arahan Penjadwalan Ulang' karena akan diproses oleh TU / Kabag Umum untuk dibuat suratnya
        // sesuai dengan alur yang telah disepakati (Pimpinan meneruskan arahan ke Kabag Umum).

        DB::table('tracking_pengajuans')->insert([
            'pengajuan_id' => $pengajuan->id,
            'user_id' => auth()->id(),
            'tahap' => 'Arahan Pimpinan (Reschedule)',
            'status' => 'Instruksi Penjadwalan Ulang',
            'catatan' => $request->arahan,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('pimpinan.reschedule.index')->with('success', 'Arahan penjadwalan ulang berhasil dicatat dan diteruskan.');
    }
}
