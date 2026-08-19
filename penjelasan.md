# Penjelasan Sistem E-Audiensi DPRD Kabupaten Garut

Sistem Informasi E-Audiensi adalah platform digital yang memfasilitasi masyarakat atau instansi untuk mengajukan permohonan audiensi atau penyampaian aspirasi/aksi kepada DPRD Kabupaten Garut secara online. Sistem ini mendigitalisasi proses persuratan internal DPRD sehingga menjadi transparan, terukur, dan *real-time*.

## 1. Role (Aktor) yang Terlibat
Sistem ini memiliki 6 (enam) role utama:
1. **Pemohon (Masyarakat/Instansi):** Aktor eksternal yang mengajukan permohonan audiensi.
2. **Tata Usaha (TU):** Aktor internal (gerbang utama) yang memverifikasi, meregistrasi surat, mencetak dan mendistribusikan lembar disposisi, serta mengirim surat balasan akhir.
3. **Pimpinan (Pim):** Aktor pengambil kebijakan tertinggi yang menelaah surat dan memberikan arahan disposisi.
4. **Sekretaris Dewan (Sekwan):** Aktor struktural (manajemen) yang menerima disposisi dari pimpinan dan meneruskannya ke bagian pengelola teknis.
5. **Kabag Umum:** Aktor yang menerima instruksi dari Sekwan untuk didisposisikan ke ranah pelaksana teknis (komisi/bagian terkait).
6. **Notulen Komisi:** Aktor pelaksana teknis yang memverifikasi dan mengecek ketersediaan jadwal pada kalender dewan (menerima atau menolak/mengajukan reschedule).

---

## 2. Fitur Keamanan & Autentikasi (Login)
Sistem ini membedakan cara masuk (Login) berdasarkan jenis aktor untuk menjaga keamanan dan validitas data:
- **Bagi Masyarakat/Instansi (Pemohon):** 
  - Bisa melakukan pendaftaran mandiri (Register) melalui pengisian form.
  - Mendukung **Single Sign-On (SSO) Google** (`auth/google`). Masyarakat dapat masuk secara instan menggunakan akun Gmail mereka tanpa perlu menghafal kata sandi.
  - Identitas utama menggunakan NIK (Nomor Induk Kependudukan).
- **Bagi Aparatur Sipil Negara/Pegawai (Aktor Internal 2-6):**
  - Tidak ada menu register mandiri untuk publik. Akun dibuat dan dikelola secara internal oleh admin sistem.
  - Identitas masuk menggunakan NIP (Nomor Induk Pegawai) 18 digit.

---

## 3. Alur Sistem (Workflow Disposisi)

Berikut adalah alur lengkap perjalanan sebuah surat dari awal hingga selesai (keputusan akhir):

1. **Pemohon** -> Mengajukan surat permohonan (Upload PDF form audiensi).
2. **Tata Usaha (TU)** -> Melakukan *Verifikasi & Registrasi Masuk* (mengecek kelengkapan surat dari pemohon).
3. **Pimpinan** -> Melakukan *Telaah & Input Arahan Disposisi* (menyetujui dan memberi arahan untuk diteruskan).
4. **Tata Usaha (TU)** -> Melakukan *Distribusi Lembar Disposisi* (meneruskan arahan dari Pimpinan ke Sekwan).
5. **Sekwan** -> Melakukan *Penerusan Berkas Struktural* ke Kabag Umum.
6. **Kabag Umum** -> Melakukan *Disposisi ke Sub-Bagian Teknis* (meneruskan ke Notulen Komisi).
7. **Notulen Komisi** -> Melakukan *Pengecekan Kalender Jadwal* dengan 2 skenario:
   - **Skenario A - Jadwal Tersedia (Approve):** Status dinyatakan selesai pada tahap pengecekan. TU selanjutnya akan membuat dan mengunggah **Surat Penerimaan Audiensi** ke akun Pemohon.
   - **Skenario B - Jadwal Bentrok (Reject):** Notulen Komisi melaporkan jadwal bentrok. Laporan naik kembali secara berjenjang (melalui Kabag Umum -> Pimpinan) untuk meminta arahan **Penjadwalan Ulang (Reschedule)**. Setelah Pimpinan memberikan instruksi *Reschedule*, Kabag Umum akan menginstruksikan TU, lalu TU membuat **Surat Penjadwalan Ulang** dan mengunggahnya ke akun Pemohon.

---

## 4. Penjelasan Detail Menu Masing-Masing Aktor

