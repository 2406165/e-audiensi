<?php

namespace App\Http\Controllers\Sekwan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pengajuan;
use Illuminate\Support\Facades\DB;

class DisposisiController extends Controller
{
    public function index(Request $request)
    {
        $query = Pengajuan::with('user')
            ->where(function($q) {
                $q->where('status_saat_ini', 'Disposisi Sekwan')
                  ->orWhereHas('trackings', function($qt) {
                      $qt->where('tahap', 'Distribusi ke Kabag Umum');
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

        return view('sekwan.disposisi.index', compact('pengajuans'));
    }

    public function forward(Request $request, $id)
    {
        $pengajuan = Pengajuan::findOrFail($id);

        // Guard: Hanya boleh memproses surat yang berada di tahap Sekwan
        if ($pengajuan->status_saat_ini !== 'Disposisi Sekwan') {
            return redirect()->route('sekwan.disposisi.index')
                ->with('error', 'Surat ini sudah diproses atau tidak valid untuk tindakan ini.');
        }

        // Update status pengajuan menjadi Disposisi Kabag Umum
        $pengajuan->status_saat_ini = 'Disposisi Kabag Umum';
        $pengajuan->save();

        // Catat tracking disposisi dari Sekwan ke Kabag Umum
        DB::table('tracking_pengajuans')->insert([
            'pengajuan_id' => $pengajuan->id,
            'user_id'      => auth()->id(),
            'tahap'        => 'Distribusi ke Kabag Umum',
            'status'       => 'Diteruskan',
            'catatan'      => 'Disposisi diteruskan oleh Sekwan ke Kabag Umum.',
            'created_at'   => now(),
            'updated_at'   => now(),
        ]);

        // Catat juga di tabel disposisis
        DB::table('disposisis')->insert([
            'pengajuan_id'  => $pengajuan->id,
            'user_id'       => auth()->id(),
            'pengirim_role' => 'Sekwan',
            'penerima_role' => 'Kabag Umum',
            'sifat_surat'   => 'Biasa',
            'catatan'       => 'Diteruskan oleh Sekretaris Dewan ke Kepala Bagian Umum.',
            'status'        => 'Diteruskan',
            'created_at'    => now(),
            'updated_at'    => now(),
        ]);

        return redirect()->route('sekwan.disposisi.index')
            ->with('success', 'Disposisi berhasil diteruskan ke Kepala Bagian Umum.');
    }
}
