<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>LaporBullying (SafeVoice) — Ruang Aman Pelaporan Siswa</title>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap">
<script>
tailwind.config = {
  darkMode: 'class',
  theme: {
    extend: {
      colors: {
        bg: 'var(--c-bg)',
        surface: 'var(--c-surface)',
        soft: 'var(--c-soft)',
        line: 'var(--c-line)',
        ink: 'var(--c-ink)',
        muted: 'var(--c-muted)',
        primary: 'var(--c-primary)',
        on: 'var(--c-on)',
        footer: 'var(--c-footer)',
        accent: '#2dd4bf'
      },
      fontFamily: {
        head: ['Plus Jakarta Sans', 'sans-serif'],
        body: ['Inter', 'sans-serif']
      }
    }
  }
};
</script>
</head>
<body class="bg-bg text-ink font-body antialiased transition-colors duration-200">

  <!-- 1. NAVBAR -->
  <header class="sticky top-0 z-20 bg-surface/95 backdrop-blur border-b border-line">
    <div class="max-w-6xl mx-auto px-6 h-16 flex items-center justify-between gap-4">
      <a href="{{ url('/') }}" class="flex items-center gap-2.5">
        <div class="w-9 h-9 rounded-xl bg-primary text-on flex items-center justify-center">
          <i class="fa-solid fa-shield-heart text-sm"></i>
        </div>
        <span class="font-head font-bold text-lg">LaporBullying</span>
      </a>
      <nav class="hidden md:flex items-center gap-7 text-sm font-medium text-muted">
        <a href="#why" class="hover:text-primary transition">Why SafeVoice</a>
        <a href="#feature" class="hover:text-primary transition">Feature</a>
        <a href="#how" class="hover:text-primary transition">How It Works</a>
        <a href="#faq" class="hover:text-primary transition">FAQ</a>
      </nav>
      <div class="flex items-center gap-2.5">
        <button id="theme-toggle" type="button" class="px-3 py-2 text-xs font-semibold border border-line bg-bg text-ink rounded-lg hover:border-primary transition" aria-label="Ganti Tema">
          <i id="theme-icon" class="fa-solid fa-moon mr-1.5"></i><span id="theme-label">Tema Gelap</span>
        </button>
        <a href="{{ url('/login') }}" class="px-4 py-2 text-sm font-semibold bg-primary text-on rounded-lg hover:opacity-90 transition">
          Masuk / Login
        </a>
      </div>
    </div>
  </header>

  <!-- 2. HERO SECTION -->
  <section class="bg-bg py-14 sm:py-20">
    <div class="max-w-6xl mx-auto px-6 grid grid-cols-1 md:grid-cols-2 gap-10 items-center">
      <div class="space-y-5">
        <span class="inline-block text-xs font-semibold uppercase tracking-wider px-3 py-1 rounded-full bg-soft text-primary">
          Ruang Aman Siswa Sekolah
        </span>
        <h1 class="font-head text-3xl sm:text-4xl lg:text-5xl font-extrabold leading-tight">
          Kamu tidak sendirian. Berani bicara, kami siap melindungi.
        </h1>
        <p class="text-sm sm:text-base text-muted leading-relaxed">
          SafeVoice adalah layanan pelaporan perundungan resmi sekolah. Laporkan kejadian yang kamu alami atau saksikan secara aman, terstruktur, dan langsung ditangani Guru BK.
        </p>
        <div class="flex flex-wrap gap-3 pt-1">
          <a href="{{ url('/login') }}" class="px-5 py-3 bg-primary text-on text-sm font-semibold rounded-xl shadow-sm hover:opacity-90 transition">
            <i class="fa-solid fa-paper-plane mr-2"></i>Laporkan Sekarang
          </a>
          <a href="#how" class="px-5 py-3 bg-surface border border-line text-ink text-sm font-semibold rounded-xl hover:border-primary transition">
            Pelajari Cara Kerja
          </a>
        </div>
      </div>

      <div class="bg-surface border border-line rounded-2xl p-4 sm:p-6 flex items-center justify-center overflow-hidden">
        <img src="{{ asset('images/hero_section.png') }}" alt="Ilustrasi Ruang Aman LaporBullying" class="w-full max-h-[340px] object-contain rounded-xl">
      </div>
    </div>
  </section>

  <!-- 3. WHY SAFEVOICE -->
  <section id="why" class="bg-surface py-16 border-line/60">
    <div class="max-w-6xl mx-auto px-6 space-y-10">
      <div class="text-center max-w-2xl mx-auto space-y-2">
        <span class="text-xs font-semibold uppercase tracking-wider text-primary">Why SafeVoice</span>
        <h2 class="font-head text-2xl sm:text-3xl font-extrabold">Kenapa Melapor Lewat Aplikasi Ini?</h2>
        <p class="text-sm text-muted">Dirancang agar siswa merasa aman tanpa takut dihakimi atau dibalas oleh pelaku.</p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-bg border border-line rounded-2xl p-6 space-y-2.5">
          <div class="w-10 h-10 rounded-xl bg-soft text-primary flex items-center justify-center"><i class="fa-solid fa-user-shield"></i></div>
          <h3 class="font-head font-bold text-base">Identitas Terjaga Aman</h3>
          <p class="text-xs sm:text-sm text-muted">Identitas pelapor dapat dirahasiakan dari pihak terlapor dan hanya diakses Guru BK &amp; Wali Kelas.</p>
        </div>
        <div class="bg-bg border border-line rounded-2xl p-6 space-y-2.5">
          <div class="w-10 h-10 rounded-xl bg-soft text-primary flex items-center justify-center"><i class="fa-solid fa-bolt"></i></div>
          <h3 class="font-head font-bold text-base">Ditangani Tanpa Menunggu</h3>
          <p class="text-xs sm:text-sm text-muted">Laporan masuk serentak ke Guru BK dan Wali Kelas secara real-time, lengkap dengan tombol SOS darurat.</p>
        </div>
        <div class="bg-bg border border-line rounded-2xl p-6 space-y-2.5">
          <div class="w-10 h-10 rounded-xl bg-soft text-primary flex items-center justify-center"><i class="fa-solid fa-folder-open"></i></div>
          <h3 class="font-head font-bold text-base">Bukti &amp; Proses Transparan</h3>
          <p class="text-xs sm:text-sm text-muted">Foto, video, atau chat tersimpan rapi dan siswa bisa memantau progres penanganan kapan saja.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- 4. FEATURE -->
  <section id="feature" class="bg-soft py-16">
    <div class="max-w-6xl mx-auto px-6 space-y-10">
      <div class="text-center max-w-2xl mx-auto space-y-2">
        <span class="text-xs font-semibold uppercase tracking-wider text-primary">Feature</span>
        <h2 class="font-head text-2xl sm:text-3xl font-extrabold">Jenis Perundungan yang Bisa Dilaporkan</h2>
        <p class="text-sm text-muted">Jangan ragu melapor jika kamu atau temanmu mengalami salah satu kondisi di bawah ini.</p>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <div class="bg-surface border border-line rounded-2xl p-5 space-y-2">
          <i class="fa-solid fa-hand-fist text-primary text-lg"></i>
          <h3 class="font-head font-bold text-sm">Perundungan Fisik</h3>
          <p class="text-xs text-muted">Memukul, mendorong, merusak barang, atau pemalakan di lingkungan sekolah.</p>
        </div>
        <div class="bg-surface border border-line rounded-2xl p-5 space-y-2">
          <i class="fa-solid fa-comment-slash text-primary text-lg"></i>
          <h3 class="font-head font-bold text-sm">Perundungan Verbal</h3>
          <p class="text-xs text-muted">Mengejek, menghina fisik/keluarga, mengancam, atau memberi julukan buruk.</p>
        </div>
        <div class="bg-surface border border-line rounded-2xl p-5 space-y-2">
          <i class="fa-solid fa-mobile-screen text-primary text-lg"></i>
          <h3 class="font-head font-bold text-sm">Cyberbullying</h3>
          <p class="text-xs text-muted">Penyebaran aib, edit foto/video ejekan, atau teror di grup WhatsApp &amp; media sosial.</p>
        </div>
        <div class="bg-surface border border-line rounded-2xl p-5 space-y-2">
          <i class="fa-solid fa-users-slash text-primary text-lg"></i>
          <h3 class="font-head font-bold text-sm">Pengucilan Sosial</h3>
          <p class="text-xs text-muted">Sengaja mengucilkan teman, menyebar fitnah, atau melarang ikut kegiatan kelas.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- 5. HOW IT WORKS -->
  <section id="how" class="bg-surface py-16 border-line/60">
    <div class="max-w-6xl mx-auto px-6 space-y-10">
      <div class="text-center max-w-2xl mx-auto space-y-2">
        <span class="text-xs font-semibold uppercase tracking-wider text-primary">How It Works</span>
        <h2 class="font-head text-2xl sm:text-3xl font-extrabold">Alur Penanganan Laporan</h2>
        <p class="text-sm text-muted">4 langkah jelas dari mulai melapor hingga kondisi kembali aman.</p>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-bg border border-line rounded-2xl p-5 space-y-2">
          <span class="inline-flex w-8 h-8 rounded-full bg-primary text-on font-bold text-xs items-center justify-center">1</span>
          <h3 class="font-head font-bold text-sm">Login &amp; Kirim Laporan</h3>
          <p class="text-xs text-muted">Masuk akun siswa, isi kronologi sebagai korban atau saksi, dan unggah bukti wajib.</p>
        </div>
        <div class="bg-bg border border-line rounded-2xl p-5 space-y-2">
          <span class="inline-flex w-8 h-8 rounded-full bg-primary text-on font-bold text-xs items-center justify-center">2</span>
          <h3 class="font-head font-bold text-sm">Diterima BK &amp; Wali</h3>
          <p class="text-xs text-muted">Laporan masuk bersamaan ke Guru BK dan Wali Kelas untuk dicek kebenarannya.</p>
        </div>
        <div class="bg-bg border border-line rounded-2xl p-5 space-y-2">
          <span class="inline-flex w-8 h-8 rounded-full bg-primary text-on font-bold text-xs items-center justify-center">3</span>
          <h3 class="font-head font-bold text-sm">Konseling &amp; Tindak Lanjut</h3>
          <p class="text-xs text-muted">Guru BK melakukan pendampingan korban, mediasi, atau panggilan orang tua.</p>
        </div>
        <div class="bg-bg border border-line rounded-2xl p-5 space-y-2">
          <span class="inline-flex w-8 h-8 rounded-full bg-primary text-on font-bold text-xs items-center justify-center">4</span>
          <h3 class="font-head font-bold text-sm">Selesai &amp; Evaluasi</h3>
          <p class="text-xs text-muted">Siswa mengonfirmasi kondisi sudah aman, atau membuka kembali kasus jika terulang.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- 6. FAQ -->
  <section id="faq" class="bg-bg py-16">
    <div class="max-w-3xl mx-auto px-6 space-y-8">
      <div class="text-center space-y-2">
        <span class="text-xs font-semibold uppercase tracking-wider text-primary">FAQ</span>
        <h2 class="font-head text-2xl sm:text-3xl font-extrabold">Pertanyaan yang Sering Diajukan</h2>
      </div>

      <div class="space-y-3">
        <details open class="bg-surface border border-line rounded-xl p-5">
          <summary class="font-head font-bold text-sm cursor-pointer">Apakah identitas pelapor akan ketahuan oleh pelaku?</summary>
          <p class="text-xs sm:text-sm text-muted mt-2">Tidak. Kamu bisa mencentang opsi <strong>Rahasiakan Identitas</strong> saat mengisi form sehingga namamu tidak disampaikan kepada terlapor.</p>
        </details>
        <details class="bg-surface border border-line rounded-xl p-5">
          <summary class="font-head font-bold text-sm cursor-pointer">Bukti apa saja yang boleh diunggah?</summary>
          <p class="text-xs sm:text-sm text-muted mt-2">Kamu bisa mengunggah foto, rekaman video, rekaman suara, tangkapan layar chat, atau dokumen pendukung lainnya.</p>
        </details>
        <details class="bg-surface border border-line rounded-xl p-5">
          <summary class="font-head font-bold text-sm cursor-pointer">Bagaimana jika saya dalam bahaya mendesak?</summary>
          <p class="text-xs sm:text-sm text-muted mt-2">Setelah login, langsung tekan tombol <strong>Darurat SOS</strong> untuk menghubungi Guru BK piket yang aktif hari itu.</p>
        </details>
      </div>
    </div>
  </section>

  <!-- 7. FOOTER -->
  <footer class="bg-footer text-white py-12">
    <div class="max-w-6xl mx-auto px-6 grid grid-cols-1 md:grid-cols-3 gap-8 text-sm">
      <div class="space-y-2.5">
        <div class="flex items-center gap-2.5">
          <div class="w-8 h-8 rounded-lg bg-accent text-[#042f2a] flex items-center justify-center"><i class="fa-solid fa-shield-heart text-sm"></i></div>
          <span class="font-head font-bold text-base">LaporBullying (SafeVoice)</span>
        </div>
        <p class="text-xs text-white/70 leading-relaxed">
          Sistem pelaporan dan penanganan perundungan siswa sekolah yang aman, cepat, dan terdokumentasi.
        </p>
      </div>

      <div class="space-y-2 text-xs">
        <h4 class="font-head font-bold text-sm text-accent">Navigasi Cepat</h4>
        <ul class="space-y-1.5 text-white/75">
          <li><a href="#why" class="hover:text-white">Why SafeVoice</a></li>
          <li><a href="#feature" class="hover:text-white">Jenis Perundungan</a></li>
          <li><a href="#how" class="hover:text-white">Alur Penanganan</a></li>
          <li><a href="#faq" class="hover:text-white">FAQ</a></li>
        </ul>
      </div>

      <div class="space-y-2 text-xs">
        <h4 class="font-head font-bold text-sm text-accent">Kontak Sekolah &amp; BK</h4>
        <p class="text-white/75">Ruang Bimbingan Konseling (Lantai 1)</p>
        <p class="text-white/75">Senin – Jumat, 07.00 – 15.00 WIB</p>
        <p class="text-white/75">Email: bk@safevoice.sch.id</p>
      </div>
    </div>
    <div class="max-w-6xl mx-auto px-6 mt-10 pt-6 border-t border-white/15 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-white/60">
      <span>© 2026 Nexdy Experiment. Seluruh hak cipta dilindungi.</span>
      <span>Versi 1.0.0</span>
    </div>
  </footer>

  <script>
    const THEMES = {
      light: { bg: '#f3f8f7', surface: '#ffffff', soft: '#dcf0ec', line: '#d3e2de', ink: '#12302c', muted: '#56706c', primary: '#0f766e', on: '#ffffff', footer: '#12302c' },
      dark:  { bg: '#0b1615', surface: '#12221f', soft: '#17342f', line: '#25413c', ink: '#e6f3f0', muted: '#92b2ab', primary: '#2dd4bf', on: '#042f2a', footer: '#060e0d' }
    };
    let mode = 'light';

    function applyMode(m) {
      mode = m;
      const root = document.documentElement.style;
      Object.entries(THEMES[m]).forEach(([k, v]) => root.setProperty('--c-' + k, v));
      document.documentElement.classList.toggle('dark', m === 'dark');
      document.getElementById('theme-icon').className = m === 'dark' ? 'fa-solid fa-sun mr-1.5' : 'fa-solid fa-moon mr-1.5';
      document.getElementById('theme-label').textContent = m === 'dark' ? 'Tema Terang' : 'Tema Gelap';
    }

    document.getElementById('theme-toggle').addEventListener('click', () => applyMode(mode === 'light' ? 'dark' : 'light'));
    applyMode('light');
  </script>
</body>
</html>
