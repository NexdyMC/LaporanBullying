# Pembagian Tugas & Hak Akses Role (LaporBullying)

Dokumen ini merangkum tugas, batasan akses, dan tanggung jawab masing-masing dari **5 role** pada aplikasi **LaporBullying (SafeVoice)** (khusus 1 sekolah).

---

## 1. Ringkasan 5 Role

| Role | Nilai di Kolom `users.role` | Fokus Utama |
|---|---|---|
| **Siswa** | `siswa` | Membuat laporan, memantau progres, memakai SOS, dan evaluasi keamanan |
| **Wali Kelas** | `guru` | Memantau laporan siswa di kelasnya dan memberi catatan observasi |
| **Guru BK** | `guru_bk` | Memverifikasi bukti, memproses kasus, mencatat tindak lanjut, piket SOS, & cetak BAP |
| **Kepala Sekolah** | `kepala_sekolah` | Memantau statistik tren kasus dan mengekspor rekapitulasi sekolah |
| **Admin** | `admin` | Mengelola akun pengguna, data kelas & wali kelas, serta kategori perundungan |

---

## 2. Rincian Tugas Masing-Masing Role

### A. Siswa (`siswa`)
- **Membuat Laporan:** Mengisi form multi-step (peran `korban` atau `saksi`, tanggal, lokasi, kategori, terlapor beserta kelas, kronologi, dan **wajib minimal 1 bukti**).
- **Kerahasiaan Identitas:** Dapat mencentang opsi **rahasiakan identitas** dari pihak terlapor.
- **Darurat SOS:** Menghubungi Guru BK piket secara cepat saat kondisi mendesak.
- **Pemantauan & Evaluasi:** Memantau status (`diterima` → `diverifikasi` → `diproses` → `selesai` / `ditolak`), membaca tanggapan, serta melakukan konfirmasi **`Sudah Aman`** atau **`Buka Kembali (Reopen)`** jika perundungan terulang.

### B. Wali Kelas (`guru`)
- **Lingkup Terbatas Kelas:** Hanya dapat melihat laporan yang melibatkan siswa di **kelas yang dipegangnya**.
- **Catatan Observasi:** Membaca kronologi dan bukti, lalu menambahkan catatan pendukung ke tabel `tanggapan` untuk membantu penanganan Guru BK.

### C. Guru BK (`guru_bk`)
- **Kotak Masuk Semua Laporan:** Melihat seluruh laporan masuk dari semua kelas, termasuk prioritas **Kasus Reopen**.
- **Verifikasi & Keputusan Status:** Menolak laporan yang tidak valid (disertai alasan di `tanggapan`) atau memproses laporan valid (`diproses` → `selesai`).
- **Tindak Lanjut Resmi:** Mencatat tindakan nyata di tabel `tindak_lanjut` (`konseling`, `mediasi`, `panggilan_orang_tua`, `pembinaan`, `sanksi`).
- **Piket SOS & Cetak BAP:** Mengatur status piket SOS dan mengekspor **Berita Acara Kasus (BAP PDF)** per kasus.

### D. Kepala Sekolah (`kepala_sekolah`)
- **Monitoring Statistik:** Melihat ringkasan jumlah kasus, tren per kategori, dan sebaran per kelas.
- **Ekspor Rekap:** Mengunduh rekapitulasi laporan (PDF / Excel) dalam bentuk data agregat untuk evaluasi sekolah maupun laporan ke Dinas Pendidikan.

### E. Admin (`admin`)
- **Kelola Pengguna (`users`):** Menambah, mengedit, menonaktifkan akun, dan melakukan **reset password** siswa.
- **Kelola Kelas (`kelas`):** Membuat data kelas dan menetapkan **Wali Kelas** (`wali_kelas_id`).
- **Kelola Kategori (`kategori`):** Mengelola daftar jenis perundungan.

---

## 3. Matriks Hak Akses Singkat

| Fitur / Data | Siswa | Wali Kelas | Guru BK | Kepala Sekolah | Admin |
|---|:---:|:---:|:---:|:---:|:---:|
| Buat Laporan & Upload Bukti | ✓ | - | - | - | - |
| Lihat Laporan Sendiri | ✓ | - | - | - | - |
| Lihat Laporan Kelasnya | - | ✓ | ✓ | - | - |
| Lihat Semua Laporan | - | - | ✓ | - | - |
| Tambah Tanggapan / Observasi | - | ✓ | ✓ | - | - |
| Ubah Status & Catat Tindak Lanjut | - | - | ✓ | - | - |
| Evaluasi Aman / Reopen Kasus | ✓ | - | - | - | - |
| Ekspor BAP Kasus (PDF) | - | - | ✓ | - | - |
| Lihat Statistik & Ekspor Rekap | - | - | - | ✓ | - |
| Kelola Users, Kelas, & Kategori | - | - | - | - | ✓ |
