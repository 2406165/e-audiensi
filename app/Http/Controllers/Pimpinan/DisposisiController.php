<?php

namespace App\Http\Controllers\Pimpinan;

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
                $q->where('status_saat_ini', 'Menelaah Surat Masuk')
                  ->orWhereHas('trackings', function($qTracking) {
                      $qTracking->where('tahap', 'Arahan Disposisi Pimpinan');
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

        return view('pimpinan.disposisi.index', compact('pengajuans'));
    }

    public function forward(Request $request, $id)
    {
        $pengajuan = Pengajuan::findOrFail($id);

        $request->validate([
            'instruksi' => 'required|string',
            'catatan' => 'nullable|string'
        ]);

        // Simpan lembar disposisi dari Pimpinan ke Sekwan (tapi diserahkan via TU)
        // Kita catat pengirimnya Pimpinan
        DB::table('disposisis')->insert([
            'pengajuan_id' => $pengajuan->id,
            'user_id' => auth()->id(),
            'pengirim_role' => 'Pimpinan',
            'penerima_role' => 'Sekwan',
            'sifat_surat' => 'Biasa', // default atau bisa diambil dari form jika ada
            'catatan' => "Instruksi: " . $request->instruksi . ($request->catatan ? "\nCatatan Tambahan: " . $request->catatan : ""),
            'status' => 'Diteruskan',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Sesuai prompt: "Pimpinan MENYERAHKAN KEMBALI disposisi tersebut ke TU (bukan langsung ke Sekwan)"
        // Statusnya menjadi 'Menunggu Distribusi Sekwan', yang mana akan masuk ke antrean Disposisi TU lagi.
        $pengajuan->status_saat_ini = 'Menunggu Distribusi Sekwan';
        $pengajuan->save();

        DB::table('tracking_pengajuans')->insert([
            'pengajuan_id' => $pengajuan->id,
            'user_id' => auth()->id(),
            'tahap' => 'Arahan Disposisi Pimpinan',
            'status' => 'Diteruskan ke TU',
            'catatan' => $request->instruksi,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('pimpinan.disposisi.index')->with('success', 'Arahan disposisi berhasil diserahkan kembali ke TU.');
    }
}
