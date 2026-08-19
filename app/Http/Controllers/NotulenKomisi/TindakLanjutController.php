<?php

namespace App\Http\Controllers\NotulenKomisi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pengajuan;
use Illuminate\Support\Facades\DB;

/**
 * Tindak Lanjut & Keputusan — Penentu keputusan terakhir Notulen Komisi.
 * 
 * JIKA DITERIMA   → status: "Disetujui" → TU menangkap untuk membuat Surat Penerimaan.
 * JIKA DITOLAK    → status: "Arahan Penjadwalan Ulang" → Pimpinan menangkap untuk beri arahan.
 */
class TindakLanjutController extends Controller
{
    public function index(Request $request)
    {
        $query = Pengajuan::with(['user', 'trackings'])
            ->where(function($q) {
                $q->where('status_saat_ini', 'Pengecekan Jadwal')
                  ->orWhereHas('trackings', function($qt) {
                      $qt->whereIn('tahap', [
                          'Keputusan Notulen: Jadwal Cocok',
                          'Keputusan Notulen: Jadwal Bentrok',
                      ]);
                  });
            })
            ->orderBy('updated_at', 'desc');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('perihal', 'like', "%{$search}%")
                  ->orWhereHas('user', fn($qu) => $qu->where('name', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('bulan')) {
            $query->whereMonth('created_at', $request->bulan);
        }

        if ($request->filled('tahun')) {
            $query->whereYear('created_at', $request->tahun);
        }

        $pengajuans = $query->paginate(10)->appends($request->query());

        return view('notulen-komisi.tindak-lanjut.index', compact('pengajuans'));
    }

    /**
     * SKENARIO A: Jadwal cocok/tersedia → status "Disetujui"
     * TU akan menangkap status ini untuk menerbitkan Surat Penerimaan.
     */
    public function approve(Request $request, $id)
    {
        $request->validate([
            'tanggal_audiensi'  => 'required|date|after_or_equal:today',
            'waktu_audiensi'    => 'required|string',
            'tempat_audiensi'   => 'required|string|max:255',
            'catatan_notulen'   => 'nullable|string',
        ]);

        $pengajuan = Pengajuan::findOrFail($id);

        if ($pengajuan->status_saat_ini !== 'Pengecekan Jadwal') {
            return redirect()->route('notulen-komisi.tindak-lanjut.index')
                ->with('error', 'Surat ini sudah diproses sebelumnya.');
        }

        // Simpan detail jadwal ke pengajuan
        $pengajuan->tanggal_audiensi = $request->tanggal_audiensi;
        $pengajuan->waktu_audiensi   = $request->waktu_audiensi;
        $pengajuan->tempat_audiensi  = $request->tempat_audiensi;
        $pengajuan->status_saat_ini  = 'Disetujui';
        $pengajuan->save();

        // Catat keputusan di tracking
        DB::table('tracking_pengajuans')->insert([
            'pengajuan_id' => $pengajuan->id,
            'user_id'      => auth()->id(),
            'tahap'        => 'Keputusan Notulen: Jadwal Cocok',
            'status'       => 'Disetujui',
            'catatan'      => sprintf(
                'Jadwal tersedia. Audiensi dijadwalkan pada %s pukul %s di %s.%s',
                \Carbon\Carbon::parse($request->tanggal_audiensi)->translatedFormat('d F Y'),
                $request->waktu_audiensi,
                $request->tempat_audiensi,
                $request->catatan_notulen ? ' Catatan: ' . $request->catatan_notulen : ''
            ),
            'created_at'   => now(),
            'updated_at'   => now(),
        ]);

        return redirect()->route('notulen-komisi.tindak-lanjut.index')
            ->with('success', 'Jadwal disetujui. TU akan mendapat instruksi untuk menerbitkan Surat Penerimaan.');
    }

    /**
     * SKENARIO B: Jadwal bentrok → status "Arahan Penjadwalan Ulang"
     * Pimpinan WAJIB dilibatkan terlebih dahulu sebelum TU membuat surat.
     */
    public function reject(Request $request, $id)
    {
        $request->validate([
            'alasan_bentrok' => 'required|string',
        ]);

        $pengajuan = Pengajuan::findOrFail($id);

        if ($pengajuan->status_saat_ini !== 'Pengecekan Jadwal') {
            return redirect()->route('notulen-komisi.tindak-lanjut.index')
                ->with('error', 'Surat ini sudah diproses sebelumnya.');
        }

        // Status berubah → Pimpinan akan menangkap ini untuk beri arahan reschedule
        $pengajuan->status_saat_ini = 'Arahan Penjadwalan Ulang';
        $pengajuan->save();

        DB::table('tracking_pengajuans')->insert([
            'pengajuan_id' => $pengajuan->id,
            'user_id'      => auth()->id(),
            'tahap'        => 'Keputusan Notulen: Jadwal Bentrok',
            'status'       => 'Dilaporkan ke Pimpinan',
            'catatan'      => 'Jadwal bentrok. Dilaporkan ke Pimpinan untuk arahan penjadwalan ulang. Alasan: ' . $request->alasan_bentrok,
            'created_at'   => now(),
            'updated_at'   => now(),
        ]);

        return redirect()->route('notulen-komisi.tindak-lanjut.index')
            ->with('success', 'Laporan bentrok jadwal berhasil dikirim ke Pimpinan untuk mendapatkan arahan penjadwalan ulang.');
    }
}
