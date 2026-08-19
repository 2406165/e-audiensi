<?php

namespace App\Http\Controllers\Tu;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DisposisiController extends Controller
{
    public function index(Request $request)
    {
        $query = \App\Models\Pengajuan::with('user')->whereIn('status_saat_ini', [
            'Menelaah Surat Masuk',
            'Menunggu Distribusi Sekwan'
        ])->orderBy('updated_at', 'desc');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('perihal', 'like', "%{$search}%")
                  ->orWhereHas('user', function($qUser) use ($search) {
                      $qUser->where('name', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('status')) {
            $query->where('status_saat_ini', $request->status);
        }

        if ($request->filled('bulan')) {
            $query->whereMonth('created_at', $request->bulan);
        }

        if ($request->filled('tahun')) {
            $query->whereYear('created_at', $request->tahun);
        }

        $pengajuans = $query->paginate(10)->appends($request->query());

        return view('tu.disposisi.index', compact('pengajuans'));
    }

    public function forward(Request $request, $id)
    {
        $pengajuan = \App\Models\Pengajuan::findOrFail($id);

        $request->validate([
            'penerima_role' => 'required|in:Pimpinan,Sekwan',
            'sifat_surat' => 'required|in:Sangat Segera,Segera,Biasa',
            'catatan' => 'nullable|string'
        ]);

        // Simpan lembar disposisi
        \Illuminate\Support\Facades\DB::table('disposisis')->insert([
            'pengajuan_id' => $pengajuan->id,
            'user_id' => auth()->id(),
            'pengirim_role' => 'TU',
            'penerima_role' => $request->penerima_role,
            'sifat_surat' => $request->sifat_surat,
            'catatan' => $request->catatan,
            'status' => 'Diteruskan',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        if ($request->penerima_role === 'Pimpinan') {
            $pengajuan->status_saat_ini = 'Menelaah Surat Masuk'; // Tetap di tahap pimpinan menelaah
            $tahap = 'Disposisi ke Pimpinan';
        } else {
            $pengajuan->status_saat_ini = 'Disposisi Sekwan';
            $tahap = 'Distribusi ke Sekwan';
        }
        $pengajuan->save();

        \Illuminate\Support\Facades\DB::table('tracking_pengajuans')->insert([
            'pengajuan_id' => $pengajuan->id,
            'user_id' => auth()->id(),
            'tahap' => $tahap,
            'status' => 'Diteruskan',
            'catatan' => $request->catatan,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('tu.disposisi.index')->with('success', 'Disposisi berhasil diteruskan.');
    }
}
