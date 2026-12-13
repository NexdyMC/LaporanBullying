# FOLDER-VIEW: Struktur `resources/views` LaporBullying

Dokumen ini menjelaskan isi folder `resources/views` untuk 5 peran: **Siswa**, **Guru BK**, **Wali Kelas**, **Kepala Sekolah**, dan **Admin**.

## 1. Prinsip

1. **Halaman yang sama dipakai bersama.** Profil, kerangka halaman (layout), navbar, dan potongan tampilan laporan ditulis sekali, lalu perbedaan peran diatur lewat data dan kondisi `@if`, bukan dengan menyalin file.
2. **Halaman dengan tujuan berbeda dipisah per peran.** Beranda, daftar laporan, dan rekap isinya memang berbeda, jadi masing-masing punya file di folder perannya.
3. **Akses dijaga di server.** Menyembunyikan menu belum cukup. Tiap grup route dipasang middleware peran, misalnya `role:guru_bk`.
4. **Semua file berekstensi `.blade.php`.** File `.html` tidak bisa ditampilkan lewat `view()`.

## 2. Peran dan folder

| Peran | Nilai `role` | Folder | Prefix route |
|---|---|---|---|
| Siswa | `siswa` | `dashboard/siswa` | `/siswa` |
| Guru BK | `guru_bk` | `dashboard/guru_bk` | `/guru-bk` |
| Wali Kelas | `guru` | `dashboard/guru_wali` | `/wali-kelas` |
| Kepala Sekolah | `kepala_sekolah` | `dashboard/sekolah` | `/sekolah` |
| Admin | `admin` | `dashboard/admin` | `/admin` |

## 3. Struktur lengkap

```
resources/views/
├── welcome.blade.php                  Halaman utama sebelum login (navbar, hero, Tentang, Tujuan, Panduan, Dampak, FAQ, footer)
├── dashboard.blade.php                (opsional) hanya pengarah: setelah login, alihkan ke beranda sesuai peran
│
├── layouts/                           KERANGKA HALAMAN (ditulis sekali)
│   ├── app.blade.php                  Kerangka halaman dalam: head, Tailwind config, token warna, tema terang/gelap, navbar, footer, toast
│   ├── auth.blade.php                 Kerangka halaman masuk/daftar: tombol tema fixed di kanan atas, tanpa navbar
│   └── plain.blade.php                Kerangka polos tanpa navbar dan footer (form laporan 4 langkah, darurat SOS layar penuh)
│
├── components/                        POTONGAN TAMPILAN YANG DIPAKAI BERULANG
│   ├── navbar.blade.php               Navbar. Isi menu dibaca dari config/menu.php sesuai peran yang login
│   ├── user-menu.blade.php            Menu avatar: Profil dan Keluar (dengan konfirmasi)
│   ├── theme-toggle.blade.php         Tombol tema terang/gelap (menyimpan pilihan di localStorage)
│   ├── alert-banner.blade.php         Banner pesan error atau sukses dengan tombol tutup
│   ├── toast.blade.php                Notifikasi kecil di bawah layar
│   ├── confirm-modal.blade.php        Kotak konfirmasi (keluar, tolak laporan, dan lain-lain)
│   ├── status-badge.blade.php         Lencana status berikon: Diterima, Ditinjau, Diproses, Selesai, Ditolak, Reopen
│   ├── stat-card.blade.php            Kartu angka untuk dashboard
│   ├── empty-state.blade.php          Tampilan "belum ada data"
│   ├── password-input.blade.php       Kolom password dengan tombol lihat/sembunyikan
│   ├── file-dropzone.blade.php        Area unggah bukti (klik atau tarik file)
│   └── timeline-log.blade.php         Pohon riwayat berbentuk kartu chat (dipakai Siswa, Guru BK, Wali Kelas)
│
├── auth/                              HALAMAN MASUK (semua peran)
│   ├── login.blade.php                Login dengan username atau email, banner error
│   ├── register.blade.php             Daftar: panel kiri gradasi hijau-cyan, panel kanan form + tombol Google
│   ├── forgot.blade.php               Reset password: kirim tautan ke HP, validasi email ketat, jeda kirim ulang
│   ├── reset.blade.php                Buat password baru lewat tautan; tampilan tautan kedaluwarsa
│   └── lengkapi-data.blade.php        (disarankan) nama, kelas, nomor HP setelah daftar, terutama lewat Google
│
├── profil/                            SATU PROFIL UNTUK SEMUA PERAN
│   ├── index.blade.php                Kartu profil, informasi, info aplikasi (Copyright Nexdy Experiment v1.5)
│   └── partials/
│       ├── siswa.blade.php            Bagian khusus siswa: foto, kelas, Wali Kelas, ubah HP, ubah password, sakelar privasi
│       └── staff.blade.php            Bagian khusus guru, kepala sekolah, admin: ubah email dan nomor WhatsApp
│
├── laporan/partials/                  POTONGAN LAPORAN YANG DIPAKAI BERSAMA
│   ├── info.blade.php                 Ringkasan laporan: tanggal, lokasi, kategori, peran pelapor, korban, terlapor, kronologi
│   ├── bukti.blade.php                Daftar bukti (foto, video, dokumen)
│   └── riwayat.blade.php              Timeline log; membaca flag tampil_ke_siswa agar catatan internal tersembunyi dari siswa
│
├── dashboard/
│   ├── siswa/                         → bagian 4.1
│   ├── guru_bk/                       → bagian 4.2
│   ├── guru_wali/                     → bagian 4.3
│   ├── sekolah/                       → bagian 4.4
│   └── admin/                         → bagian 4.5
│
├── pdf/                               TEMPLATE CETAK (bukan halaman menu)
│   ├── bap.blade.php                  Berita Acara Kasus per kasus (dibuat dari detail kasus Guru BK)
│   └── rekap.blade.php               Rekap untuk diunduh Kepala Sekolah sebagai PDF
│
├── artikel/show.blade.php             Isi artikel edukasi (dibuka dari beranda siswa)
├── legal/
│   ├── ketentuan.blade.php            Ketentuan Layanan
│   └── privasi.blade.php              Kebijakan Privasi
└── errors/                            403, 404, 419 (sesi habis), 500
```