### A. Pemohon
- **Dasbor:** Halaman beranda utama yang menampilkan statistik ringkasan pengajuan, serta informasi pemberitahuan terbaru.
- **Buat Pengajuan:** Form untuk mengisi detail audiensi (tanggal usulan, perihal, instansi, dll) dan tempat wajib untuk *mengunggah (upload)* dokumen surat pengajuan resmi berformat PDF.
- **Riwayat & Lacak Status (Tracking):** Menu penting bagi masyarakat untuk memantau pergerakan surat mereka secara *real-time* (sedang berada di meja TU, Pimpinan, Sekwan, Kabag Umum, atau Notulen).
- **Kotak Masuk:** Menampilkan notifikasi dan tempat untuk mengunduh (download) surat balasan/putusan akhir dari pihak DPRD (baik itu Surat Penerimaan ataupun Surat Penjadwalan Ulang).
- **Profil:** Tempat untuk mengubah informasi data diri dan kata sandi (menggunakan nomor NIK untuk masyarakat sipil).

### B. Tata Usaha (TU)
- **Dasbor:** Menampilkan metrik dan ringkasan seluruh surat masuk dan statistik pergerakan status surat di dewan.
- **Surat Masuk:** Menampilkan daftar permohonan baru dari masyarakat. TU bertugas menekan tombol **Verifikasi** untuk mengecek kelengkapan berkas fisik dan keaslian dokumen di menu ini.
- **Disposisi:** Menu untuk menindaklanjuti berkas yang sudah diverifikasi (mengirimnya ke Pimpinan) serta mendistribusikan lembar disposisi dari Pimpinan ke Sekwan.
- **Surat Balasan:** Tempat TU mengunggah dokumen surat balasan resmi yang telah ditandatangani dan dicap (berupa PDF). Dokumen yang diunggah di sini akan otomatis terkirim ke *Kotak Masuk* milik Pemohon.
- **Arsip & Laporan:** Fitur rekapitulasi, cetak laporan bulanan/tahunan, dan penyimpanan arsip digital agar memori data tidak hilang.
- **Profil:** Manajemen profil akun pegawai TU (menggunakan NIP 18 digit).

### C. Pimpinan
- **Dasbor:** Ringkasan surat-surat baru yang perlu segera ditelaah dan diputuskan.
- **Telaah & Disposisi:** Pimpinan dapat melihat detail berkas (membaca PDF) yang masuk dari TU, menelaah isinya, dan mengetikkan **Arahan Disposisi** resmi secara sistem. Arahan ini akan turun kembali ke TU.
- **Arahan Penjadwalan Ulang:** Sebuah antrean khusus jika terjadi bentrok jadwal usulan (laporan dari Notulen Komisi). Pimpinan menggunakan menu ini untuk menyetujui proses *Reschedule* dan memberikan instruksi penjadwalan ulang ke staf di bawahnya.
- **Profil:** Manajemen profil akun Pimpinan (menggunakan NIP).

### D. Sekwan (Sekretaris Dewan)
- **Dasbor:** Ringkasan jumlah disposisi yang sedang dikerjakan.
- **Disposisi Masuk & Teruskan:** Menu untuk menerima notifikasi disposisi dari Pimpinan yang telah didistribusikan oleh TU. Sekwan akan membacanya dan menekan aksi **Teruskan** (Forward) untuk menyalurkannya secara struktural kepada Kabag Umum.
- **Profil:** Manajemen profil akun Sekwan (menggunakan NIP).

### E. Kabag Umum
- **Dasbor:** Ringkasan jumlah pekerjaan disposisi yang harus diteruskan.
- **Disposisi:** Menerima disposisi (arahan) dari Sekwan dan mendisposisikannya ke ranah teknis, yaitu bagian **Notulen Komisi** (bagian pencocokan jadwal rapat dewan).
- **Penjadwalan Ulang (Reschedule):** Jika Notulen Komisi menekan tombol tolak/bentrok dan Pimpinan telah memberikan restu *Reschedule*, Kabag Umum bertugas menekan tombol instruksi ke TU agar TU segera menerbitkan surat penjadwalan ulang bagi masyarakat tersebut.
- **Profil:** Manajemen profil akun Kabag Umum (menggunakan NIP).

### F. Notulen Komisi
- **Dasbor:** Ringkasan agenda dan status sinkronisasi penjadwalan dewan.
- **Cek Jadwal (Kalender):** Fitur kalender/jadwal untuk melihat ketersediaan waktu dari agenda internal DPRD (seperti paripurna, kunker, dll) agar audiensi tidak tabrakan dengan acara lain.
- **Tindak Lanjut Audiensi:** Menu final pengecekan berkas yang didisposisikan oleh Kabag Umum. Notulen akan membandingkan dengan jadwal dewan:
  - Tombol **Terima Jadwal (Approve):** Ditekan jika jadwal dewan kosong/bersedia. Setelah ditekan, sistem otomatis meminta TU (Tata Usaha) untuk membuat Surat Penerimaan.
  - Tombol **Tolak/Bentrok (Reject):** Ditekan jika jadwal dewan sudah padat. Notulen wajib mengisi alasan penolakan, lalu sistem akan meneruskan laporan ini ke atas (ke Kabag Umum hingga Pimpinan) guna memulai proses *Reschedule*.
- **Profil:** Manajemen profil akun Notulen Komisi (menggunakan NIP).
