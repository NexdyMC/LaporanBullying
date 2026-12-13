<!DOCTYPE html>
<html lang="id" class="dark">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>LaporBullying</title>

  <!-- Font: Poppins + Intel -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet" />

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />

  <!-- Tailwind -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      darkMode: 'class',
      theme: {
        extend: {
          fontFamily: {
            heading: ['Poppins', 'sans-serif'],
            sans: ['Inter', 'sans-serif'],
          },
          colors: {
            bg: 'rgb(var(--bg) / <alpha-value>)',
            surface: 'rgb(var(--surface) / <alpha-value>)',
            line: 'rgb(var(--line) / <alpha-value>)',
            soft: 'rgb(var(--soft) / <alpha-value>)',
            text: 'rgb(var(--text) / <alpha-value>)',
            muted: 'rgb(var(--muted) / <alpha-value>)',
            primary: 'rgb(var(--primary) / <alpha-value>)',
            on: 'rgb(var(--on) / <alpha-value>)',
            'f-bg': 'rgb(var(--f-bg) / <alpha-value>)',
            'f-text': 'rgb(var(--f-text) / <alpha-value>)',
            'f-muted': 'rgb(var(--f-muted) / <alpha-value>)',
            'f-line': 'rgb(var(--f-line) / <alpha-value>)',
            'f-accent': 'rgb(var(--f-accent) / <alpha-value>)',
            'f-on': 'rgb(var(--f-on) / <alpha-value>)',
            'h-bg': 'rgb(var(--h-bg) / <alpha-value>)',
          },
        },
      },
    };
  </script>

  <style>
    /* ===== Token warna: Palet A "Teduh" ===== */
    /* Mode gelap */
    :root, .dark {
      --bg: 11 22 21;        /* #0b1615 */
      --surface: 18 34 31;   /* #12221f */
      --line: 37 65 60;      /* #25413c */
      --soft: 23 52 47;      /* #17342f */
      --text: 230 243 240;   /* #e6f3f0 */
      --muted: 146 178 171;  /* #92b2ab */
      --primary: 45 212 191; /* #2dd4bf */
      --on: 4 47 42;         /* #042f2a */
      --f-bg: 0 0 0;
      --f-text: 230 243 240;
      --f-muted: 146 178 171;
      --f-line: 37 65 60;
      --f-accent: 45 212 191;
      --f-on: 4 47 42;
      --wave-tint: 230 243 240;
      --h-bg: 18 34 31;   /* latar hero (gelap) */
    }
    /* Mode terang */
    html:not(.dark) {
      --bg: 244 250 248;     /* #f4faf8 */
      --surface: 255 255 255;
      --line: 211 229 224;   /* #d3e5e0 */
      --soft: 224 242 239;   /* #e0f2ef */
      --text: 11 31 28;      /* #0b1f1c */
      --muted: 74 107 100;   /* #4a6b64 */
      --primary: 15 118 110; /* #0f766e */
      --on: 255 255 255;
      --f-bg: 11 22 21;
      --f-text: 230 243 240;
      --f-muted: 146 178 171;
      --f-line: 37 65 60;
      --f-accent: 45 212 191;
      --f-on: 4 47 42;
      --wave-tint: 11 22 21;
      --h-bg: 11 22 21;   /* latar hero (gelap) */
    }

    html { scroll-behavior: smooth; scroll-padding-top: 5rem; }
    body { background: rgb(var(--bg)); color: rgb(var(--text)); }

    /* Fokus keyboard yang jelas */
    :focus-visible { outline: 2px solid rgb(var(--primary)); outline-offset: 2px; border-radius: 8px; }

    /* Navbar: transparan di atas, blur setelah di-scroll */
    #navbar { transition: background-color .25s, border-color .25s, box-shadow .25s, backdrop-filter .25s; border-bottom: 1px solid transparent; }
    #navbar.scrolled {
      background-color: rgb(var(--bg) / .72);
      -webkit-backdrop-filter: blur(14px) saturate(140%);
      backdrop-filter: blur(14px) saturate(140%);
      border-bottom-color: rgb(var(--line));
      box-shadow: 0 8px 24px -16px rgb(0 0 0 / .45);
    }

    /* Panel menu HP */
    #mobile-panel { display: grid; grid-template-rows: 0fr; transition: grid-template-rows .3s ease; }
    #mobile-panel.open { grid-template-rows: 1fr; }
    #mobile-panel > div { overflow: hidden; }

    /* Link aktif */
    .nav-link[aria-current="page"] { color: rgb(var(--primary)); background: rgb(var(--soft)); }

    /* Logo section Tentang */
    .logo-glow { box-shadow: 0 24px 60px -24px rgb(var(--primary) / .55); }

    /* FAQ akordeon */
    .faq-panel { display: grid; grid-template-rows: 0fr; transition: grid-template-rows .3s ease; }
    .faq-panel.open { grid-template-rows: 1fr; }
    .faq-panel > div { overflow: hidden; }
    .faq-btn[aria-expanded="true"] .faq-icon { transform: rotate(180deg); }

    .wave-a { fill: rgb(var(--wave-tint) / .08); }
    .wave-b { fill: rgb(var(--wave-tint) / .16); }
    .wave-front { fill: rgb(var(--f-bg)); }
    footer :focus-visible { outline-color: rgb(var(--f-accent)); }

    @media (prefers-reduced-motion: reduce) {
      html { scroll-behavior: auto; }
      *, *::before, *::after { transition-duration: .01ms !important; }
    }
  </style>