Menu navbar tiap peran disimpan di satu tempat, `config/menu.php`, lalu dibaca komponen `navbar`:

```php
return [
    'siswa'          => [['Home', 'siswa.beranda'], ['Laporan', 'siswa.laporan'], ['Riwayat', 'siswa.riwayat'], ['Darurat', 'siswa.darurat']],
    'guru_bk'        => [['Dashboard', 'bk.beranda'], ['Semua Laporan', 'bk.laporan'], ['Kasus Reopen', 'bk.reopen'], ['Tindak Lanjut', 'bk.tindak'], ['Jadwal Piket SOS', 'bk.piket']],
    'guru'           => [['Dashboard', 'wali.beranda'], ['Laporan Kelas Saya', 'wali.laporan'], ['Daftar Siswa Kelas', 'wali.siswa']],
    'kepala_sekolah' => [['Dashboard', 'ks.beranda'], ['Rekap per Kategori', 'ks.kategori'], ['Rekap per Kelas', 'ks.kelas'], ['Ekspor Rekap', 'ks.ekspor']],
    'admin'          => [['Dashboard', 'admin.beranda'], ['Data Pengguna', 'admin.pengguna'], ['Data Kelas & Wali', 'admin.kelas'], ['Kategori Perundungan', 'admin.kategori']],
];
```

Menu **Profil** dan **Keluar** ada di menu avatar untuk semua peran, jadi tidak perlu masuk daftar di atas.

## 4. Isi folder per peran

### 4.1 Siswa: `dashboard/siswa/`

Siswa hanya melihat laporan yang ia buat sendiri.

| File | Menu | Isi |
|---|---|---|
| `beranda.blade.php` | Home | Sapaan sesuai jam (Good morning/afternoon/evening), ringkasan Total/Berjalan/Selesai, 3 kartu menu cepat, tabel riwayat ringkas, progress bar 4 tahap, progres hari ini, 3 artikel edukasi |
| `laporan.blade.php` | Laporan | Pintu masuk membuat laporan dan tombol menuju formulir |
| `form-laporan.blade.php` | Laporan | Formulir 4 langkah: peran, tanggal dan lokasi, kategori dan terlapor, bukti dan kronologi. Memakai `layouts/plain` |
| `riwayat.blade.php` | Riwayat | Pohon riwayat berbentuk kartu chat per laporan, chip filter status, pencarian, penilaian aman atau Reopen. Hanya status, alasan penolakan, dan jenis tindak lanjut yang tampil |
| `darurat.blade.php` | Darurat | SOS layar penuh: waktu, lonceng berbunyi, hitung mundur 5 detik, popup lokasi, telepon, tombol geser. Memakai `layouts/plain` |

### 4.2 Guru BK: `dashboard/guru_bk/`

Guru BK melihat semua laporan dari seluruh kelas.

| File | Menu | Isi |
|---|---|---|
| `beranda.blade.php` | Dashboard | Kartu ringkasan: laporan baru, sedang diproses, kasus reopen, dan selesai bulan ini |
| `laporan/index.blade.php` | Semua Laporan | Daftar semua laporan dengan filter status dan pencarian |
| `laporan/show.blade.php` | Semua Laporan | Detail kasus: periksa bukti, tolak (wajib alasan) atau proses, tulis tanggapan, catat tindak lanjut, dan tombol **Cetak BAP** (menghasilkan `pdf/bap`). Memakai `laporan/partials/*` |
| `reopen.blade.php` | Kasus Reopen | Laporan yang dibuka kembali siswa. Diberi prioritas dan tanda merah, tampil paling atas |
| `tindak-lanjut/index.blade.php` | Tindak Lanjut | Riwayat tindakan resmi (konseling, mediasi, panggilan orang tua, pembinaan, sanksi) beserta jadwal dan hasilnya |
| `piket/index.blade.php` | Jadwal Piket SOS | Atur status piket aktif atau nonaktif dan nomor kontak darurat yang dilihat siswa |

