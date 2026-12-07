# Panduan Fitur Lupa Password (Forgot Password)

Dokumen ini menjelaskan tujuan, fungsi, struktur tampilan (untuk Figma), serta cara kerja fitur **Lupa Password** pada aplikasi **Laporan Bullying (SafeVoice)**.

---

## 1. Tujuan & Fungsi

- **Tujuan:** Memberikan jalur pemulihan akun yang aman jika pengguna (Siswa, Guru, Wali Kelas, Guru BK, Kepala Sekolah, atau Admin) lupa kata sandi.
- **Fungsi:**
  1. Memverifikasi kepemilikan akun menggunakan **token acak sementara** (`password_reset_tokens`) yang dikirim melalui email.
  2. Menyediakan jalur bantuan sekolah (**Wali Kelas / Admin**) khusus bagi siswa yang tidak memiliki atau lupa akses email pribadinya.
  3. Mengamankan password baru dengan enkripsi (*hash* Bcrypt) sebelum disimpan ke tabel `users`.

---

## 2. Daftar Halaman & Komponen (Acuan Figma)

Menggunakan layout **Centered Card** (seragam dengan halaman `Login`).

### A. Halaman 1: `lupa-password` (Permintaan Reset)
Urutan elemen dari atas ke bawah:
1. **Back Link:** `← Kembali ke Login`
2. **Card Header:** Ikon gembok/kunci + Judul (`Lupa Password?`) + Subjudul (`"Masukkan email atau NIS/NIP Anda untuk mengatur ulang password."`)
3. **Alert (Kondisional):**
   - Sukses (hijau): *"Tautan reset password telah dikirim ke email Anda."*
   - Error (merah): *"Email atau NIS/NIP tidak terdaftar."*
4. **Input Field:** `Email atau Nomor Induk (NIS/NIP)`
5. **CTA Button:** `Kirim Tautan Reset`
6. **School Help Box (Footer Card):** Info khusus siswa yang tidak punya akses email untuk menghubungi **Wali Kelas / Admin Sekolah**.

### B. Halaman 2: `reset-password` (Buat Password Baru)
*(Dibuka saat pengguna mengklik tautan dari email)*
1. **Card Header:** Judul (`Buat Password Baru`) + Subjudul (`Minimal 8 karakter`)
2. **Input 1:** `Password Baru` (+ ikon mata *show/hide*)
3. **Input 2:** `Konfirmasi Password Baru` (+ ikon mata *show/hide*)
4. **CTA Button:** `Simpan Password Baru`

---

## 3. Cara Kerja Sistem (Langkah demi Langkah)

1. **Pengguna Minta Reset:**  
   Pengguna mengklik `Lupa password?` di halaman Login → masuk ke `/forgot-password`, lalu mengisi Email/NIS dan klik **`Kirim Tautan Reset`**.
2. **Pengecekan Database (`users`):**
   - Jika akun **tidak ditemukan** → tampilkan pesan error.
   - Jika akun **ditemukan**:
     - **Jalur Email (Guru / BK / Kepsek / Admin / Siswa ber-email):**  
       Server Laravel membuat **token acak** di tabel `password_reset_tokens`, lalu mengirim tautan ke email pengguna:  
       `https://domain-web/reset-password/TOKEN_ACAK?email=...`
     - **Jalur Sekolah (Siswa tanpa email):**  
       Siswa menghubungi Wali Kelas atau Admin untuk direset ke password default dari dashboard Admin.
3. **Klik Link dari HP / Email:**  
   Saat pengguna membuka email di HP dan mengklik tautan tersebut, browser HP langsung membuka halaman `/reset-password` sambil membawa `TOKEN_ACAK`.
4. **Validasi Token & Simpan Password Baru:**  
   Server mencocokkan `TOKEN_ACAK` dengan tabel `password_reset_tokens` (berlaku 60 menit). Jika valid, pengguna mengisi password baru → password di-hash dan disimpan ke tabel `users` → token dihapus → pengguna diarahkan kembali ke halaman **Login**.

---

## 4. Checklist Desain Figma
- [ ] Frame `lupa-password` berbentuk *Centered Card*
- [ ] Ada tombol/link kembali ke `Login`
- [ ] Ada kotak info bantuan sekolah untuk siswa (Footer Card)
- [ ] Frame `reset-password` memiliki 2 input password + ikon mata (*show/hide*)
