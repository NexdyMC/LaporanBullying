# Daftar Fitur Aplikasi LaporBullying (SafeVoice)

Aplikasi web pelaporan, pemantauan, dan penanganan kasus perundungan (*bullying*) siswa di lingkungan sekolah secara aman, terstruktur, dan terdokumentasi.

---

## Tujuan

1. Menjadi dokumentasi acuan seluruh fitur aplikasi **LaporBullying** dari sisi pengguna maupun pengembang.
2. Memastikan setiap fitur memiliki kejelasan fungsi, lokasi tampilan, file perancangan, serta peran pengguna yang berhak mengaksesnya.

---

## Alasan

Karena pengembangan dilakukan secara bertahap (dan sering berpindah tempat/perangkat), dokumentasi fitur dengan format **5W 1H** memudahkan siapa pun memahami *apa*, *di mana*, *siapa*, *kapan*, *kenapa*, dan *bagaimana* setiap fitur bekerja sebelum masuk ke tahap coding Laravel.

---

## Daftar Isi

- [1. Fitur-Fitur](#1-fitur-fitur)
  - [1.1 Autentikasi & Lupa Password](#11-autentikasi--lupa-password)
  - [1.2 Home Siswa & Bantuan Darurat (SOS)](#12-home-siswa--bantuan-darurat-sos)
  - [1.3 Pelaporan Multi-Step & Privasi Identitas](#13-pelaporan-multi-step--privasi-identitas)
  - [1.4 Riwayat Laporan & Evaluasi Pasca-Kasus (Reopen)](#14-riwayat-laporan--evaluasi-pasca-kasus-reopen)
  - [1.5 Kolaborasi Penanganan (Wali Kelas & Guru BK)](#15-kolaborasi-penanganan-wali-kelas--guru-bk)
  - [1.6 Rekapitulasi & Ekspor Data (Statistik & BAP)](#16-rekapitulasi--ekspor-data-statistik--bap)
  - [1.7 Manajemen Master Data (Admin)](#17-manajemen-master-data-admin)
  - [1.8 Profil Pengguna](#18-profil-pengguna)

---

## 1. Fitur-Fitur

### 1.1 Autentikasi & Lupa Password

**Deskripsi Singkat:**  
Gerbang masuk aplikasi menggunakan email atau nomor telepon dan password, dilengkapi alur pemulihan kata sandi.

**Tujuan:**  
Memastikan hanya pengguna terdaftar di sekolah yang dapat masuk dan langsung diarahkan ke dashboard sesuai rolenya.

**Lokasi, File, dan Sasaran:**  
- **Ada di mana:** Halaman Login (`/login`), Lupa Password (`/forgot-password`), Reset Password (`/reset-password`).
- **Di file mana:** `docs/flowchart-login.html`, `docs/FORGOTPASS.md`.
- **Untuk siapa:** Semua role (`siswa`, `guru`, `guru_bk`, `kepala_sekolah`, `admin`).

---

- **Apa:** Sistem login multi-role dan reset password via token email atau bantuan sekolah.
- **Di mana:** Halaman Login dan halaman Lupa/Reset Password.
- **Siapa:** Seluruh pengguna terdaftar di tabel `users`.
- **Kapan:** Setiap kali pengguna membuka aplikasi sebelum mengakses dashboard.
- **Kenapa:** Mencegah akun anonim/palsu dan menjaga keamanan data laporan yang bersifat rahasia.
- **Bagaimana:** Pengguna memasukkan email/no. telepon dan password; sistem mencocokkan dengan `users`, membuat sesi, lalu mengarahkan ke dashboard sesuai `role`. Jika lupa password, pengguna meminta tautan token (`password_reset_tokens`) atau meminta reset ke Wali Kelas/Admin.

---

### 1.2 Home Siswa & Bantuan Darurat (SOS)

**Deskripsi Singkat:**  
Halaman utama siswa setelah login yang menampilkan sapaan, kartu aksi cepat, artikel edukasi, dan tombol darurat SOS ke Guru BK piket.

**Tujuan:**  
Memberi akses cepat baik untuk melapor normal maupun meminta bantuan darurat saat situasi mendesak.

**Lokasi, File, dan Sasaran:**  
- **Ada di mana:** Halaman Home Siswa (`/siswa/home`).
- **Di file mana:** `docs/wireframe-home-siswa.html`, `docs/flowchart-sos-evaluasi.html`.
- **Untuk siapa:** `siswa` (dan pengaturan status piket oleh `guru_bk`).

---

- **Apa:** Dashboard ringkas siswa berisi kartu Buat Laporan, Riwayat, Darurat SOS, Status Terakhir, dan Artikel Edukasi.
- **Di mana:** Halaman Home Siswa setelah login.
- **Siapa:** Siswa sebagai pelapor/pengakses dan Guru BK piket sebagai penerima panggilan darurat.
- **Kapan:** Saat siswa baru login atau sedang dalam kondisi perundungan mendesak.
- **Kenapa:** Siswa yang panik membutuhkan tombol bantuan instan tanpa harus mengisi form panjang terlebih dahulu.
- **Bagaimana:** Siswa menekan tombol **Hubungi SOS** yang terhubung langsung ke WhatsApp/telepon Guru BK piket aktif, dan sistem mencatat log daruratnya.

---

### 1.3 Pelaporan Multi-Step & Privasi Identitas

**Deskripsi Singkat:**  
Formulir pelaporan 4 langkah (*wizard*) yang membedakan input antara **Korban** dan **Saksi**, lengkap dengan opsi merahasiakan identitas dan unggah bukti *drag & drop*.

**Tujuan:**  
Membuat siswa nyaman mengisi laporan tanpa merasa terbebani form panjang, sekaligus menjamin kelengkapan bukti.

**Lokasi, File, dan Sasaran:**  
- **Ada di mana:** Pusat Pelaporan (`/siswa/laporan`) dan Form Buat Laporan (`/siswa/laporan/buat`).
- **Di file mana:** `docs/wireframe-laporan.html`, `docs/wireframe-form-laporan.html`, `docs/flowchart-siswa.html`.
- **Untuk siapa:** `siswa`.

---

- **Apa:** Formulir 4 langkah (Peran & Privasi → Tanggal & Lokasi → Kategori & Terlapor wajib kelas → Bukti Drag & Drop & Kronologi).
- **Di mana:** Halaman Pusat Pelaporan dan Form Multi-Step Siswa.
- **Siapa:** Siswa yang berperan sebagai **Korban** atau **Saksi**.
- **Kapan:** Saat siswa mengalami atau menyaksikan tindakan perundungan.
- **Kenapa:** Form bertahap mengurangi stres siswa remaja, dan opsi privasi melindungi saksi dari pembalasan pelaku.
- **Bagaimana:** Siswa memilih peran (jika Saksi, wajib isi nama & kelas korban), melengkapi 4 langkah, lalu mengirim ke database (`laporan`, `laporan_kategori`, `laporan_terlapor`, `bukti_laporan`) dengan status awal `diterima`.

---

### 1.4 Riwayat Laporan & Evaluasi Pasca-Kasus (Reopen)

**Deskripsi Singkat:**  
Halaman daftar arsip laporan siswa beserta detail progres 4 tahap dan fitur konfirmasi keamanan setelah kasus selesai.

**Tujuan:**  
Memberi transparansi proses penanganan dan memastikan perundungan tidak terulang setelah kasus ditutup.

**Lokasi, File, dan Sasaran:**  
- **Ada di mana:** Halaman Riwayat (`/siswa/riwayat`) dan Detail Laporan (`/siswa/laporan/{id}`).
- **Di file mana:** `docs/wireframe-riwayat-siswa.html`, `docs/flowchart-sos-evaluasi.html`.
- **Untuk siapa:** `siswa` (dan notifikasi prioritas ke `guru_bk`).

---

- **Apa:** Daftar laporan dengan filter status, stepper 4 tahap, catatan tanggapan, dan tombol evaluasi `Aman` / `Reopen`.
- **Di mana:** Menu Riwayat dan halaman Detail Laporan Siswa.
- **Siapa:** Siswa pelapor/korban, dengan hasil reopen diteruskan ke Guru BK.
- **Kapan:** Setelah siswa mengirim laporan, terutama saat status laporan berubah menjadi `selesai`.
- **Kenapa:** Kasus di atas kertas belum tentu berarti korban sudah aman di lapangan.
- **Bagaimana:** Siswa memantau status dan membaca catatan Wali Kelas/BK. Jika status `selesai` tetapi perundungan terulang, siswa menekan tombol **Reopen**, mengisi alasan, dan status naik kembali menjadi `diproses (reopened)`.

---

### 1.5 Kolaborasi Penanganan (Wali Kelas & Guru BK)

**Deskripsi Singkat:**  
Sistem kerja paralel di mana laporan siswa masuk serentak ke dashboard Guru BK dan Wali Kelas terkait.

**Tujuan:**  
Menghilangkan birokrasi lambat dan menggabungkan observasi harian Wali Kelas dengan keahlian penanganan Guru BK.

**Lokasi, File, dan Sasaran:**  
- **Ada di mana:** Dashboard Wali Kelas (`/wali/dashboard`) dan Dashboard Guru BK (`/bk/dashboard`).
- **Di file mana:** `docs/wireframe-dashboard-staf.html`, `docs/flowchart-bk-wali.html`.
- **Untuk siapa:** `guru` (Wali Kelas) dan `guru_bk`.

---

- **Apa:** Kotak masuk laporan paralel, form catatan observasi (`tanggapan`), dan form tindakan resmi (`tindak_lanjut`).
- **Di mana:** Dashboard Staf (pilihan layout Sidebar Responsif).
- **Siapa:** Wali Kelas (khusus siswa di kelasnya) dan Guru BK (semua kelas).
- **Kapan:** Segera setelah siswa mengirimkan laporan baru.
- **Kenapa:** Agar penanganan cepat, objektif lintas kelas, dan Wali Kelas tetap mengetahui kondisi anak didiknya.
- **Bagaimana:** Wali Kelas menambahkan catatan observasi ke `tanggapan`; Guru BK memverifikasi bukti (tolak atau proses), mencatat `tindak_lanjut` (*konseling, mediasi, panggilan orang tua, pembinaan, sanksi*), dan menutup kasus menjadi `selesai`.

---

### 1.6 Rekapitulasi & Ekspor Data (Statistik & BAP)

**Deskripsi Singkat:**  
Fitur melihat grafik/statistik tren perundungan sekolah serta mengunduh laporan dalam bentuk rekap agregat atau Berita Acara Kasus (BAP).

**Tujuan:**  
Mendukung pengambilan kebijakan Kepala Sekolah dan menyediakan dokumen resmi saat mediasi orang tua atau pelaporan Dinas.

**Lokasi, File, dan Sasaran:**  
- **Ada di mana:** Dashboard Kepala Sekolah (`/kepsek/dashboard`) dan Detail Kasus Guru BK (`/bk/laporan/{id}`).
- **Di file mana:** `docs/flowchart-export-data.html`, `docs/wireframe-dashboard-staf.html`.
- **Untuk siapa:** `kepala_sekolah` (Rekap Statistik) dan `guru_bk` (BAP Kasus PDF).

---

- **Apa:** Statistik tren kasus dan generator dokumen PDF/Excel (Rekap Anonim & BAP Resmi).
- **Di mana:** Dashboard Kepala Sekolah dan halaman Detail Kasus Guru BK.
- **Siapa:** Kepala Sekolah (hanya melihat & ekspor rekap) dan Guru BK (cetak BAP per kasus).
- **Kapan:** Saat evaluasi bulanan/semester atau saat melakukan mediasi resmi dengan orang tua.
- **Kenapa:** Menjaga privasi korban pada laporan statistik umum sekaligus menyediakan bukti tertulis yang sah untuk kasus tertentu.
- **Bagaimana:** Pengguna memilih filter periode/kelas/kategori lalu menekan tombol **Ekspor Rekap (PDF/Excel)** atau **Ekspor BAP PDF** pada kasus terpilih.

---

### 1.7 Manajemen Master Data (Admin)

**Deskripsi Singkat:**  
Panel pengelolaan data inti sekolah meliputi akun pengguna, data kelas & wali kelas, serta daftar kategori perundungan.

**Tujuan:**  
Menjaga agar data siswa, guru, kelas, dan kategori selalu akurat dan siap digunakan oleh seluruh fitur aplikasi.

**Lokasi, File, dan Sasaran:**  
- **Ada di mana:** Dashboard Admin (`/admin/dashboard`, `/admin/users`, `/admin/kelas`, `/admin/kategori`).
- **Di file mana:** `docs/flowchart-admin.html`, `docs/wireframe-dashboard-staf.html`.
- **Untuk siapa:** `admin`.

---

- **Apa:** Modul CRUD untuk tabel `users`, `kelas`, dan `kategori`, plus tombol reset password siswa.
- **Di mana:** Dashboard Admin melalui menu Sidebar.
- **Siapa:** Admin sekolah.
- **Kapan:** Sebelum aplikasi digunakan (setup awal) dan setiap ada siswa/guru baru, kenaikan kelas, atau permintaan reset password.
- **Kenapa:** Seluruh relasi laporan, wali kelas, dan hak akses bergantung pada keakuratan master data ini.
- **Bagaimana:** Admin menambah/mengubah data lewat form tabel, menetapkan `wali_kelas_id` pada tiap kelas, dan mereset password siswa ke default bila diperlukan.

---

### 1.8 Profil Pengguna

**Deskripsi Singkat:**  
Halaman ringkas untuk melihat identitas sekolah, memperbarui kontak aktif (email & nomor WhatsApp), dan keluar dari sesi login.

**Tujuan:**  
Memastikan nomor kontak pengguna selalu aktif dan menyediakan tombol logout yang jelas.

**Lokasi, File, dan Sasaran:**  
- **Ada di mana:** Halaman Profil (`/profil`).
- **Di file mana:** `docs/wireframe-profil.html`.
- **Untuk siapa:** Semua role (`siswa`, `guru`, `guru_bk`, `kepala_sekolah`, `admin`).

---

- **Apa:** Tampilan identitas akun, form ubah email/no. telepon, tombol Logout, serta info nama & versi aplikasi.
- **Di mana:** Halaman Profil (diakses dari nama & avatar di pojok kanan atas).
- **Siapa:** Seluruh pengguna yang sedang login.
- **Kapan:** Saat pengguna ingin mengecek data dirinya, mengganti nomor WhatsApp, atau keluar dari perangkat.
- **Kenapa:** Nomor telepon/WA yang aktif penting untuk koordinasi darurat, sedangkan data NIS/kelas dikunci agar tidak diubah sembarangan.
- **Bagaimana:** Pengguna mengklik profil di Navbar, memperbarui email/no. telepon lalu klik **Simpan Perubahan**, atau klik **Keluar (Logout)** untuk mengakhiri sesi.
