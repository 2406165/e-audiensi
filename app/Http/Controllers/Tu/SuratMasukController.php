<?php

namespace App\Http\Controllers\Tu;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SuratMasukController extends Controller
{
    public function index(Request $request)
    {
        $query = \App\Models\Pengajuan::query()
            ->with('user')
            ->orderByRaw("FIELD(status_verifikasi, 'Pending', 'Terverifikasi', 'Ditolak')")
            ->orderBy('created_at', 'desc');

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
            $query->where('status_verifikasi', $request->status);
        }

        if ($request->filled('bulan')) {
            $query->whereMonth('created_at', $request->bulan);
        }

        if ($request->filled('tahun')) {
            $query->whereYear('created_at', $request->tahun);
        }

        $pengajuans = $query->paginate(10)->appends($request->query());
            
        return view('tu.surat-masuk.index', compact('pengajuans'));
    }

    public function show($id)
    {
        $pengajuan = \App\Models\Pengajuan::with('user')->findOrFail($id);
        return view('tu.surat-masuk.show', compact('pengajuan'));
    }

    public function verifikasi(Request $request, $id)
    {
        $pengajuan = \App\Models\Pengajuan::findOrFail($id);
        
        $request->validate([
            'status_verifikasi' => 'required|in:Terverifikasi,Ditolak',
            'catatan' => 'required_if:status_verifikasi,Ditolak|nullable|string',
        ]);

        $pengajuan->status_verifikasi = $request->status_verifikasi;
        
        if ($request->status_verifikasi === 'Terverifikasi') {
            // Generate nomor surat masuk (contoh sederhana)
            $pengajuan->nomor_surat_masuk = 'SM/' . date('Y/m/') . str_pad($pengajuan->id, 4, '0', STR_PAD_LEFT);
            $pengajuan->status_saat_ini = 'Menelaah Surat Masuk';
        } else {
            $pengajuan->status_saat_ini = 'Ditolak TU';
        }

        $pengajuan->save();

        // Tambah tracking log
        \Illuminate\Support\Facades\DB::table('tracking_pengajuans')->insert([
            'pengajuan_id' => $pengajuan->id,
            'user_id' => auth()->id(),
            'tahap' => 'Verifikasi TU',
            'status' => $request->status_verifikasi,
            'catatan' => $request->catatan,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('tu.surat-masuk.index')->with('success', 'Surat berhasil diverifikasi.');
    }
}
