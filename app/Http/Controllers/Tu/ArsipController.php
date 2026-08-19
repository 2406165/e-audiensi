<?php

namespace App\Http\Controllers\Tu;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ArsipController extends Controller
{
    public function index(Request $request)
    {
        $query = \App\Models\Pengajuan::with('user')->whereIn('status_saat_ini', [
            'Menunggu Audiensi Dilaksanakan',
            'Selesai'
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

        return view('tu.arsip.index', compact('pengajuans'));
    }

    public function uploadDokumen(Request $request, $id)
    {
        $pengajuan = \App\Models\Pengajuan::findOrFail($id);

        $request->validate([
            'berita_acara' => 'required|file|mimes:pdf|max:5120',
            'notulensi' => 'required|file|mimes:pdf|max:5120',
        ]);

        $baPath = $request->file('berita_acara')->store('arsip', 'public');
        $notulensiPath = $request->file('notulensi')->store('arsip', 'public');

        \Illuminate\Support\Facades\DB::table('dokumen_balasans')->insert([
            ['pengajuan_id' => $pengajuan->id, 'user_id' => auth()->id(), 'jenis_surat' => 'Berita Acara', 'file_path' => $baPath, 'created_at' => now(), 'updated_at' => now()],
            ['pengajuan_id' => $pengajuan->id, 'user_id' => auth()->id(), 'jenis_surat' => 'Notulensi', 'file_path' => $notulensiPath, 'created_at' => now(), 'updated_at' => now()]
        ]);

        $pengajuan->status_saat_ini = 'Selesai';
        $pengajuan->save();

        \Illuminate\Support\Facades\DB::table('tracking_pengajuans')->insert([
            'pengajuan_id' => $pengajuan->id,
            'user_id' => auth()->id(),
            'tahap' => 'Pengarsipan',
            'status' => 'Selesai',
            'catatan' => 'Berita Acara dan Notulensi telah diarsipkan.',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('tu.arsip.index')->with('success', 'Arsip dokumen berhasil diunggah.');
    }
}