</head>

<body class="font-sans antialiased">

  <!--  ================= NAVIGASI ================= -->
  <header id="navbar" class="sticky top-0 z-50">
    <nav class="mx-auto flex h-16 max-w-6xl items-center justify-between px-4 sm:px-6" aria-label="Navigasi utama">

      <!-- Logo -->
      <a href="#beranda" class="flex items-center gap-2.5 font-heading text-lg font-semibold tracking-tight" aria-label="LaporBullying, ke beranda">
        <span class="grid h-9 w-9 place-items-center rounded-xl bg-primary text-on">
          <i class="fa-solid fa-shield-heart" aria-hidden="true"></i>
        </span>
        <span>Lapor<span class="text-primary">Bullying</span></span>
      </a>

      <!-- navbar nav desktop -->
      <ul class="hidden items-center gap-1 md:flex">
        <li><a href="#tentang" class="nav-link block rounded-lg px-3.5 py-2 font-heading text-sm font-medium text-muted transition hover:text-text">Tentang</a></li>
        <li><a href="#tujuan" class="nav-link block rounded-lg px-3.5 py-2 font-heading text-sm font-medium text-muted transition hover:text-text">Tujuan</a></li>
        <li><a href="#panduan" class="nav-link block rounded-lg px-3.5 py-2 font-heading text-sm font-medium text-muted transition hover:text-text">Panduan</a></li>
        <li><a href="#dampak" class="nav-link block rounded-lg px-3.5 py-2 font-heading text-sm font-medium text-muted transition hover:text-text">Dampak</a></li>
        <li><a href="#faq" class="nav-link block rounded-lg px-3.5 py-2 font-heading text-sm font-medium text-muted transition hover:text-text">FAQ</a></li>
      </ul>

      <!-- action -->
      <div class="flex items-center gap-2">
        <button type="button" class="theme-toggle grid h-10 w-10 place-items-center rounded-xl border border-line bg-surface text-muted transition hover:text-text" aria-label="mode terang" aria-pressed="true">
          <i class="fa-solid fa-sun hidden dark:inline" aria-hidden="true"></i>
          <i class="fa-solid fa-moon dark:hidden" aria-hidden="true"></i>
        </button>
        <a href="#masuk" class="hidden rounded-xl bg-primary px-5 py-2.5 font-heading text-sm font-semibold text-on transition hover:brightness-110 sm:inline-block">Masuk</a>
        <!-- hamburger mobile -->
        <button id="menu-btn" type="button" class="grid h-10 w-10 place-items-center rounded-xl border border-line bg-surface text-text md:hidden" aria-label="Buka menu" aria-expanded="false" aria-controls="mobile-panel">
          <i class="fa-solid fa-bars" aria-hidden="true"></i>
        </button>
      </div>
    </nav>

    <!-- navbar mobile -->
    <div id="mobile-panel" class="md:hidden">
      <div>
        <ul class="mx-4 mb-4 mt-1 space-y-1 rounded-2xl border border-line bg-surface p-2 sm:mx-6">
          <li><a href="#tentang" class="nav-link flex items-center gap-3 rounded-xl px-4 py-3 font-heading text-sm font-medium text-muted"><i class="fa-solid fa-circle-info w-4 text-center" aria-hidden="true"></i>Tentang</a></li>
          <li><a href="#tujuan" class="nav-link flex items-center gap-3 rounded-xl px-4 py-3 font-heading text-sm font-medium text-muted"><i class="fa-solid fa-bullseye w-4 text-center" aria-hidden="true"></i>Tujuan</a></li>
          <li><a href="#panduan" class="nav-link flex items-center gap-3 rounded-xl px-4 py-3 font-heading text-sm font-medium text-muted"><i class="fa-solid fa-list-check w-4 text-center" aria-hidden="true"></i>Panduan</a></li>
          <li><a href="#dampak" class="nav-link flex items-center gap-3 rounded-xl px-4 py-3 font-heading text-sm font-medium text-muted"><i class="fa-solid fa-chart-line w-4 text-center" aria-hidden="true"></i>Dampak</a></li>
          <li><a href="#faq" class="nav-link flex items-center gap-3 rounded-xl px-4 py-3 font-heading text-sm font-medium text-muted"><i class="fa-solid fa-circle-question w-4 text-center" aria-hidden="true"></i>FAQ</a></li>
          <li class="p-1 pt-2">
            <a href="login.html" class="block rounded-xl bg-primary px-5 py-3 text-center font-heading text-sm font-semibold text-on">Masuk</a>
          </li>
        </ul>
      </div>
    </div>
  </header>

  <!--  ================= MAIN CONTENT ================= -->
  <main id="konten" tabindex="-1">

    <!-- section : hero -->
    <section id="beranda" class="bg-h-bg text-f-text">
      <div class="mx-auto grid max-w-6xl items-center gap-10 px-4 pb-16 pt-8 sm:px-6 md:grid-cols-2 md:gap-12 md:pb-24 md:pt-14">
        <figure class="overflow-hidden rounded-3xl border border-f-line bg-f-line/30">
          <img src="hero_section.png" width="735" height="490" alt="Seorang siswa membantu temannya yang terjatuh untuk berdiri di halaman sekolah" class="h-auto w-full object-cover" fetchpriority="high" />  
        </figure>
        <div>
          <h1 class="font-heading text-2xl font-bold leading-tight tracking-tight sm:text-4xl text-center">
            Laporkan bullying dengan aman, tanpa rasa takut.
          </h1>
          <div class="mt-8 flex justify-center gap-3">
            <a href="register.html" class="rounded-xl bg-f-accent px-6 py-3 font-heading text-sm font-semibold text-f-on transition hover:brightness-110">
              <i class="fa-solid fa-right-to-bracket mr-2" aria-hidden="true"></i>Masuk
            </a>
            <a href="login.html" class="rounded-xl border border-f-line px-6 py-3 font-heading text-sm font-semibold text-f-text transition hover:bg-f-line/40">
              Aku sudah punya akun
            </a>
          </div>
        </div>
      </div>
    </section>

    <!-- Placeholder section -->
    <section id="tentang" class="scroll-mt-20">
      <div class="mx-auto grid max-w-6xl items-center gap-10 px-4 py-16 sm:px-6 md:grid-cols-[2fr_3fr] md:gap-16 md:py-24">
        <div class="mx-auto w-full max-w-sm rounded-3xl border border-line bg-surface p-10 text-center">
          <div class="logo-glow mx-auto grid h-36 w-36 place-items-center rounded-[2rem] bg-primary text-on sm:h-44 sm:w-44">
            <i class="fa-solid fa-shield-heart text-6xl sm:text-7xl" aria-hidden="true"></i>
          </div>
          <p class="mt-6 font-heading text-2xl font-bold tracking-tight">Lapor<span class="text-primary">Bullying</span></p>
        </div>
        <div>
          <h2 class="font-heading text-3xl font-bold tracking-tight text-center sm:text-4xl md:text-left">Tentang Kami</h2>
          <p class="mt-5 text-base leading-relaxed text-muted text-center sm:text-lg md:text-left ">
            LaporBullying adalah aplikasi web untuk melaporkan, memantau, dan menindaklanjuti kasus perundungan siswa di sekolah secara terstruktur, aman, dan terdokumentasi. Laporan bisa dibuat untuk kejadian di dalam maupun di luar sekolah, dan dikirim secara privat.
          </p>
          <p class="mt-4 text-base leading-relaxed text-muted text-center sm:text-lg md:text-left">
            Aplikasi ini menghubungkan lima peran dalam satu sistem, dan khusus di lingkungan sekolah.
          </p>
        </div>
      </div>
    </section>

    <!-- section : tujuan -->
    <section id="tujuan" class="scroll-mt-20">
      <div class="mx-auto max-w-6xl px-4 py-16 sm:px-6 md:py-24">
        <div class="mx-auto max-w-2xl text-center">
          <h2 class="font-heading text-3xl font-bold tracking-tight sm:text-4xl">Tujuan LaporBullying</h2>
          <p class="mt-4 text-base leading-relaxed text-muted sm:text-lg">Empat hal yang ingin dicapai aplikasi ini untuk sekolah.</p>
        </div>

        <ul class="mt-12 grid gap-4 sm:grid-cols-2 sm:gap-6">
        <li class="group rounded-2xl border border-line bg-surface p-6 transition hover:border-primary">
          <div class="flex items-center">
            <span class="grid h-12 w-12 place-items-center rounded-xl bg-soft text-xl text-primary mr-2">
              <i class="fa-solid fa-user-shield" aria-hidden="true"></i>
            </span>
            <h3 class="font-heading text-lg font-semibold">Ruang Aman bagi Siswa</h3>
          </div>
          <p class="mt-4 text-sm leading-relaxed text-muted sm:text-base">Korban maupun saksi berani melapor tanpa rasa takut, dengan opsi merahasiakan identitas dari pelaku dan akses Darurat SOS ke Guru BK piket.</p>
        </li>
        <li class="group rounded-2xl border border-line bg-surface p-6 transition hover:border-primary">
          <div class="flex items-center">
            <span class="grid h-12 w-12 place-items-center rounded-xl bg-soft text-xl text-primary mr-2">
              <i class="fa-solid fa-file-circle-check" aria-hidden="true"></i>
            </span>
            <h3 class="font-heading text-lg font-semibold">Bukti dan Data yang Jelas</h3>
          </div>
          <p class="mt-4 text-sm leading-relaxed text-muted sm:text-base">Setiap laporan wajib menyertakan minimal 1 bukti (foto, video, audio, atau dokumen). Statistik anonim dan arsip BAP resmi membantu evaluasi sekolah.</p>
        </li>
        <li class="group rounded-2xl border border-line bg-surface p-6 transition hover:border-primary">
          <div class="flex items-center">
            <span class="grid h-12 w-12 place-items-center rounded-xl bg-soft text-xl text-primary mr-2">
              <i class="fa-solid fa-bolt" aria-hidden="true"></i> 
            </span>
            <h3 class="font-heading text-lg font-semibold">Penanganan Cepat</h3>
          </div>
          <p class="mt-4 text-sm leading-relaxed text-muted sm:text-base">Laporan tidak tertahan di satu pihak. Langsung masuk bersamaan ke Guru BK dan Wali Kelas, tanpa birokrasi yang lambat.</p>
        </li>
        <li class="group rounded-2xl border border-line bg-surface p-6 transition hover:border-primary">
          <div class="flex items-center">
            <span class="grid h-12 w-12 place-items-center rounded-xl bg-soft text-xl text-primary mr-2">
              <i class="fa-solid fa-rotate-left" aria-hidden="true"></i>
            </span>
            <h3 class="font-heading text-lg font-semibold">Korban Benar-Benar Aman</h3>
          </div>
          <p class="mt-4 text-sm leading-relaxed text-muted sm:text-base">Kasus yang sudah selesai tetap dievaluasi oleh siswa, dan bisa dibuka kembali jika perundungan terulang.</p>
        </li>
        </ul>
      </div>
    </section>

    <!-- section : panduan -->
    <section id="panduan" class="scroll-mt-20 bg-surface/40">
      <div class="mx-auto max-w-3xl px-4 py-16 sm:px-6 md:py-24">
        <div class="text-center">
          <h2 class="font-heading text-3xl font-bold tracking-tight sm:text-4xl">Cara Kerja LaporBullying</h2>
          <p class="mt-4 text-base leading-relaxed text-muted sm:text-lg">Lima langkah dari sudut pandang siswa.</p>
        </div>

        <ol class="mt-12">
          <li class="relative pb-10 pl-16 before:absolute before:left-5 before:top-12 before:-bottom-2 before:w-px before:bg-line">
            <span class="absolute left-0 top-0 grid h-10 w-10 place-items-center rounded-full bg-primary font-heading font-semibold text-on" aria-hidden="true">1</span>
            <h3 class="font-heading text-lg font-semibold">Masuk ke aplikasi</h3>
            <p class="mt-2 text-sm leading-relaxed text-muted sm:text-base">Akunmu sudah disiapkan oleh admin sekolah. Masuk lewat halaman Login memakai email atau nomor telepon. Lupa password? Gunakan fitur Lupa Password.</p>
          </li>

          <li class="relative pb-10 pl-16 before:absolute before:left-5 before:top-12 before:-bottom-2 before:w-px before:bg-line">
            <span class="absolute left-0 top-0 grid h-10 w-10 place-items-center rounded-full bg-primary font-heading font-semibold text-on" aria-hidden="true">2</span>
            <h3 class="font-heading text-lg font-semibold">Buat laporan</h3>
            <p class="mt-2 text-sm leading-relaxed text-muted sm:text-base">Dari Home Siswa atau Pusat Pelaporan, isi formulir 4 langkah. Status awal laporan otomatis menjadi Diterima.</p>
            <ol class="mt-4 grid gap-3 sm:grid-cols-2">
              <li class="rounded-xl border border-line bg-surface p-4">
                <p class="text-xs font-medium text-muted"><i class="fa-solid fa-user-check mr-1.5 text-primary" aria-hidden="true"></i>Langkah 1</p>
                <p class="mt-1.5 font-heading text-sm font-semibold">Pilih peran</p>
                <p class="mt-1 text-sm leading-relaxed text-muted">Korban atau Saksi (jika saksi, isi nama dan kelas korban). Ada opsi merahasiakan identitas.</p>
              </li>
              <li class="rounded-xl border border-line bg-surface p-4">
                <p class="text-xs font-medium text-muted"><i class="fa-solid fa-location-dot mr-1.5 text-primary" aria-hidden="true"></i>Langkah 2</p>
                <p class="mt-1.5 font-heading text-sm font-semibold">Tanggal dan lokasi</p>
                <p class="mt-1 text-sm leading-relaxed text-muted">Isi kapan dan di mana kejadian terjadi.</p>
              </li>
              <li class="rounded-xl border border-line bg-surface p-4">
                <p class="text-xs font-medium text-muted"><i class="fa-solid fa-tags mr-1.5 text-primary" aria-hidden="true"></i>Langkah 3</p>
                <p class="mt-1.5 font-heading text-sm font-semibold">Kategori dan terlapor</p>
                <p class="mt-1 text-sm leading-relaxed text-muted">Pilih kategori perundungan, lalu isi nama dan kelas terlapor.</p>
              </li>
              <li class="rounded-xl border border-line bg-surface p-4">
                <p class="text-xs font-medium text-muted"><i class="fa-solid fa-cloud-arrow-up mr-1.5 text-primary" aria-hidden="true"></i>Langkah 4</p>
                <p class="mt-1.5 font-heading text-sm font-semibold">Bukti dan kronologi</p>
                <p class="mt-1 text-sm leading-relaxed text-muted">Unggah bukti wajib (drag and drop) dan tulis kronologi kejadian.</p>
              </li>
            </ol>
          </li>

          <li class="relative pb-10 pl-16 before:absolute before:left-5 before:top-12 before:-bottom-2 before:w-px before:bg-line">
            <span class="absolute left-0 top-0 grid h-10 w-10 place-items-center rounded-full bg-primary font-heading font-semibold text-on" aria-hidden="true">3</span>
            <h3 class="font-heading text-lg font-semibold">Laporan ditangani sekolah</h3>
            <p class="mt-2 text-sm leading-relaxed text-muted sm:text-base">Laporan masuk bersamaan ke Wali Kelas dan Guru BK. Guru BK meninjau bukti: jika tidak valid, laporan ditolak beserta alasannya. Jika valid, laporan diproses dengan tindakan nyata seperti konseling, mediasi, panggilan orang tua, pembinaan, atau sanksi, sampai kasus selesai.</p>
          </li>

          <li class="relative pb-10 pl-16 before:absolute before:left-5 before:top-12 before:-bottom-2 before:w-px before:bg-line">
            <span class="absolute left-0 top-0 grid h-10 w-10 place-items-center rounded-full bg-primary font-heading font-semibold text-on" aria-hidden="true">4</span>
            <h3 class="font-heading text-lg font-semibold">Pantau progres</h3>
            <p class="mt-2 text-sm leading-relaxed text-muted sm:text-base">Buka menu Laporan atau Riwayat untuk melihat perkembangan laporanmu sampai statusnya Selesai.</p>
          </li>

          <li class="relative pl-16">
            <span class="absolute left-0 top-0 grid h-10 w-10 place-items-center rounded-full bg-primary font-heading font-semibold text-on" aria-hidden="true">5</span>
            <h3 class="font-heading text-lg font-semibold">Evaluasi hasilnya</h3>
            <p class="mt-2 text-sm leading-relaxed text-muted sm:text-base">Saat kasus selesai, kamu yang menilai apakah situasinya sudah benar-benar aman.</p>
            <ul class="mt-4 grid gap-3 sm:grid-cols-2">
              <li class="rounded-xl border border-line bg-surface p-4">
                <p class="font-heading text-sm font-semibold"><i class="fa-solid fa-circle-check mr-2 text-primary" aria-hidden="true"></i>Ya, sudah aman</p>
                <p class="mt-1 text-sm leading-relaxed text-muted">Kasus diarsipkan.</p>
              </li>
              <li class="rounded-xl border border-line bg-surface p-4">
                <p class="font-heading text-sm font-semibold"><i class="fa-solid fa-rotate-left mr-2 text-primary" aria-hidden="true"></i>Belum aman / terulang</p>
                <p class="mt-1 text-sm leading-relaxed text-muted">Kasus dibuka kembali (Reopen).</p>
              </li>
            </ul>
          </li>
        </ol>
      </div>
    </section>

    <!-- section : dampak -->
    <section id="dampak" class="scroll-mt-20">
      <div class="mx-auto max-w-6xl px-4 py-16 sm:px-6 md:py-24">
        <div class="mx-auto max-w-2xl text-center">
          <h2 class="font-heading text-3xl font-bold tracking-tight sm:text-4xl">Dampak Positif bagi Siswa</h2>
          <p class="mt-4 text-base leading-relaxed text-muted sm:text-lg">Manfaat yang didapat siswa dari LaporBullying.</p>
        </div>
        <ul class="mt-12 grid gap-4 md:grid-cols-3 md:gap-6">
        <li class="rounded-2xl border border-line border-t-2 border-t-primary bg-surface p-6">
          <span class="grid h-12 w-12 place-items-center rounded-full bg-primary text-xl text-on">
            <i class="fa-solid fa-mobile-screen-button" aria-hidden="true"></i>
          </span>
          <h3 class="mt-5 font-heading text-lg font-semibold">Menurunkan rasa takut melapor</h3>
          <p class="mt-2 text-sm leading-relaxed text-muted sm:text-base">Korban maupun saksi tidak harus langsung menghadap ke ruang BK yang sering terasa canggung atau menakutkan. Lapor cukup dari HP, dengan opsi merahasiakan identitas dari pelaku.</p>
        </li>
        <li class="rounded-2xl border border-line border-t-2 border-t-primary bg-surface p-6">
          <span class="grid h-12 w-12 place-items-center rounded-full bg-primary text-xl text-on">
            <i class="fa-solid fa-life-ring" aria-hidden="true"></i>
          </span>
          <h3 class="mt-5 font-heading text-lg font-semibold">Respons cepat saat darurat</h3>
          <p class="mt-2 text-sm leading-relaxed text-muted sm:text-base">Fitur SOS BK Piket memberi jalur bantuan instan saat situasi mendesak.</p>
        </li>
        <li class="rounded-2xl border border-line border-t-2 border-t-primary bg-surface p-6">
          <span class="grid h-12 w-12 place-items-center rounded-full bg-primary text-xl text-on">
            <i class="fa-solid fa-hand-holding-heart" aria-hidden="true"></i>
          </span>
          <h3 class="mt-5 font-heading text-lg font-semibold">Perlindungan berkelanjutan</h3>
          <p class="mt-2 text-sm leading-relaxed text-muted sm:text-base">Evaluasi dan Reopen Case memastikan siswa tidak dibiarkan sendirian jika perundungan kembali terjadi setelah mediasi selesai.</p>
        </li>
        </ul>
      </div>
    </section>

    <!-- section : faq -->
    <section id="faq" class="scroll-mt-20">
      <div class="mx-auto max-w-5xl px-4 py-16 sm:px-6 md:py-24">
        <div class="text-center">
          <h2 class="font-heading text-3xl font-bold tracking-tight sm:text-4xl">Pertanyaan yang Sering Diajukan</h2>
          <p class="mt-4 text-base leading-relaxed text-muted sm:text-lg">Klik pertanyaan untuk melihat jawabannya.</p>
        </div>
        <div class="mt-12 grid items-start gap-3 md:grid-cols-2 md:gap-6">
          <ul class="space-y-3 md:space-y-4">
          <li class="rounded-2xl border border-line bg-surface">
            <h3>
              <button type="button" id="faq-btn-1" class="faq-btn flex w-full items-center justify-between gap-4 px-5 py-4 text-left font-heading text-base font-medium" aria-expanded="false" aria-controls="faq-panel-1">
                <span>Siapa yang bisa melapor?</span>
                <i class="fa-solid fa-chevron-down faq-icon shrink-0 text-sm text-primary transition-transform" aria-hidden="true"></i>
              </button>
            </h3>
            <div id="faq-panel-1" class="faq-panel" role="region" aria-labelledby="faq-btn-1" inert>
              <div><p class="px-5 pb-5 text-sm leading-relaxed text-muted sm:text-base">Siswa, baik sebagai korban maupun sebagai saksi yang melihat kejadian. Akun pengguna disiapkan oleh admin sekolah.</p></div>
            </div>
          </li>
          <li class="rounded-2xl border border-line bg-surface">
            <h3>
              <button type="button" id="faq-btn-2" class="faq-btn flex w-full items-center justify-between gap-4 px-5 py-4 text-left font-heading text-base font-medium" aria-expanded="false" aria-controls="faq-panel-2">
                <span>Apakah identitasku bisa dirahasiakan?</span>
                <i class="fa-solid fa-chevron-down faq-icon shrink-0 text-sm text-primary transition-transform" aria-hidden="true"></i>
              </button>
            </h3>
            <div id="faq-panel-2" class="faq-panel" role="region" aria-labelledby="faq-btn-2" inert>
              <div><p class="px-5 pb-5 text-sm leading-relaxed text-muted sm:text-base">Bisa. Di langkah pertama formulir ada opsi untuk merahasiakan identitasmu dari pelaku.</p></div>
            </div>
          </li>
          <li class="rounded-2xl border border-line bg-surface">
            <h3>
              <button type="button" id="faq-btn-3" class="faq-btn flex w-full items-center justify-between gap-4 px-5 py-4 text-left font-heading text-base font-medium" aria-expanded="false" aria-controls="faq-panel-3">
                <span>Apakah kejadian di luar sekolah bisa dilaporkan?</span>
                <i class="fa-solid fa-chevron-down faq-icon shrink-0 text-sm text-primary transition-transform" aria-hidden="true"></i>
              </button>
            </h3>
            <div id="faq-panel-3" class="faq-panel" role="region" aria-labelledby="faq-btn-3" inert>
              <div><p class="px-5 pb-5 text-sm leading-relaxed text-muted sm:text-base">Bisa. Kejadian di dalam maupun di luar sekolah boleh dilaporkan, tetapi aplikasi ini khusus dipakai di lingkungan sekolah, bukan di tempat umum.</p></div>
            </div>
          </li>
          <li class="rounded-2xl border border-line bg-surface">
            <h3>
              <button type="button" id="faq-btn-4" class="faq-btn flex w-full items-center justify-between gap-4 px-5 py-4 text-left font-heading text-base font-medium" aria-expanded="false" aria-controls="faq-panel-4">
                <span>Apakah laporan wajib menyertakan bukti?</span>
                <i class="fa-solid fa-chevron-down faq-icon shrink-0 text-sm text-primary transition-transform" aria-hidden="true"></i>
              </button>
            </h3>
            <div id="faq-panel-4" class="faq-panel" role="region" aria-labelledby="faq-btn-4" inert>
              <div><p class="px-5 pb-5 text-sm leading-relaxed text-muted sm:text-base">Ya. Setiap laporan wajib menyertakan minimal 1 bukti, berupa foto, video, audio, atau dokumen.</p></div>
            </div>
          </li>
          </ul>
          <ul class="space-y-3 md:space-y-4">
          <li class="rounded-2xl border border-line bg-surface">
            <h3>
              <button type="button" id="faq-btn-5" class="faq-btn flex w-full items-center justify-between gap-4 px-5 py-4 text-left font-heading text-base font-medium" aria-expanded="false" aria-controls="faq-panel-5">
                <span>Jenis perundungan apa saja yang bisa dilaporkan?</span>
                <i class="fa-solid fa-chevron-down faq-icon shrink-0 text-sm text-primary transition-transform" aria-hidden="true"></i>
              </button>
            </h3>
            <div id="faq-panel-5" class="faq-panel" role="region" aria-labelledby="faq-btn-5" inert>
              <div><p class="px-5 pb-5 text-sm leading-relaxed text-muted sm:text-base">Fisik, verbal, sosial, siber, pemalakan, dan pelecehan.</p></div>
            </div>
          </li>
          <li class="rounded-2xl border border-line bg-surface">
            <h3>
              <button type="button" id="faq-btn-6" class="faq-btn flex w-full items-center justify-between gap-4 px-5 py-4 text-left font-heading text-base font-medium" aria-expanded="false" aria-controls="faq-panel-6">
                <span>Bagaimana kalau situasinya darurat?</span>
                <i class="fa-solid fa-chevron-down faq-icon shrink-0 text-sm text-primary transition-transform" aria-hidden="true"></i>
              </button>
            </h3>
            <div id="faq-panel-6" class="faq-panel" role="region" aria-labelledby="faq-btn-6" inert>
              <div><p class="px-5 pb-5 text-sm leading-relaxed text-muted sm:text-base">Gunakan fitur SOS BK Piket untuk mendapatkan jalur bantuan instan dari Guru BK yang sedang piket.</p></div>
            </div>
          </li>
          <li class="rounded-2xl border border-line bg-surface">
            <h3>
              <button type="button" id="faq-btn-7" class="faq-btn flex w-full items-center justify-between gap-4 px-5 py-4 text-left font-heading text-base font-medium" aria-expanded="false" aria-controls="faq-panel-7">
                <span>Ke mana laporanku dikirim dan bagaimana memantaunya?</span>
                <i class="fa-solid fa-chevron-down faq-icon shrink-0 text-sm text-primary transition-transform" aria-hidden="true"></i>
              </button>
            </h3>
            <div id="faq-panel-7" class="faq-panel" role="region" aria-labelledby="faq-btn-7" inert>
              <div><p class="px-5 pb-5 text-sm leading-relaxed text-muted sm:text-base">Laporan masuk bersamaan ke Wali Kelas dan Guru BK. Guru BK meninjau buktinya. jika tidak valid, laporan ditolak beserta alasannya, dan jika valid, laporan diproses sampai selesai. Kamu bisa memantau perkembangannya di menu Laporan atau Riwayat.</p></div>
            </div>
          </li>
          <li class="rounded-2xl border border-line bg-surface">
            <h3>
              <button type="button" id="faq-btn-8" class="faq-btn flex w-full items-center justify-between gap-4 px-5 py-4 text-left font-heading text-base font-medium" aria-expanded="false" aria-controls="faq-panel-8">
                <span>Bagaimana kalau perundungan terulang setelah kasus selesai?</span>
                <i class="fa-solid fa-chevron-down faq-icon shrink-0 text-sm text-primary transition-transform" aria-hidden="true"></i>
              </button>
            </h3>
            <div id="faq-panel-8" class="faq-panel" role="region" aria-labelledby="faq-btn-8" inert>
              <div><p class="px-5 pb-5 text-sm leading-relaxed text-muted sm:text-base">Saat kasus selesai, kamu diminta menilai hasilnya. Pilih "Belum aman / terulang" dan kasus akan dibuka kembali secara Reopen Case.</p></div>
            </div>
          </li>
          </ul>
        </div>
      </div>
    </section>
  </main>

  <!-- ================= FOOTER ================= -->
  <footer>
    <div aria-hidden="true">
      <svg class="block h-12 w-full sm:h-20" viewBox="0 0 1440 100" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
        <path class="wave-a" d="M0,25 C200,70 520,10 760,45 C1000,80 1240,20 1440,50 L1440,100 L0,100 Z" />
        <path class="wave-b" d="M0,40 C240,90 480,0 720,30 C960,60 1200,100 1440,45 L1440,100 L0,100 Z" />
        <path class="wave-front" d="M0,65 C300,10 560,95 840,60 C1100,28 1300,70 1440,55 L1440,100 L0,100 Z" />
      </svg>
    </div>

    <div class="-mt-px bg-f-bg text-f-text">
      <div class="mx-auto grid max-w-6xl gap-10 px-4 pb-10 pt-4 sm:px-6 md:grid-cols-[1.6fr_1fr_1.3fr]">
        <div>
          <a href="#beranda" class="inline-flex items-center gap-2.5 font-heading text-lg font-semibold tracking-tight" aria-label="LaporBullying, ke atas">
            <span class="grid h-9 w-9 place-items-center rounded-xl bg-f-accent text-f-on"><i class="fa-solid fa-shield-heart" aria-hidden="true"></i></span>
            <span>Lapor<span class="text-f-accent">Bullying</span></span>
          </a>
          <p class="mt-4 max-w-sm text-sm leading-relaxed text-f-muted">
            Aplikasi web untuk melaporkan, memantau, dan menindaklanjuti kasus perundungan siswa di sekolah secara aman dan terdokumentasi.
          </p>
        </div>

        <nav aria-label="Navigasi footer">
          <h2 class="font-heading text-sm font-semibold uppercase tracking-wider">Navigasi utama</h2>
          <ul class="mt-4 space-y-2.5 text-sm">
            <li><a href="#tentang" class="text-f-muted transition hover:text-f-accent">Tentang</a></li>
            <li><a href="#tujuan" class="text-f-muted transition hover:text-f-accent">Tujuan</a></li>
            <li><a href="#panduan" class="text-f-muted transition hover:text-f-accent">Panduan</a></li>
            <li><a href="#dampak" class="text-f-muted transition hover:text-f-accent">Dampak</a></li>
            <li><a href="#faq" class="text-f-muted transition hover:text-f-accent">FAQ</a></li>
          </ul>
        </nav>

        <div>
          <h2 class="font-heading text-sm font-semibold uppercase tracking-wider">Hubungi kami</h2>
          <ul class="mt-4 space-y-3 text-sm text-f-muted">
            <li class="flex items-start gap-3"><i class="fa-solid fa-location-dot mt-0.5 w-4 text-center text-f-accent" aria-hidden="true"></i><span>SMK INFORMATIKA SUMEDANG, SUMEDANG</span></li>
            <li class="flex items-start gap-3"><i class="fa-solid fa-envelope mt-0.5 w-4 text-center text-f-accent" aria-hidden="true"></i><a href="mailto:laporbullying17@smk.sch.id" class="transition hover:text-f-accent">laporbullying17@smk.sch.id</a></li>
          </ul>
          <p class="mt-4 text-sm leading-relaxed text-f-muted">Dalam keadaan darurat, gunakan fitur SOS BK Piket di aplikasi.</p>
        </div>
      </div>

      <div class="mx-auto max-w-6xl px-4 sm:px-6">
        <div class="flex flex-col gap-3 border-t border-f-line py-6 text-sm text-f-muted sm:flex-row sm:items-center sm:justify-between">
          <p>&copy; 2026 LaporBullying. Seluruh hak cipta dilindungi.</p>
          <ul class="flex gap-5">
            <li><a href="#" class="transition hover:text-f-accent">Kebijakan Privasi</a></li>
            <li><a href="#" class="transition hover:text-f-accent">Ketentuan Layanan</a></li>
          </ul>
        </div>
      </div>
    </div>
  </footer>

  <!-- ================= SCRIPT ================= -->
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script>
    $(function () {
      var $nav = $('#navbar');
      var $btn = $('#menu-btn');
      var $panel = $('#mobile-panel');
      var $html = $('html');

      /* ---------- navbar scroll Blur ---------- */
      function onScroll() { $nav.toggleClass('scrolled', $(window).scrollTop() > 8); }
      $(window).on('scroll', onScroll);
      onScroll();

      /* ---------- Hamburger ---------- */
      function setMenu(open) {
        $panel.toggleClass('open', open);
        $btn.attr({ 'aria-expanded': open, 'aria-label': open ? 'Tutup menu' : 'Buka menu' })
            .find('i').attr('class', open ? 'fa-solid fa-xmark' : 'fa-solid fa-bars');
        // Link di panel yang tertutup tidak boleh bisa difokus dengan Tab
        $panel.attr('inert', open ? null : '');
      }
      $panel.attr('inert', '');
      $btn.on('click', function () { setMenu(!$panel.hasClass('open')); });
      $panel.on('click', 'a', function () { setMenu(false); });
      $(document).on('keydown', function (e) {
        if (e.key === 'Escape' && $panel.hasClass('open')) { setMenu(false); $btn.trigger('focus'); }
      });
      $(window).on('resize', function () { if (window.innerWidth >= 768) setMenu(false); });

      /* ---------- Link active ---------- */
      var $sections = $('main section[id]');
      function setActive(id) {
        $('.nav-link').removeAttr('aria-current')
          .filter('[href="#' + id + '"]').attr('aria-current', 'page');
      }
      function spy() {
        var y = $(window).scrollTop() + 120, current = $sections.first().attr('id');
        $sections.each(function () { if (this.offsetTop <= y) current = this.id; });
        setActive(current);
      }
      $(window).on('scroll', spy);
      spy();

      /* ---------- FAQ ---------- */
      $('.faq-btn').on('click', function () {
        var open = $(this).attr('aria-expanded') === 'true';
        var $p = $('#' + $(this).attr('aria-controls'));
        $(this).attr('aria-expanded', !open);
        $p.toggleClass('open', !open).attr('inert', open ? '' : null);
      });

      /* ---------- Mode light & dark ---------- */
      function applyTheme(dark) {
        $html.toggleClass('dark', dark);
        $('.theme-toggle').attr({
          'aria-pressed': dark,
          'aria-label': dark ? 'Ganti ke mode terang' : 'Ganti ke mode gelap'
        });
        try { localStorage.setItem('theme', dark ? 'dark' : 'light'); } catch (e) {}
      }
      var saved = null;
      try { saved = localStorage.getItem('theme'); } catch (e) {}
      applyTheme(saved ? saved === 'dark' : true); // bawaan: gelap
      $('.theme-toggle').on('click', function () { applyTheme(!$html.hasClass('dark')); });
    });
  </script>
</body>
</html>