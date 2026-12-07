# Laporan Bullying

Aplikasi web untuk melaporkan dan menindaklanjuti kasus perundungan (bullying) terhadap siswa remaja di sekolah.

> Status: tahap perancangan (ERD dan flowchart). Terakhir diperbarui: 29 November 2026.

---

## Definisi

**Laporan Bullying** adalah aplikasi web tempat siswa melaporkan kasus perundungan yang dialami atau disaksikan. Laporan dikirim dengan identitas asli dan bukti (foto atau video), ditinjau oleh guru BK, divalidasi oleh wali kelas, lalu hasilnya disampaikan kembali kepada siswa sebagai umpan balik.

Pengguna aplikasi ada lima role:

| Role | Keterangan |
|---|---|
| Siswa (remaja) | Pembuat laporan, sebagai korban atau saksi |
| Wali kelas (guru wali) | Memvalidasi laporan siswa di kelas yang dipegangnya |
| Guru BK | Menerima dan meninjau laporan, mencatat tindak lanjut |
| Kepala sekolah | Melihat rekap laporan |
| Admin | Mengelola akun, data siswa, dan kelas |

---

## Tujuan

- Memudahkan siswa menyampaikan laporan perundungan.
- Mendokumentasikan laporan beserta buktinya agar bisa ditelusuri.
- Membuat alur penanganan jelas: siswa → guru BK → wali kelas → umpan balik ke siswa.
- Memberi kepala sekolah gambaran jumlah dan jenis kasus lewat rekap.
- Menjamin laporan dapat dipertanggungjawabkan: **pelapor tidak anonim**, identitasnya tercatat.

---

## Cara menggunakan di setiap role

> Catatan: daftar aksi per role di bawah masih draf dan dapat berubah saat perancangan berlanjut.

Semua role masuk lewat halaman login memakai **email atau nomor telepon** dan password.

### Siswa
1. Login ke akun.
2. Buat laporan baru: pilih peran sebagai **korban** atau **saksi**, isi tanggal dan lokasi kejadian, deskripsi.
3. Pilih satu atau beberapa **kategori** perundungan (misalnya fisik, verbal, siber).
4. Pilih satu atau beberapa **terlapor** dari pengguna yang sudah terdaftar.
5. Ambil **bukti** (foto atau video) memakai kamera. Bukti wajib, minimal satu.
6. Kirim laporan, lalu pantau status dan umpan balik di halaman laporan.

### Guru BK
1. Login, lalu lihat semua laporan yang masuk.
2. Tinjau isi laporan dan bukti, lalu beri tanggapan.
3. Teruskan ke wali kelas untuk divalidasi.
4. Catat tindak lanjut (konseling, mediasi, panggilan orang tua).

### Wali kelas
1. Login, lalu lihat laporan dari siswa di kelas yang dipegang.
2. Validasi laporan dan beri catatan.
3. Alasan wajib diisi bila laporan ditolak.

### Kepala sekolah
1. Login, lalu lihat ringkasan dan rekap laporan.
2. Memberi keputusan untuk kasus berat.

### Admin
1. Login, lalu kelola akun pengguna (siswa, guru, kepala sekolah).
2. Kelola data kelas dan penetapan wali kelas.

---

## Cara prosesnya

Alur pelaporan dari awal sampai akhir:

1. **Login.** Sistem mencari akun berdasarkan email atau nomor telepon, lalu memeriksa password. Jika berhasil, pengguna diarahkan ke dashboard sesuai role.
2. **Siswa membuat laporan** lengkap dengan kategori, terlapor, dan bukti. Status awal: `belum_ditanggapi`.
3. **Guru BK meninjau** laporan dan memberi tanggapan (tahap `review_bk`). Status menjadi `ditunggu`.
4. **Wali kelas memvalidasi** laporan (tahap `validasi_wali`).
5. **Hasil validasi:** laporan menjadi `diizinkan` atau `ditolak` (dengan alasan di catatan tanggapan).
6. **Siswa menerima umpan balik** berupa status dan catatan terakhir.
7. **Guru BK mencatat tindak lanjut** untuk laporan yang diizinkan.
8. **Kepala sekolah** melihat rekap.

### Status laporan

| Status | Arti |
|---|---|
| `belum_ditanggapi` | Laporan baru dikirim, belum ada tanggapan |
| `ditunggu` | Sedang diproses atau menunggu validasi |
| `diizinkan` | Laporan diterima dan ditindaklanjuti |
| `ditolak` | Laporan tidak diterima, disertai alasan |

### Dokumen perancangan

