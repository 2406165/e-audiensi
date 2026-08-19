<?php

namespace App\Http\Controllers\Tu;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SuratBalasanController extends Controller
{
    public function index(Request $request)
    {
        $query = \App\Models\Pengajuan::with('user')
            ->where(function($q) {
                // Skenario A: Disetujui langsung oleh Notulen Komisi
                $q->where('status_saat_ini', 'Disetujui')
                // Skenario B: Jadwal Bentrok, butuh Surat Reschedule
                // SYARAT: Kabag Umum sudah memberikan perintah ke TU
                  ->orWhere(function($subQ) {
                      $subQ->where('status_saat_ini', 'Arahan Penjadwalan Ulang')
                           ->whereHas('trackings', function($qt) {
                               $qt->where('tahap', 'Perintah TU Buat Surat Reschedule');
                           });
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

        return view('tu.surat-balasan.index', compact('pengajuans'));
    }

    public function upload(Request $request, $id)
    {
        $pengajuan = \App\Models\Pengajuan::findOrFail($id);

        $request->validate([
            'jenis_surat' => 'required|in:Surat Penerimaan Audiensi,Surat Penjadwalan Ulang',
            'file_surat' => 'required|file|mimes:pdf|max:5120',
            'keterangan' => 'nullable|string'
        ]);

        $path = $request->file('file_surat')->store('dokumen_balasan', 'public');

        \Illuminate\Support\Facades\DB::table('dokumen_balasans')->insert([
            'pengajuan_id' => $pengajuan->id,
            'user_id' => auth()->id(),
            'jenis_surat' => $request->jenis_surat,
            'file_path' => $path,
            'keterangan' => $request->keterangan,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $pengajuan->status_saat_ini = 'Menunggu Audiensi Dilaksanakan';
        $pengajuan->save();

        \Illuminate\Support\Facades\DB::table('tracking_pengajuans')->insert([
            'pengajuan_id' => $pengajuan->id,
            'user_id' => auth()->id(),
            'tahap' => 'Penerbitan Surat Balasan',
            'status' => 'Surat Terkirim',
            'catatan' => $request->keterangan,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('tu.surat-balasan.index')->with('success', 'Surat balasan berhasil dikirim ke Pemohon.');
    }
}
