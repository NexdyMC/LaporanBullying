@extends('layouts.staff', ['pageTitle' => 'Dashboard', 'roleLabel' => 'Guru BK'])

@section('title', 'Dashboard Guru BK | LaporBullying')

@section('staff_content')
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
      return '<a href="{{ route('guru.bk.laporan.index') }}" class="card s-' + c.c + ' block p-6 transition hover:shadow-md' + (c.bad && c.n ? ' card-bad' : '') + '"><div class="flex items-start justify-between gap-3"><div>' +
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
        '<td class="px-5 py-3.5 text-right"><a href="{{ route('guru.bk.laporan.index') }}" class="btn btn-line" aria-label="Buka ' + esc(r.id) + '">Buka</a></td></tr>';
    }).join(''));

    var re = $.grep(R, function (r) { return r.st === 'reopen'; });
    $('#reopen-list').html(re.length ? $.map(re, function (r) {
      return '<li class="rounded-xl border border-[rgb(var(--bad)/.35)] bg-[rgb(var(--bad)/.08)] p-3.5"><div class="flex items-center justify-between gap-2"><span class="font-heading text-sm font-bold">' + esc(r.id) + '</span><span class="text-xs text-muted">dibuka ' + r.ago + ' hari lalu</span></div>' +
        '<p class="mt-1 text-sm">' + esc(r.korban) + ' · ' + esc(r.kelas) + '</p><p class="text-xs text-muted">' + r.kat + '</p><a href="{{ route('guru.bk.reopen.index') }}" class="mt-2 inline-flex text-xs font-semibold text-[rgb(var(--bad))] hover:underline">Tinjau sekarang <i class="fa-solid fa-arrow-right ml-1 self-center text-[10px]" aria-hidden="true"></i></a></li>';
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
