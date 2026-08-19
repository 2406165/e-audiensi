<?php

namespace App\Http\Controllers\KabagUmum;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pengajuan;
use Illuminate\Support\Facades\DB;

/**
 * Skenario A: Kabag Umum menerima disposisi dari Sekwan
 * dan meneruskannya ke Notulen Komisi untuk pengecekan jadwal.
 */
class DisposisiController extends Controller
{
    public function index(Request $request)
    {
        $query = Pengajuan::with('user')
            ->where(function($q) {
                $q->where('status_saat_ini', 'Disposisi Kabag Umum')
                  ->orWhereHas('trackings', function($qt) {
                      $qt->where('tahap', 'Instruksi ke Notulen Komisi');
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

        return view('kabag-umum.disposisi.index', compact('pengajuans'));
    }

    public function forward(Request $request, $id)
    {
        $pengajuan = Pengajuan::findOrFail($id);

        if ($pengajuan->status_saat_ini !== 'Disposisi Kabag Umum') {
            return redirect()->route('kabag-umum.disposisi.index')
                ->with('error', 'Surat ini sudah diproses atau tidak valid.');
        }

        // Update status ke Pengecekan Jadwal (Notulen Komisi)
        $pengajuan->status_saat_ini = 'Pengecekan Jadwal';
        $pengajuan->save();

        // Catat tracking
        DB::table('tracking_pengajuans')->insert([
            'pengajuan_id' => $pengajuan->id,
            'user_id'      => auth()->id(),
            'tahap'        => 'Instruksi ke Notulen Komisi',
            'status'       => 'Diteruskan',
            'catatan'      => 'Kabag Umum menginstruksikan Notulen Komisi untuk melakukan pengecekan ketersediaan jadwal anggota dewan.',
            'created_at'   => now(),
            'updated_at'   => now(),
        ]);

        DB::table('disposisis')->insert([
            'pengajuan_id'  => $pengajuan->id,
            'user_id'       => auth()->id(),
            'pengirim_role' => 'Kabag Umum',
            'penerima_role' => 'Notulen Komisi',
            'sifat_surat'   => 'Biasa',
            'catatan'       => 'Instruksi pengecekan jadwal dari Kepala Bagian Umum.',
            'status'        => 'Diteruskan',
            'created_at'    => now(),
            'updated_at'    => now(),
        ]);

        return redirect()->route('kabag-umum.disposisi.index')
            ->with('success', 'Instruksi berhasil dikirim ke Notulen Komisi untuk pengecekan jadwal.');
    }
}
