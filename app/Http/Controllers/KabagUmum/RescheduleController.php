<?php

namespace App\Http\Controllers\KabagUmum;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pengajuan;
use Illuminate\Support\Facades\DB;

/**
 * Skenario B: Kabag Umum menerima perintah Pimpinan untuk
 * penjadwalan ulang dan memerintahkan TU membuat surat balasan.
 */
class RescheduleController extends Controller
{
    public function index(Request $request)
    {
        $query = Pengajuan::with('user')
            ->where(function($q) {
                // Hanya surat yang memiliki arahan dari Pimpinan (reschedule)
                $q->whereHas('trackings', function($qt) {
                    $qt->where('tahap', 'Arahan Pimpinan (Reschedule)');
                });
            })
            ->orderBy('updated_at', 'desc');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('perihal', 'like', "%{$search}%")
                  ->orWhere('nomor_surat_masuk', 'like', "%{$search}%")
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

        return view('kabag-umum.reschedule.index', compact('pengajuans'));
    }

    public function instructTU(Request $request, $id)
    {
        $pengajuan = Pengajuan::findOrFail($id);

        // Guard: Pastikan belum pernah diperintahkan
        $sudahDiperintah = DB::table('tracking_pengajuans')
            ->where('pengajuan_id', $pengajuan->id)
            ->where('tahap', 'Perintah TU Buat Surat Reschedule')
            ->exists();

        if ($sudahDiperintah) {
            return redirect()->route('kabag-umum.reschedule.index')
                ->with('error', 'TU sudah diperintahkan untuk surat ini.');
        }

        // Catat perintah ke TU di tracking
        DB::table('tracking_pengajuans')->insert([
            'pengajuan_id' => $pengajuan->id,
            'user_id'      => auth()->id(),
            'tahap'        => 'Perintah TU Buat Surat Reschedule',
            'status'       => 'Diperintahkan',
            'catatan'      => 'Kabag Umum memerintahkan TU untuk membuat dan menerbitkan surat penjadwalan ulang kepada pemohon.',
            'created_at'   => now(),
            'updated_at'   => now(),
        ]);

        // Status surat tetap 'Arahan Penjadwalan Ulang' — TU akan mengubahnya
        // setelah surat diterbitkan (menjadi 'Selesai' atau tetap tergantung alur TU)

        return redirect()->route('kabag-umum.reschedule.index')
            ->with('success', 'TU berhasil diperintahkan untuk membuat surat penjadwalan ulang.');
    }
}