| File | Isi |
|---|---|
| `docs/erd-laporan-perundungan.html` | ERD interaktif (9 tabel dan relasinya) |
| `docs/rancangan-database-safevoice.html` | Kamus data dan relasi lengkap 9 tabel (acuan migration) |
| `docs/flowchart-login.html` | Flowchart login dengan simulasi langkah |
| `docs/flowchart-siswa.html` | Flowchart alur siswa (screening, form pelaporan, bukti & riwayat) |
| `docs/flowchart-bk-wali.html` | Flowchart kolaborasi paralel Guru BK & Wali Kelas |
| `docs/flowchart-export-data.html` | Flowchart ekspor data (rekap statistik Kepsek/Dinas & BAP kasus BK) |
| `docs/flowchart-admin.html` | Flowchart pengelolaan master data pengguna, kelas, dan kategori oleh admin |
| `docs/flowchart-sos-evaluasi.html` | Flowchart bantuan cepat (SOS BK piket) dan evaluasi pasca-kasus selesai (reopen case) |

---

## Fitur tambahan

- [ ] Verifikasi akun (OTP lewat email) untuk pendaftaran mandiri
- [ ] Lupa password
- [ ] Batas percobaan login
- [ ] Notifikasi saat status laporan berubah
- [x] Ekspor rekap (PDF atau Excel) & Berita Acara Kasus (BAP)
- [ ] Aturan siapa saja yang boleh melihat identitas pelapor

---

## Apa yang sekarang dikerjakan?

Posisi saat ini: **tahap perancangan dan setup database**.

- [x] Kebutuhan: tujuan, aktor, daftar aksi, keputusan awal
- [x] ERD & Kamus Data: 9 tabel beserta relasi
- [x] Flowchart login
- [x] Flowchart alur siswa
- [x] Flowchart kolaborasi Guru BK & Wali Kelas
- [x] Flowchart ekspor data & rekapitulasi
- [x] Flowchart pengelolaan akun & master data oleh admin
- [x] Flowchart bantuan cepat (SOS) & evaluasi kasus berulang (reopen)
- [ ] Wireframe tiap halaman dan hak akses per role
- [x] Persiapan database SQLite, migration, dan seeder (Admin, Kategori, Dummy Data)
- [ ] Eloquent Model & relasi antar tabel
- [ ] Pembuatan fitur per modul
- [ ] Pengujian dan rilis

---

## Penutup

Dokumen ini akan diperbarui seiring perkembangan proyek. Bagian yang bertanda "belum diputuskan" menunggu keputusan tim sebelum masuk ke tahap pembuatan fitur.

---

## Spesifikasi aplikasi

| Komponen | Keterangan | Status |
|---|---|---|
| Nama aplikasi | Laporan Bullying | Ditentukan |
| Framework | Laravel | Ditentukan (versi belum ditentukan) |
| Bahasa | PHP (mengikuti kebutuhan versi Laravel) | Ditentukan |
| Database | Relasional, jenis dan versi belum ditentukan | Belum ditentukan |
| Prefix tabel | `tb_` (diatur di `config/database.php`) | Ditentukan |
| Autentikasi | Bawaan Laravel, login memakai email atau nomor telepon | Ditentukan |
| Pembagian role | Kolom `role` di tabel `tb_users` | Ditentukan |
| Penyimpanan bukti | File di storage, database hanya menyimpan path | Ditentukan |
| Alat perancangan | HTML dengan canvas, Tailwind CSS, jQuery, Font Awesome (semua via CDN) | Dipakai di ERD dan flowchart |
| Tampilan aplikasi | Belum ditentukan | Belum ditentukan |

### Struktur database

Semua tabel memakai prefix `tb_` serta kolom `created_at` dan `updated_at`.

| Tabel | Fungsi |
|---|---|
| `tb_users` | Semua pengguna (siswa, wali kelas, guru BK, kepala sekolah, admin), dibedakan kolom `role` |
| `tb_kelas` | Data kelas dan wali kelasnya |
| `tb_kategori` | Daftar kategori perundungan |
| `tb_laporan` | Data inti laporan (pelapor, korban, peran pelapor, kejadian, status) |
| `tb_laporan_kategori` | Penghubung: satu laporan boleh banyak kategori |
| `tb_laporan_terlapor` | Penghubung: satu laporan boleh banyak terlapor |
| `tb_bukti_laporan` | Foto atau video bukti milik laporan |
| `tb_tanggapan` | Tanggapan guru BK dan validasi wali kelas |
| `tb_tindak_lanjut` | Catatan tindak lanjut oleh guru BK |

Kolom `tb_users` mengikuti bawaan Laravel (`name`, `email`, `email_verified_at`, `password`, `remember_token`) ditambah `no_telepon`, `role`, `nomor_induk`, dan `kelas_id`.

### Aturan penting

- Laporan **tidak boleh anonim**; pelapor dan terlapor adalah pengguna terdaftar.
- Bukti **wajib** ada, minimal satu per laporan.
- Pelapor bisa berperan sebagai **korban** atau **saksi**.
- Satu laporan boleh punya **banyak kategori** dan **banyak terlapor**.
- Guru wali sama dengan wali kelas (satu role).
