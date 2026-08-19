<?php

namespace App\Http\Controllers\Pemohon;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pengajuan;
use App\Models\TrackingPengajuan;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class AudienceController extends Controller
{
    /**
     * Show the form for creating a new audience request.
     */
    public function create()
    {
        return view('pemohon.audiences.create');
    }

    /**
     * Store a newly created audience request in storage.
     */
    public function store(Request $request)
    {
        // 1. Validasi input
        $request->validate([
            'subject' => 'required|string|max:255',
            'description' => 'required|string',
            'document' => 'required|file|mimes:pdf|max:5120', // Maksimal 5MB sesuai aturan Anti-Gravity
        ], [
            'subject.required' => 'Perihal surat wajib diisi.',
            'description.required' => 'Tujuan/deskripsi audiensi wajib diisi.',
            'document.required' => 'Surat permohonan resmi (PDF) wajib diunggah.',
            'document.mimes' => 'File yang diunggah harus berformat PDF.',
            'document.max' => 'Ukuran file PDF maksimal adalah 5MB.',
        ]);

        // 2. Upload file PDF
        if ($request->hasFile('document')) {
            $file = $request->file('document');
            $filename = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            // Simpan di storage/app/public/pengajuans
            $path = $file->storeAs('pengajuans', $filename, 'public');
        } else {
            return back()->with('error', 'Gagal mengunggah surat permohonan.')->withInput();
        }

        // 3. Generate Nomor Registrasi Unik
        $monthYear = date('Ym');
        $randomCode = strtoupper(Str::random(4));
        $registrationNumber = '#AUD-' . $monthYear . '-' . $randomCode;

        while (Pengajuan::where('nomor_registrasi', $registrationNumber)->exists()) {
            $randomCode = strtoupper(Str::random(4));
            $registrationNumber = '#AUD-' . $monthYear . '-' . $randomCode;
        }

        // 4. Simpan ke Database menggunakan transaksi
        DB::beginTransaction();
        try {
            $pengajuan = Pengajuan::create([
                'user_id' => auth()->id(),
                'nomor_registrasi' => $registrationNumber,
                'perihal' => $request->subject,
                'deskripsi' => $request->description,
                'file_permohonan' => $path,
                'status_saat_ini' => 'Tahap 1: TU (Menunggu Registrasi)', 
            ]);

            // Tambahkan catatan tracking log pertama
            TrackingPengajuan::create([
                'pengajuan_id' => $pengajuan->id,
                'user_id' => null, // Sistem/Pemohon
                'tahap' => 'Tahap 1: Pemohon -> TU',
                'status' => 'Submit Surat',
                'catatan' => 'Pemohon telah mengirimkan surat dan menunggu diregistrasi oleh Tata Usaha (TU).'
            ]);

            DB::commit();

            return redirect()->route('pemohon.dashboard')
                ->with('success', 'Pengajuan audiensi berhasil dikirim dan masuk dalam log tracking.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Tampilkan daftar riwayat pengajuan milik pemohon (Tracking).
     */
    public function tracking(Request $request)
    {
        $query = Pengajuan::where('user_id', auth()->id());

        // Pencarian berdasarkan perihal atau nomor registrasi
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('perihal', 'like', "%{$search}%")
                  ->orWhere('nomor_registrasi', 'like', "%{$search}%");
            });
        }

        // Filter berdasarkan status
        if ($request->filled('status')) {
            $status = $request->status;
            // Disesuaikan dengan keyword status
            if ($status === 'menunggu') {
                $query->where('status_saat_ini', 'like', '%Menunggu Registrasi%');
            } elseif ($status === 'diproses') {
                $query->where('status_saat_ini', 'not like', '%Menunggu Registrasi%')
                      ->where('status_saat_ini', 'not like', '%Selesai%')
                      ->where('status_saat_ini', 'not like', '%Tolak%')
                      ->where('status_saat_ini', 'not like', '%Ulang%');
            } elseif ($status === 'selesai') {
                $query->where(function($q) {
                    $q->where('status_saat_ini', 'like', '%Selesai%')
                      ->orWhere('status_saat_ini', 'like', '%Penerimaan%');
                });
            } elseif ($status === 'ditolak') {
                $query->where(function($q) {
                    $q->where('status_saat_ini', 'like', '%Tolak%')
                      ->orWhere('status_saat_ini', 'like', '%Ulang%');
                });
            }
        }

        // Filter berdasarkan bulan dan tahun (format YYYY-MM)
        if ($request->filled('month')) {
            $month = $request->month;
            $query->whereMonth('created_at', date('m', strtotime($month)))
                  ->whereYear('created_at', date('Y', strtotime($month)));
        }

        $pengajuans = $query->latest()->get();

        if ($request->ajax()) {
            return view('pemohon.tracking._table', compact('pengajuans'))->render();
        }

        return view('pemohon.tracking.index', compact('pengajuans'));
    }

    /**
     * Tampilkan detail tracking dari satu pengajuan spesifik.
     */
    public function showTracking($id)
    {
        $pengajuan = Pengajuan::with(['trackings' => function ($query) {
            $query->orderBy('created_at', 'asc');
        }])->findOrFail($id);

        // Pastikan hanya pemohon yang memiliki data ini yang bisa melihat
        if ($pengajuan->user_id !== auth()->id()) {
            abort(403, 'Akses Ditolak');
        }

        return view('pemohon.tracking.show', compact('pengajuan'));
    }

    /**
     * Tampilkan daftar dokumen balasan (Kotak Masuk) untuk pemohon.
     */
    public function kotakMasuk(Request $request)
    {
        $query = Pengajuan::where('user_id', auth()->id())
            ->whereHas('dokumenBalasans');

        // Filter berdasarkan pencarian
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('perihal', 'like', "%{$search}%")
                  ->orWhere('nomor_registrasi', 'like', "%{$search}%")
                  ->orWhereHas('dokumenBalasans', function($qDoc) use ($search) {
                      $qDoc->where('jenis_surat', 'like', "%{$search}%");
                  });
            });
        }

        // Filter berdasarkan bulan
        if ($request->filled('month')) {
            $month = $request->month;
            $query->whereMonth('created_at', date('m', strtotime($month)))
                  ->whereYear('created_at', date('Y', strtotime($month)));
        }

        $pengajuans = $query->with(['dokumenBalasans' => function($q) {
            $q->latest();
        }])->latest()->get();

        if ($request->ajax()) {
            return view('pemohon.kotak-masuk._grid', compact('pengajuans'))->render();
        }

        return view('pemohon.kotak-masuk.index', compact('pengajuans'));
    }
}
