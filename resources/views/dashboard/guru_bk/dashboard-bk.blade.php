@extends('layouts.app')

@section('title', 'Dashboard Guru BK | LaporBullying')

@section('content')
  <div class="flex min-h-screen w-full">

    <!-- Lapisan gelap saat sidebar terbuka di HP -->
    <div id="sb-ov" class="fixed inset-0 z-40 hidden bg-black/60 backdrop-blur-sm lg:hidden"></div>

    <!-- ================= SIDEBAR ================= -->
    <aside id="sidebar" class="thin-scroll fixed inset-y-0 left-0 z-50 flex h-full w-64 shrink-0 -translate-x-full flex-col overflow-y-auto border-r border-f-line bg-f-bg text-f-text shadow-2xl transition-transform duration-300 ease-in-out lg:static lg:sticky lg:top-0 lg:z-auto lg:h-screen lg:translate-x-0 lg:shadow-none" aria-label="Navigasi samping">
      <div class="flex h-20 shrink-0 items-center justify-between gap-3 border-b border-f-line px-6">
        <div class="flex min-w-0 items-center gap-3">
          <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-f-accent text-f-on"><i class="fa-solid fa-shield-heart" aria-hidden="true"></i></span>
          <div class="min-w-0">
            <p class="truncate font-heading text-sm font-semibold leading-tight">Lapor<span class="text-f-accent">Bullying</span></p>
            <p class="truncate text-[11px] text-f-muted">Guru BK</p>
          </div>
        </div>
        <button type="button" id="sb-close" class="-mr-2 rounded-lg p-2 text-f-muted hover:bg-f-line/50 hover:text-f-text lg:hidden" aria-label="Tutup navigasi"><i class="fa-solid fa-xmark text-lg" aria-hidden="true"></i></button>
      </div>

      <nav class="flex-1 space-y-1.5 px-3 py-6" aria-label="Menu utama">
        <p class="mb-2 px-3 text-[11px] font-semibold uppercase tracking-widest text-f-muted">Menu Utama</p>
        <ul id="nav-side" class="space-y-1.5"></ul>
      </nav>

      <div class="shrink-0 space-y-1.5 border-t border-f-line px-3 py-5">
        <a href="{{ route('profil') }}" class="flex items-center gap-3 rounded-xl border-l-4 border-transparent px-3 py-2.5 text-sm font-medium text-f-muted hover:bg-f-line/40 hover:text-f-text"><i class="fa-solid fa-user fa-lg w-5 text-center" aria-hidden="true"></i>Profil</a>
        <a href="{{ route('login') }}" class="flex items-center gap-3 rounded-xl border-l-4 border-transparent px-3 py-2.5 text-sm font-medium text-f-muted hover:border-[rgb(var(--bad))] hover:bg-[rgb(var(--bad)/.18)] hover:text-[rgb(var(--bad))]"><i class="fa-solid fa-right-from-bracket fa-lg w-5 text-center" aria-hidden="true"></i>Logout</a>
      </div>
    </aside>

    <!-- ================= KONTEN ================= -->
    <div class="flex min-h-screen min-w-0 flex-1 flex-col">
      <header class="sticky top-0 z-30 w-full border-b border-line bg-bg/85 backdrop-blur-md">
        <div class="flex h-20 items-center justify-between gap-4 px-4 sm:px-8">
          <div class="flex min-w-0 items-center gap-3">
            <button type="button" id="sb-open" class="grid h-10 w-10 shrink-0 place-items-center rounded-xl border border-line bg-surface transition hover:border-primary active:scale-95 lg:hidden" aria-label="Buka menu navigasi" aria-controls="sidebar"><i class="fa-solid fa-bars" aria-hidden="true"></i></button>
            <div class="min-w-0">
              <h1 class="truncate font-heading text-lg font-semibold sm:text-xl">Dashboard</h1>
              <p class="mt-0.5 flex items-center gap-1.5 truncate text-xs text-muted"><span>Guru BK</span><i class="fa-solid fa-chevron-right text-[9px]" aria-hidden="true"></i><span class="font-medium text-primary">Dashboard</span></p>
            </div>
          </div>
          <div class="flex shrink-0 items-center gap-3">
            <button type="button" class="theme-toggle grid h-10 w-10 place-items-center rounded-xl border border-line bg-surface text-muted transition hover:text-text" aria-label="Ganti ke mode terang" aria-pressed="true">
              <i class="fa-solid fa-sun hidden dark:inline" aria-hidden="true"></i><i class="fa-solid fa-moon dark:hidden" aria-hidden="true"></i>
            </button>
            <a href="{{ route('profil') }}" class="flex items-center gap-3" aria-label="Profil">
              <span class="grid h-10 w-10 place-items-center rounded-full border-2 border-primary/40 bg-soft font-heading text-sm font-semibold text-primary" id="hd-ini" aria-hidden="true"></span>
              <span class="hidden text-right sm:block"><span id="hd-name" class="block text-sm font-semibold leading-tight"></span><span class="block text-xs text-muted">Guru BK</span></span>
            </a>
          </div>
        </div>
      </header>

      <main id="konten" class="w-full space-y-8 p-4 pb-24 sm:p-8 lg:pb-8">

        <!-- Judul + waktu pembaruan -->
        <div class="flex flex-col items-start justify-between gap-3 md:flex-row md:items-center">
          <div>
            <h2 class="font-heading text-2xl font-bold">Ringkasan Kasus</h2>
            <p id="bulan" class="mt-1 text-sm text-muted"></p>
          </div>
          <div class="flex items-center gap-2 rounded-xl border border-line bg-surface px-3.5 py-2 text-xs font-medium text-muted shadow-sm">
            <i class="fa-solid fa-arrows-rotate text-primary" aria-hidden="true"></i><span id="upd">Diperbarui</span>
          </div>
        </div>

        <!-- SOS aktif -->
        <section id="sos-wrap" class="hidden space-y-3" aria-label="SOS aktif"></section>

        <!-- Kartu ringkasan -->
        <section id="stats" class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4" aria-label="Ringkasan jumlah laporan"></section>

        <!-- Tabel + panel kanan -->
        <section class="grid grid-cols-1 gap-6 xl:grid-cols-3">
          <div class="card overflow-hidden xl:col-span-2">
            <div class="flex items-center justify-between gap-3 border-b border-line p-5">
              <div><h3 class="font-heading text-lg font-bold">Laporan Terbaru</h3><p class="mt-0.5 text-xs text-muted">Kasus reopen selalu di paling atas</p></div>
              <a href="{{ route('guru.bk.laporan.index') }}" class="text-sm font-semibold text-primary hover:underline">Semua laporan <i class="fa-solid fa-arrow-right text-xs" aria-hidden="true"></i></a>
            </div>
            <div class="overflow-x-auto"><table class="w-full text-left text-sm">
              <thead class="border-b border-line bg-soft/60 text-xs font-bold uppercase tracking-wider text-muted"><tr>
                <th scope="col" class="px-5 py-3">Kode</th><th scope="col" class="px-3 py-3">Tanggal</th><th scope="col" class="px-3 py-3">Kategori</th><th scope="col" class="px-3 py-3">Korban</th><th scope="col" class="px-3 py-3">Terlapor</th><th scope="col" class="px-3 py-3">Status</th><th scope="col" class="px-5 py-3"><span class="sr-only">Aksi</span></th>
              </tr></thead>
              <tbody id="tb" class="divide-y divide-line font-medium"></tbody>
            </table></div>
          </div>

          <div class="space-y-6">
            <div class="card card-bad p-5" id="reopen-card">
              <h3 class="font-heading text-lg font-bold"><i class="fa-solid fa-rotate-left mr-2 text-[rgb(var(--bad))]" aria-hidden="true"></i>Kasus Reopen</h3>
              <p class="mt-0.5 text-xs text-muted">Perundungan terulang. Tinjau lebih dulu.</p>
              <ul id="reopen-list" class="mt-4 space-y-3"></ul>
            </div>
            <div class="card p-5">
              <h3 class="font-heading text-lg font-bold"><i class="fa-solid fa-bell mr-2 text-primary" aria-hidden="true"></i>Piket SOS Hari Ini</h3>
              <div id="piket" class="mt-4"></div>
              <a href="{{ route('guru.bk.sos.index') }}" class="mt-4 inline-flex text-sm font-semibold text-primary hover:underline">Atur jadwal piket <i class="ml-1 fa-solid fa-arrow-right self-center text-xs" aria-hidden="true"></i></a>
            </div>
          </div>
        </section>

        <!-- Grafik -->
        <section class="grid grid-cols-1 gap-6 lg:grid-cols-3">
          <div class="card p-5 sm:p-6 lg:col-span-2">
            <h3 class="font-heading text-lg font-bold">Laporan Masuk 7 Hari Terakhir</h3>
            <p class="text-xs text-muted">Jumlah laporan baru per hari</p>
            <div class="chart-box relative mt-4 h-64 w-full"><canvas id="c-tren" aria-label="Grafik laporan masuk 7 hari terakhir" role="img"></canvas></div>
          </div>
          <div class="card p-5 sm:p-6">
            <h3 class="font-heading text-lg font-bold">Laporan per Kategori</h3>
            <p class="text-xs text-muted">Bulan ini</p>
            <div class="chart-box relative mt-4 h-64 w-full"><canvas id="c-kat" aria-label="Grafik laporan per kategori bulan ini" role="img"></canvas></div>
          </div>
        </section>
      </main>

      <!-- ===== Navigasi bawah (HP) ===== -->
      <nav class="fixed inset-x-0 bottom-0 z-40 border-t border-f-line bg-f-bg/95 px-2 py-2 shadow-xl backdrop-blur-md lg:hidden" aria-label="Navigasi bawah">
        <ul id="nav-bottom" class="mx-auto flex w-full max-w-lg items-center justify-around gap-1"></ul>
      </nav>

      <!-- ===== Lembar menu (HP) ===== -->
      <div id="sheet-ov" class="fixed inset-0 z-50 hidden bg-black/60 backdrop-blur-sm lg:hidden"></div>
      <div id="sheet" inert class="fixed inset-x-0 bottom-0 z-50 translate-y-full rounded-t-3xl border-t border-line bg-surface p-4 shadow-2xl transition-transform duration-300 ease-out lg:hidden" role="dialog" aria-modal="true" aria-labelledby="sheet-t">
        <div class="mx-auto mb-4 h-1.5 w-12 rounded-full bg-line"></div>
        <div class="mb-4 flex items-center gap-3 border-b border-line pb-4">
          <span class="grid h-12 w-12 shrink-0 place-items-center rounded-2xl bg-soft font-heading font-semibold text-primary" id="sh-ini" aria-hidden="true"></span>
          <div class="min-w-0 flex-1"><h2 id="sheet-t" class="truncate text-base font-bold leading-tight"></h2><p class="text-xs text-muted">Guru BK</p></div>
          <button type="button" id="sheet-x" class="rounded-full p-2 text-muted hover:bg-soft" aria-label="Tutup menu"><i class="fa-solid fa-xmark text-lg" aria-hidden="true"></i></button>
        </div>
        <ul id="sheet-list" class="space-y-2.5"></ul>
      </div>
    </div>
  </div>
