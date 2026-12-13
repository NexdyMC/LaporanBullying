<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Dashboard - E-Vote OSIS</title>
<script src="https://cdn.tailwindcss.com"></script>
<script>
tailwind.config = {
  darkMode: 'class',
  theme: {
    extend: {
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
  :root {
    --bg: 248 250 252; --surface: 255 255 255; --line: 226 232 240; --soft: 241 245 249;
    --text: 15 23 42; --muted: 100 116 139; --primary: 37 99 235; --on: 255 255 255;
    --f-bg: 15 23 42; --f-text: 226 232 240; --f-muted: 148 163 184; --f-line: 30 41 59;
    --f-accent: 250 204 21; --f-on: 15 23 42; --h-bg: 255 255 255;
  }
  .dark {
    --bg: 11 17 32; --surface: 17 24 39; --line: 31 41 55; --soft: 30 41 59;
    --text: 241 245 249; --muted: 148 163 184; --primary: 59 130 246; --on: 255 255 255;
    --f-bg: 2 6 23; --f-text: 226 232 240; --f-muted: 148 163 184; --f-line: 30 41 59;
    --f-accent: 250 204 21; --f-on: 15 23 42; --h-bg: 17 24 39;
  }
</style>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<script>try { if (localStorage.getItem('theme') === 'dark') document.documentElement.classList.add('dark'); } catch (e) {}</script>
</head>
<body class="bg-bg text-text" style="font-family:'Segoe UI',Inter,system-ui,Arial,sans-serif">

<div id="overlay" class="fixed inset-0 bg-black/50 z-30 hidden lg:hidden"></div>

<!-- SIDEBAR -->
<aside id="sidebar" class="fixed inset-y-0 left-0 w-64 bg-f-bg flex flex-col z-40 -translate-x-full lg:translate-x-0 transition-transform duration-200">
  <div class="flex items-center gap-3 px-6 h-20 border-b border-f-line">
    <div class="w-10 h-10 rounded-lg bg-primary flex items-center justify-center text-f-accent font-extrabold text-xs">Logo</div>
    <div class="leading-tight min-w-0">
      <p class="text-f-text font-bold text-sm">E-VOTE OSIS</p>
      <p class="text-f-muted text-[11px] truncate">SMK INFORMATIKA SUMEDANG</p>
    </div>
  </div>

  <nav class="flex-1 px-3 py-6">
    <p class="px-3 mb-3 text-[11px] tracking-wider text-f-muted">MENU UTAMA</p>
    <div id="menu" class="space-y-2"></div>
  </nav>

  <div class="px-3 py-5 border-t border-f-line">
    <a href="#" id="logout" class="flex items-center gap-4 px-4 py-3 rounded-xl border-l-4 border-transparent text-f-text font-semibold text-sm transition-colors hover:bg-red-500/15 hover:text-red-400 hover:border-red-500">
      <i class="fa-solid fa-right-from-bracket w-8 text-center text-[21px]"></i><span>Logout</span>
    </a>
  </div>
</aside>

<!-- KONTEN -->
<div class="lg:ml-64 min-h-screen">
  <header class="bg-h-bg border-b border-line h-20 px-4 sm:px-8 flex items-center justify-between">
    <div class="flex items-center gap-3">
      <button id="burger" class="lg:hidden w-10 h-10 rounded-lg border border-line text-muted"><i class="fa-solid fa-bars"></i></button>
      <div>
        <h1 class="text-xl font-bold leading-tight">Dashboard</h1>
        <p class="text-xs text-muted">Admin <i class="fa-solid fa-chevron-right text-[8px] mx-1"></i> <span class="text-primary font-semibold">Dashboard</span></p>
      </div>
    </div>
    <div class="flex items-center gap-3">
      <button id="theme" title="Ganti tema" class="w-10 h-10 rounded-lg border border-line text-muted hover:bg-soft"><i class="fa-solid fa-moon dark:hidden"></i><i class="fa-solid fa-sun hidden dark:inline"></i></button>
      <div class="w-10 h-10 rounded-full border border-line bg-soft flex items-center justify-center text-muted"><i class="fa-solid fa-user"></i></div>
      <div class="hidden sm:block text-right leading-tight">
        <p class="text-sm font-semibold">Febri Pratama</p>
        <p class="text-xs text-muted">Admin Pemilu</p>
      </div>
      <i class="fa-solid fa-chevron-down text-xs text-muted"></i>
    </div>
  </header>

  <main class="p-4 sm:p-8">
    <div class="flex flex-wrap items-start justify-between gap-4">
      <div>
        <div class="flex flex-wrap items-center gap-3">
          <h2 class="text-2xl font-bold">Statistik Hasil Pemilihan</h2>
          <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-500/15 text-emerald-600 dark:text-emerald-400 text-xs font-semibold border border-emerald-500/30">
            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>BERLANGSUNG
          </span>
        </div>
        <p class="text-sm text-muted mt-1">E-VOTE OSIS • SMK INFORMATIKA SUMEDANG (TP. 2026-2027)</p>
      </div>
      <button id="refresh" class="flex items-center gap-2 px-4 py-2 bg-surface border border-line rounded-lg text-xs font-semibold shadow-sm hover:bg-soft">
        <i class="fa-solid fa-rotate text-emerald-500"></i>Auto-refresh real-time (1 Menit)
      </button>
    </div>

    <div id="cards" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mt-8"></div>

    <section class="bg-surface border border-line rounded-2xl mt-8 overflow-hidden">
      <div class="p-6 flex flex-wrap items-center justify-between gap-3">
        <div>
          <h3 class="text-lg font-bold">Tabel Rekapitulasi Kelompok Pemilih</h3>
          <p class="text-xs text-muted mt-1">Rincian perolehan suara berdasar kelompok: Kelas XII, Kelas XI, Kelas X, dan Guru</p>
        </div>
        <span id="totalGroup" class="px-3 py-1.5 bg-soft rounded-lg text-xs font-semibold text-muted"></span>
      </div>
      <div class="overflow-x-auto">
        <table class="w-full text-sm min-w-[820px]">
          <thead class="bg-soft text-xs text-muted tracking-wide border-y border-line">
            <tr>
              <th class="px-6 py-4 text-left">NO</th>
              <th class="px-3 py-4 text-left">KELOMPOK<br>PEMILIH</th>
              <th class="px-3 py-4 text-left">KETERANGAN</th>
              <th class="px-3 py-4 text-center">TOTAL<br>DPT</th>
              <th class="px-3 py-4 text-center">SUDAH<br>VOTING</th>
              <th class="px-3 py-4 text-center">BELUM<br>VOTING</th>
              <th class="px-3 py-4 text-left">PARTISIPASI</th>
              <th class="px-6 py-4 text-center">STATUS</th>
            </tr>
          </thead>
          <tbody id="rows" class="divide-y divide-line"></tbody>
        </table>
      </div>
    </section>
  </main>
</div>

<script>
$(function () {
  const menus = [
    { label: 'Dashboard',            icon: 'fa-chart-simple', active: true },
    { label: 'Data Pengguna',        icon: 'fa-users' },
    { label: 'Data Kelas & Wali',    icon: 'fa-chalkboard-user' },
    { label: 'Kategori Perundungan', icon: 'fa-tags' },
    { label: 'Profil',               icon: 'fa-circle-user' }
  ];
  const groups = [
    { name: 'Kelas XII', code: 'XII', desc: 'Siswa Tingkat Akhir',    icon: 'fa-graduation-cap',  dpt: 376, voted: 226, c: 'indigo' },
    { name: 'Kelas XI',  code: 'XI',  desc: 'Siswa Tingkat Menengah', icon: 'fa-user-graduate',   dpt: 352, voted: 243, c: 'blue' },
    { name: 'Kelas X',   code: 'X',   desc: 'Siswa Tingkat Awal',     icon: 'fa-user',            dpt: 400, voted: 320, c: 'sky' },
    { name: 'Guru',      code: 'GR',  desc: 'Guru dan Staf Pengajar', icon: 'fa-chalkboard-user', dpt: 152, voted: 116, c: 'emerald' }
  ];
  // Kelas penuh ditulis lengkap agar terbaca oleh Tailwind CDN
  const tone = {
    indigo:  { bar: 'bg-indigo-500',  ic: 'bg-indigo-500/10 text-indigo-500' },
    blue:    { bar: 'bg-primary',     ic: 'bg-primary/10 text-primary' },
    sky:     { bar: 'bg-sky-500',     ic: 'bg-sky-500/10 text-sky-500' },
    emerald: { bar: 'bg-emerald-500', ic: 'bg-emerald-500/10 text-emerald-500' }
  };
  const fmt = n => n.toLocaleString('en-US');
  const pct = (a, b) => Math.round(a / b * 1000) / 10;

  // Sidebar
  const base = 'flex items-center gap-4 px-4 py-3 rounded-xl border-l-4 text-sm font-semibold transition-colors';
  const idle = 'border-transparent text-f-muted hover:bg-f-line hover:text-f-text';
  const on   = 'border-f-accent text-f-accent bg-gradient-to-r from-f-accent/10 to-f-text/5';
  menus.forEach(m => $('#menu').append(
    `<a href="#" class="${base} ${m.active ? on : idle}"><i class="fa-solid ${m.icon} w-8 text-center text-[21px]"></i><span class="leading-tight">${m.label}</span></a>`));
  $('#menu').on('click', 'a', function (e) {
    e.preventDefault();
    $('#menu a').attr('class', `${base} ${idle}`);
    $(this).attr('class', `${base} ${on}`);
    closeSidebar();
  });
  const openSidebar  = () => { $('#sidebar').removeClass('-translate-x-full'); $('#overlay').removeClass('hidden'); };
  const closeSidebar = () => { $('#sidebar').addClass('-translate-x-full');    $('#overlay').addClass('hidden'); };
  $('#burger').on('click', openSidebar);
  $('#overlay').on('click', closeSidebar);

  // Tema
  $('#theme').on('click', () => {
    const dark = $('html').toggleClass('dark').hasClass('dark');
    try { localStorage.setItem('theme', dark ? 'dark' : 'light'); } catch (e) {}
  });

  // Kartu
  const dpt = groups.reduce((s, g) => s + g.dpt, 0);
  const voted = groups.reduce((s, g) => s + g.voted, 0);
  const left = dpt - voted;
  const card = (label, value, color, note, noteColor, icon, iconBox) => `
    <div class="bg-surface border border-line rounded-2xl p-6 flex justify-between items-start">
      <div>
        <p class="text-xs font-semibold text-muted tracking-wide">${label}</p>
        <p class="text-4xl font-extrabold mt-1 ${color}">${value}</p>
        <p class="text-xs mt-1 ${noteColor}">${note}</p>
      </div>
      <div class="w-12 h-12 rounded-xl flex items-center justify-center ${iconBox}"><i class="fa-solid ${icon}"></i></div>
    </div>`;
  $('#cards').html(
    card('TOTAL DPT (PEMILIH)', fmt(dpt), 'text-text', 'Hak suara terdaftar di<br>sistem', 'text-muted', 'fa-users', 'bg-primary/10 text-primary') +
    card('SUARA MASUK', fmt(voted), 'text-emerald-500', `<i class="fa-solid fa-arrow-trend-up"></i> ${pct(voted, dpt)}% partisipasi`, 'text-emerald-500 font-semibold', 'fa-inbox', 'bg-emerald-500/10 text-emerald-500') +
    card('BELUM MEMILIH', fmt(left), 'text-amber-500', `${pct(left, dpt)}% belum menyalurkan`, 'text-amber-500 font-semibold', 'fa-hourglass-half', 'bg-amber-500/10 text-amber-500') +
    `<div class="bg-f-bg rounded-2xl p-6 text-f-text flex flex-col justify-between border border-f-line">
       <div class="flex justify-between items-start">
         <div>
           <p class="text-xs font-semibold text-f-muted tracking-wide">JADWAL PEMILIHAN</p>
           <p class="text-2xl font-extrabold text-f-accent mt-1">SEDANG BUKA</p>
         </div>
         <div class="w-10 h-10 rounded-xl bg-f-text/10 flex items-center justify-center text-f-accent"><i class="fa-solid fa-calendar-check"></i></div>
       </div>
       <p class="text-[11px] text-f-muted border-t border-f-line pt-3 mt-4">Batas: 01 Jan 2027, 17:00 WIB</p>
     </div>`);

  // Tabel
  $('#totalGroup').text(`Total Kelompok: ${groups.length} Kategori`);
  groups.forEach((g, i) => {
    const p = pct(g.voted, g.dpt), t = tone[g.c];
    const status = p >= 60
      ? '<span class="px-3 py-1 rounded-full text-[11px] font-bold bg-primary/10 text-primary border border-primary/30">Tinggi</span>'
      : '<span class="px-3 py-1 rounded-full text-[11px] font-bold bg-amber-500/10 text-amber-500 border border-amber-500/30">Sedang</span>';
    $('#rows').append(`
      <tr>
        <td class="px-6 py-4 text-muted">${i + 1}</td>
        <td class="px-3 py-4">
          <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center ${t.ic}"><i class="fa-solid ${g.icon}"></i></div>
            <div class="leading-tight"><p class="font-bold">${g.name}</p><p class="text-[11px] text-muted">Kode: ${g.code}</p></div>
          </div>
        </td>
        <td class="px-3 py-4 text-muted">${g.desc}</td>
        <td class="px-3 py-4 text-center font-bold">${g.dpt}</td>
        <td class="px-3 py-4 text-center"><span class="px-3 py-1 rounded-full bg-emerald-500/15 text-emerald-600 dark:text-emerald-400 text-xs font-bold">${g.voted}</span></td>
        <td class="px-3 py-4 text-center"><span class="px-3 py-1 rounded-full bg-amber-500/15 text-amber-600 dark:text-amber-400 text-xs font-bold">${g.dpt - g.voted}</span></td>
        <td class="px-3 py-4 w-56">
          <div class="flex justify-between text-[11px] text-muted mb-1"><span class="font-semibold text-text">${p}%</span><span>${g.voted}/${g.dpt}</span></div>
          <div class="h-2 bg-soft rounded-full"><div class="h-2 rounded-full ${t.bar}" style="width:${p}%"></div></div>
        </td>
        <td class="px-6 py-4 text-center">${status}</td>
      </tr>`);
  });

  // Auto refresh
  const spin = () => { const $i = $('#refresh i').addClass('fa-spin'); setTimeout(() => $i.removeClass('fa-spin'), 800); };
  $('#refresh').on('click', spin);
  setInterval(spin, 60000);
  $('#logout').on('click', e => e.preventDefault());
});
</script>
</body>
</html>