### 4.3 Wali Kelas: `dashboard/guru_wali/`

Wali Kelas hanya melihat laporan dan siswa di kelas yang ia pegang.

| File | Menu | Isi |
|---|---|---|
| `beranda.blade.php` | Dashboard | Ringkasan laporan kelas: yang butuh catatan wali, sedang diproses BK, dan selesai |
| `laporan/index.blade.php` | Laporan Kelas Saya | Daftar laporan yang melibatkan siswa di kelasnya |
| `laporan/show.blade.php` | Laporan Kelas Saya | Baca kronologi dan bukti, lalu tambahkan catatan observasi. Catatan ini bersifat internal dan tidak tampil ke siswa |
| `siswa/index.blade.php` | Daftar Siswa Kelas | Daftar siswa dan jumlah laporan masing-masing (hanya dilihat) |

### 4.4 Kepala Sekolah: `dashboard/sekolah/`

Data bersifat agregat dan anonim, tanpa nama korban.

| File | Menu | Isi |
|---|---|---|
| `beranda.blade.php` | Dashboard Statistik | Total kasus, tingkat penyelesaian, kasus aktif, kasus berat, dan grafik tren |
| `rekap-kategori.blade.php` | Rekap per Kategori | Jumlah kasus per jenis perundungan |
| `rekap-kelas.blade.php` | Rekap per Kelas | Sebaran kasus per kelas atau tingkat |
| `ekspor.blade.php` | Ekspor Rekap | Filter periode, kelas, dan kategori, lalu unduh PDF (`pdf/rekap`) atau Excel (kelas export di `app/Exports`) |

### 4.5 Admin: `dashboard/admin/`

| File | Menu | Isi |
|---|---|---|
| `beranda.blade.php` | Dashboard | Ringkasan jumlah pengguna, kelas, dan kategori aktif |
| `pengguna/index.blade.php` | Data Pengguna | Daftar akun siswa, Wali Kelas, Guru BK, Kepala Sekolah, dengan tombol **Reset Password** |
| `pengguna/form.blade.php` | Data Pengguna | Tambah dan ubah akun, termasuk menonaktifkan |
| `kelas/index.blade.php` | Data Kelas & Wali | Daftar kelas dan Wali Kelasnya |
| `kelas/form.blade.php` | Data Kelas & Wali | Membuat kelas dan menetapkan Wali Kelas |
| `kategori/index.blade.php` | Kategori Perundungan | Daftar jenis yang muncul di formulir siswa |
| `kategori/form.blade.php` | Kategori Perundungan | Tambah atau ubah jenis perundungan |

## 5. Siapa melihat apa

| Data | Siswa | Wali Kelas | Guru BK | Kepala Sekolah | Admin |
|---|---|---|---|---|---|
| Laporan | Miliknya sendiri | Siswa di kelasnya | Semua | Tidak (hanya agregat) | Tidak |
| Nama korban dan terlapor | Hanya di laporannya | Kelasnya | Semua | Tidak (anonim) | Tidak |
| Catatan observasi Wali Kelas | Tidak | Ya | Ya | Tidak | Tidak |
| Status, alasan tolak, jenis tindak lanjut | Ya | Ya | Ya | Agregat | Tidak |
| Bukti | Yang ia kirim | Kelasnya | Semua | Tidak | Tidak |
| Data pengguna dan kelas | Profilnya | Profilnya | Profilnya | Profilnya | Semua |

Aturan di tabel ini harus dipasang di **controller, query, dan policy**, bukan hanya di tampilan.

## 6. Peta prototipe HTML ke Blade

| Prototipe | Menjadi |
|---|---|
| `index.html` | `welcome.blade.php` |
| `login.html` | `auth/login.blade.php` |
| `register.html` | `auth/register.blade.php` |
| `forgot-password.html` | `auth/forgot.blade.php` |
| `reset-password.html` | `auth/reset.blade.php` |
| `home-siswa.html` | `dashboard/siswa/beranda.blade.php` |
| `laporan.html` | `dashboard/siswa/form-laporan.blade.php` |
| `riwayat.html` | `dashboard/siswa/riwayat.blade.php` |
| `darurat.html` | `dashboard/siswa/darurat.blade.php` |
| `profil.html` | `profil/index.blade.php` + `profil/partials/siswa.blade.php` |

Saat memindahkan prototipe ke Blade: bagian `<head>`, Tailwind config, token warna, tombol tema, dan navbar **dipindah ke layout dan komponen**. Tiap halaman hanya menyisakan isinya. Data contoh di script diganti dengan data dari controller (`{{ $variabel }}` atau `@json(...)`).

## 7. Cara menambah halaman baru

1. Tentukan: halaman bersama atau khusus satu peran?
2. Bersama: taruh di folder fiturnya (`profil/`, `laporan/partials/`). Khusus peran: taruh di `dashboard/{peran}/`.
3. Pilih layout: `layouts/app` (ada navbar), `layouts/auth`, atau `layouts/plain`.
4. Tambahkan menunya di `config/menu.php` kalau perlu tampil di navbar.
5. Daftarkan route di grup yang sudah dilindungi middleware peran.