@endsection

@push('scripts')
  <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
  <script>
  $(function () {
    function esc(s) { return $('<div>').text(s == null ? '' : s).html(); }
    function pad(n) { return ('0' + n).slice(-2); }
    function ago(n) { var d = new Date(); d.setDate(d.getDate() - n); return d; }
    function fmt(d) { return d.toLocaleDateString('id-ID', { day: 'numeric', month: 'short' }); }

    var USER = { name: @json(auth()->user()->name ?? 'Bu Ratna Sari, S.Pd.') };
    var STATUS = { diterima: ['Baru', 'fa-inbox'], ditinjau: ['Ditinjau', 'fa-magnifying-glass'], diproses: ['Diproses', 'fa-gears'], selesai: ['Selesai', 'fa-circle-check'], ditolak: ['Ditolak', 'fa-ban'], reopen: ['Reopen', 'fa-rotate-left'] };
    var R = [
      { id: 'LB-2026-021', d: 0,  kat: 'Verbal',    korban: 'Febri Pratama', kelas: 'X RPL 1',  terlapor: 'R.A. (X TKJ 2)',  st: 'diterima' },
      { id: 'LB-2026-020', d: 0,  kat: 'Siber',     korban: 'Dimas Saputra', kelas: 'X RPL 2',  terlapor: 'G.P. (X RPL 3)',  st: 'diterima' },
      { id: 'LB-2026-019', d: 1,  kat: 'Fisik',     korban: 'Nadia Putri',   kelas: 'XI DKV 1', terlapor: 'T.S. (XI RPL 2)', st: 'ditinjau' },
      { id: 'LB-2026-017', d: 3,  kat: 'Pemalakan', korban: 'M. Rizal',      kelas: 'X TKJ 1',  terlapor: 'A.F. (XI TKJ 3)', st: 'diproses' },
      { id: 'LB-2026-014', d: 6,  kat: 'Sosial',    korban: 'Salsa Amelia',  kelas: 'XII AKL 2', terlapor: 'Y.K. (XII AKL 2)', st: 'reopen', ago: 2 },
      { id: 'LB-2026-011', d: 9,  kat: 'Siber',     korban: 'Dimas Saputra', kelas: 'X RPL 2',  terlapor: 'G.P. (X RPL 3)',  st: 'reopen', ago: 1 },
      { id: 'LB-2026-009', d: 12, kat: 'Verbal',    korban: 'Aulia Rahma',   kelas: 'XI RPL 4', terlapor: 'B.N. (XI RPL 4)', st: 'selesai' },
      { id: 'LB-2026-004', d: 20, kat: 'Fisik',     korban: 'Rafi Maulana',  kelas: 'X TKJ 2',  terlapor: 'Tidak diketahui', st: 'ditolak' }
    ];
    var SOS = [{ nama: 'Febri Pratama', kelas: 'X RPL 1', lokasi: 'Kantin', t: Date.now() - 2 * 60000 }];
    var PIKET = { aktif: true, hp: '0812 0000 0000' };
    var KAT = [['Fisik', 3], ['Verbal', 6], ['Sosial', 2], ['Siber', 5], ['Pemalakan', 1], ['Pelecehan', 1]];
    var TREN = [2, 1, 3, 0, 4, 2, 3];

    function count(f) { return $.grep(R, f).length; }
    var nReopen = count(function (r) { return r.st === 'reopen'; });

    var NAV = [
      { t: 'Dashboard', s: 'Dashboard', i: 'fa-chart-pie', h: @json(route('guru.bk.home')), cur: true },
      { t: 'Semua Laporan', s: 'Laporan', i: 'fa-folder-open', h: @json(route('guru.bk.laporan.index')) },
      { t: 'Kasus Reopen', s: 'Reopen', i: 'fa-rotate-left', h: @json(route('guru.bk.reopen.index')), badge: nReopen },
      { t: 'Tindak Lanjut', s: 'Tindak', i: 'fa-handshake-angle', h: @json(route('guru.bk.laporan.index')) },
      { t: 'Jadwal Piket SOS', s: 'Piket', i: 'fa-bell', h: @json(route('guru.bk.sos.index')) }
    ];
    $('#nav-side').html($.map(NAV, function (n) {
      var cls = n.cur ? 'border-f-accent bg-f-accent/10 text-f-accent' : 'border-transparent text-f-muted hover:bg-f-line/40 hover:text-f-text';
      return '<li><a href="' + n.h + '" class="flex items-center gap-3 rounded-xl border-l-4 px-3 py-2.5 text-sm font-medium ' + cls + '"' + (n.cur ? ' aria-current="page"' : '') + '><i class="fa-solid ' + n.i + ' fa-lg w-5 text-center" aria-hidden="true"></i>' + n.t +
        (n.badge ? '<span class="ml-auto rounded-full bg-[rgb(var(--bad))] px-2 py-0.5 text-[11px] font-bold text-[rgb(var(--on-bad))]" aria-label="' + n.badge + ' kasus">' + n.badge + '</span>' : '') + '</a></li>';
    }).join(''));
    $('#nav-bottom').html($.map(NAV.slice(0, 4), function (n) {
      return '<li class="min-w-0 flex-1"><a href="' + n.h + '" class="relative flex flex-col items-center gap-1 rounded-lg px-1 py-2 text-[11px] font-semibold ' + (n.cur ? 'bg-f-accent/10 text-f-accent' : 'text-f-muted') + '"' + (n.cur ? ' aria-current="page"' : '') + '>' +
        '<i class="fa-solid ' + n.i + ' text-base" aria-hidden="true"></i><span class="truncate">' + n.s + '</span>' +
        (n.badge ? '<span class="absolute right-2 top-0.5 rounded-full bg-[rgb(var(--bad))] px-1.5 text-[10px] font-bold text-[rgb(var(--on-bad))]">' + n.badge + '</span>' : '') + '</a></li>';
    }).join('') + '<li class="min-w-0 flex-1"><button type="button" id="sheet-open" class="flex w-full flex-col items-center gap-1 rounded-lg px-1 py-2 text-[11px] font-semibold text-f-muted" aria-haspopup="dialog" aria-controls="sheet"><i class="fa-solid fa-bars text-base" aria-hidden="true"></i><span>Menu</span></button></li>');
    function sheetItem(i, t, d, h, red) {
      return '<li><a href="' + h + '" class="flex items-center gap-3.5 rounded-2xl border p-3.5 ' + (red ? 'border-[rgb(var(--bad)/.4)] bg-[rgb(var(--bad)/.08)] text-[rgb(var(--bad))]' : 'border-line bg-soft/50 hover:bg-soft') + '"><span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl border border-line bg-surface"><i class="fa-solid ' + i + ' text-lg" aria-hidden="true"></i></span>' +
        '<span class="min-w-0 flex-1"><span class="block text-sm font-bold">' + t + '</span><span class="block truncate text-xs ' + (red ? 'opacity-80' : 'text-muted') + '">' + d + '</span></span><i class="fa-solid fa-chevron-right text-xs opacity-60" aria-hidden="true"></i></a></li>';
    }
    $('#sheet-list').html(
      sheetItem('fa-bell', 'Jadwal Piket SOS', 'Atur status piket dan nomor darurat', @json(route('guru.bk.sos.index'))) +
      sheetItem('fa-user', 'Profil', 'Ubah email dan nomor WhatsApp', @json(route('profil'))) +
      sheetItem('fa-right-from-bracket', 'Logout', 'Akhiri sesi Guru BK', @json(route('login')), true)
    );

    var ini = $.map(USER.name.replace(/^(Bu|Pak)\s+/, '').split(' ').slice(0, 2), function (w) { return w.charAt(0); }).join('');
    $('#hd-ini, #sh-ini').text(ini); $('#hd-name, #sheet-t').text(USER.name);

    function syncInert() {
      var mobile = !window.matchMedia('(min-width:1024px)').matches;
      $('#sidebar').attr('inert', mobile && $('#sidebar').hasClass('-translate-x-full') ? '' : null);
    }
    function sidebar(open) { $('#sidebar').toggleClass('-translate-x-full', !open); $('#sb-ov').toggleClass('hidden', !open); syncInert(); if (open) $('#sb-close').trigger('focus'); else $('#sb-open').trigger('focus'); }
    function sheet(open) { $('#sheet').toggleClass('translate-y-full', !open).attr('inert', open ? null : ''); $('#sheet-ov').toggleClass('hidden', !open); if (open) $('#sheet-x').trigger('focus'); else $('#sheet-open').trigger('focus'); }
    $('#sb-open').on('click', function () { sidebar(true); }); $('#sb-close, #sb-ov').on('click', function () { sidebar(false); });
    $(document).on('click', '#sheet-open', function () { sheet(true); }); $('#sheet-x, #sheet-ov').on('click', function () { sheet(false); });
    $(document).on('keydown', function (e) { if (e.key === 'Escape') { if (!$('#sheet').hasClass('translate-y-full')) sheet(false); else if (!$('#sidebar').hasClass('-translate-x-full')) sidebar(false); } });
    $(window).on('resize', syncInert); syncInert();

    var now = new Date();
    $('#bulan').text('Bulan ' + now.toLocaleDateString('id-ID', { month: 'long', year: 'numeric' }) + ' · Selamat bekerja, ' + USER.name.split(',')[0]);
    $('#upd').text('Diperbarui ' + pad(now.getHours()) + '.' + pad(now.getMinutes()));

    function renderSos() {
      $('#sos-wrap').toggleClass('hidden', !SOS.length).html($.map(SOS, function (s) {
        var m = Math.max(0, Math.round((Date.now() - s.t) / 60000));
        return '<div class="sos-bar flex flex-wrap items-center gap-3 rounded-2xl p-4" role="alert"><span class="dot-live shrink-0" aria-hidden="true"></span>' +
          '<div class="min-w-0 flex-1"><p class="font-heading font-bold text-[rgb(var(--bad))]">SOS AKTIF</p><p class="text-sm"><b>' + esc(s.nama) + '</b> · ' + esc(s.kelas) + ' · ' + (s.lokasi ? '<i class="fa-solid fa-location-dot mr-1" aria-hidden="true"></i>' + esc(s.lokasi) : 'lokasi belum dipilih') + ' · ' + (m < 1 ? 'baru saja' : m + ' menit lalu') + '</p></div>' +
          '<span class="text-xs text-muted">Hilang otomatis saat siswa menandai aman</span></div>';
      }).join(''));
    }
    renderSos(); setInterval(renderSos, 30000);

    var cards = [
      { l: 'Laporan Baru', n: count(function (r) { return r.st === 'diterima'; }), i: 'fa-inbox', c: 'diterima', d: 'Menunggu ditinjau' },
      { l: 'Sedang Diproses', n: count(function (r) { return r.st === 'ditinjau' || r.st === 'diproses'; }), i: 'fa-gears', c: 'diproses', d: 'Sedang ditangani' },
      { l: 'Kasus Reopen', n: nReopen, i: 'fa-rotate-left', c: 'reopen', d: 'Prioritas: perundungan terulang', bad: true },
      { l: 'Selesai Bulan Ini', n: count(function (r) { return r.st === 'selesai'; }), i: 'fa-circle-check', c: 'selesai', d: 'Kasus tuntas' }
    ];
    $('#stats').html($.map(cards, function (c) {
      return '<a href="#" class="card s-' + c.c + ' block p-6 transition hover:shadow-md' + (c.bad && c.n ? ' card-bad' : '') + '"><div class="flex items-start justify-between gap-3"><div>' +
        '<p class="text-xs font-semibold uppercase tracking-wider text-muted">' + c.l + '</p><p class="count mt-2 font-heading text-4xl font-extrabold" data-n="' + c.n + '" style="color:rgb(var(--c))">' + c.n + '</p><p class="mt-1 text-xs text-muted">' + c.d + '</p></div>' +
        '<span class="tile"><i class="fa-solid ' + c.i + '" aria-hidden="true"></i></span></div></a>';
    }).join(''));
    if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) $('.count').each(function () {
      var $c = $(this), n = +$c.data('n'), t0 = null; $c.text(0);
      (function step(ts) { t0 = t0 || ts; var p = Math.min((ts - t0) / 800, 1); $c.text(Math.round(n * p)); if (p < 1) requestAnimationFrame(step); })(performance.now());
    });

    function badge(s) { return '<span class="bd s-' + s + '"><i class="fa-solid ' + STATUS[s][1] + '" aria-hidden="true"></i>' + STATUS[s][0] + '</span>'; }
    var sorted = R.slice().sort(function (a, b) { return (b.st === 'reopen') - (a.st === 'reopen') || a.d - b.d; });
    $('#tb').html($.map(sorted.slice(0, 6), function (r) {
      return '<tr class="hover:bg-soft/50"><td class="whitespace-nowrap px-5 py-3.5 font-bold">' + esc(r.id) + '</td><td class="whitespace-nowrap px-3 py-3.5 text-muted">' + fmt(ago(r.d)) + '</td><td class="px-3 py-3.5">' + r.kat + '</td>' +
        '<td class="px-3 py-3.5">' + esc(r.korban) + '<span class="block text-xs font-normal text-muted">' + esc(r.kelas) + '</span></td><td class="px-3 py-3.5">' + esc(r.terlapor) + '</td><td class="px-3 py-3.5">' + badge(r.st) + '</td>' +
        '<td class="px-5 py-3.5 text-right"><a href="#" class="btn btn-line" aria-label="Buka ' + esc(r.id) + '">Buka</a></td></tr>';
    }).join(''));

    var re = $.grep(R, function (r) { return r.st === 'reopen'; });
    $('#reopen-list').html(re.length ? $.map(re, function (r) {
      return '<li class="rounded-xl border border-[rgb(var(--bad)/.35)] bg-[rgb(var(--bad)/.08)] p-3.5"><div class="flex items-center justify-between gap-2"><span class="font-heading text-sm font-bold">' + esc(r.id) + '</span><span class="text-xs text-muted">dibuka ' + r.ago + ' hari lalu</span></div>' +
        '<p class="mt-1 text-sm">' + esc(r.korban) + ' · ' + esc(r.kelas) + '</p><p class="text-xs text-muted">' + r.kat + '</p><a href="#" class="mt-2 inline-flex text-xs font-semibold text-[rgb(var(--bad))] hover:underline">Tinjau sekarang <i class="fa-solid fa-arrow-right ml-1 self-center text-[10px]" aria-hidden="true"></i></a></li>';
    }).join('') : '<li class="rounded-xl border border-dashed border-line p-5 text-center text-sm text-muted">Tidak ada kasus reopen.</li>');
    if (!re.length) $('#reopen-card').removeClass('card-bad');

    $('#piket').html(PIKET.aktif
      ? '<span class="bd" style="--c:var(--ok)"><i class="fa-solid fa-circle-check" aria-hidden="true"></i>Piket aktif</span><p class="mt-3 text-sm text-muted">Nomor darurat yang dilihat siswa</p><p class="font-heading text-lg font-bold">' + esc(PIKET.hp) + '</p>'
      : '<span class="bd" style="--c:var(--muted)"><i class="fa-solid fa-circle-minus" aria-hidden="true"></i>Piket nonaktif</span><p class="mt-3 text-sm text-muted">SOS dikirim ke semua Guru BK.</p>');

    var c1 = null, c2 = null;
    function css(v) { return getComputedStyle(document.documentElement).getPropertyValue(v).trim(); }
    function rgb(v, a) { var p = css(v).split(/\s+/).join(','); return a == null ? 'rgb(' + p + ')' : 'rgba(' + p + ',' + a + ')'; }
    var days = $.map([6, 5, 4, 3, 2, 1, 0], function (n) { return ago(n).toLocaleDateString('id-ID', { weekday: 'short' }); });
    function buildCharts() {
      if (typeof Chart === 'undefined') { $('.chart-box').html('<p class="grid h-full place-items-center text-sm text-muted">Grafik tidak dapat dimuat.</p>'); return; }
      if (c1) c1.destroy(); if (c2) c2.destroy();
      Chart.defaults.font.family = "'Inter', sans-serif"; Chart.defaults.color = rgb('--muted');
      c1 = new Chart($('#c-tren')[0], { type: 'bar', data: { labels: days, datasets: [{ label: 'Laporan masuk', data: TREN, backgroundColor: rgb('--primary', .85), borderRadius: 8, maxBarThickness: 44 }] },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { x: { grid: { display: false } }, y: { beginAtZero: true, ticks: { precision: 0, stepSize: 1 }, grid: { color: rgb('--line') } } } } });
      c2 = new Chart($('#c-kat')[0], { type: 'doughnut', data: { labels: $.map(KAT, function (k) { return k[0]; }), datasets: [{ data: $.map(KAT, function (k) { return k[1]; }), backgroundColor: ['#2dd4bf', '#22d3ee', '#fbbf24', '#f87171', '#a78bfa', '#94a3b8'], borderWidth: 0 }] },
        options: { responsive: true, maintainAspectRatio: false, cutout: '62%', plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 8, padding: 12 } } } } });
    }
    buildCharts();
    $('.theme-toggle').on('click', function () { setTimeout(buildCharts, 50); });
  });
  </script>
@endpush
