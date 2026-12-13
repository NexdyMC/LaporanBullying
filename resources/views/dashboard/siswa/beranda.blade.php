@extends('layouts.app')

@section('title', 'Home | LaporBullying')

@section('content')
<div id="app">
  <a href="#konten" class="sr-only focus:not-sr-only focus:fixed focus:left-3 focus:top-3 focus:z-[60] focus:rounded-lg focus:bg-primary focus:px-4 focus:py-2 focus:font-semibold focus:text-on">Lewati ke konten utama</a>

  @include('partials.siswa-navbar')

  <main id="konten" tabindex="-1" class="mx-auto max-w-6xl space-y-8 px-4 py-8 sm:px-6">

    <!-- 1. Pembuka -->
    <section class="hero-grad reveal relative overflow-hidden rounded-3xl border border-line p-6 sm:p-8" aria-labelledby="greet">
      <i class="fa-solid fa-shield-heart pointer-events-none absolute -right-6 -top-8 text-[12rem] opacity-10" aria-hidden="true"></i>
      <div class="relative grid items-end gap-6 lg:grid-cols-[1fr_auto]">
        <div>
          <p class="flex items-center gap-2 text-sm font-medium"><i id="greet-icon" class="fa-solid fa-sun" aria-hidden="true"></i><span id="clock"></span></p>
          <h1 id="greet" class="mt-2 font-heading text-3xl font-bold tracking-tight sm:text-4xl"></h1>
          <p class="mt-2 max-w-xl text-sm text-text/80 sm:text-base">Kelas X RPL 1 - Ruang aman untuk melapor dan memantau perkembangan kasus.</p>
        </div>
        <dl id="stats" class="grid grid-cols-3 gap-3"></dl>
      </div>
    </section>

    <!-- 2. Menu cepat -->
    <section id="menu-cepat" class="reveal grid gap-4 md:grid-cols-3" aria-label="Menu cepat"></section>

    <!-- 3. Riwayat -->
    <section id="riwayat" class="reveal scroll-mt-24" aria-labelledby="t-riwayat">
      <div class="rounded-2xl border border-line bg-surface">
        <div class="flex flex-wrap items-center justify-between gap-3 p-5 sm:p-6">
          <div>
            <h2 id="t-riwayat" class="font-heading text-xl font-semibold"><i class="fa-solid fa-clock-rotate-left mr-2 text-primary" aria-hidden="true"></i>Riwayat Laporan</h2>
            <p class="mt-1 text-sm text-muted">Korban dan terlapor (pelaku) dari laporan yang kamu buat.</p>
          </div>
          <a href="{{ route('siswa.riwayat') }}" class="text-sm font-semibold text-primary hover:underline">Lihat semua <i class="fa-solid fa-arrow-right text-xs" aria-hidden="true"></i></a>
        </div>
        <div id="table-wrap"></div>
      </div>
    </section>

    <!-- 4. Progress bar -->
    <section class="reveal" aria-labelledby="t-progress">
      <div class="rounded-2xl border border-line bg-surface p-5 sm:p-6">
        <h2 id="t-progress" class="font-heading text-xl font-semibold"><i class="fa-solid fa-bars-progress mr-2 text-primary" aria-hidden="true"></i>Progres Laporan Terbaru</h2>
        <div id="progress-wrap" class="mt-5"></div>
      </div>
    </section>

    <!-- 5. Progres hari ini -->
    <section class="reveal" aria-labelledby="t-today">
      <div class="rounded-2xl border border-line bg-surface p-5 sm:p-6">
        <h2 id="t-today" class="font-heading text-xl font-semibold"><i class="fa-solid fa-list-check mr-2 text-primary" aria-hidden="true"></i>Progres Hari Ini</h2>
        <p id="today-date" class="mt-1 text-sm text-muted"></p>
        <div id="today-wrap" class="mt-5"></div>
      </div>
    </section>

    <!-- 6. Artikel -->
    <section class="reveal" aria-labelledby="t-artikel">
      <h2 id="t-artikel" class="font-heading text-xl font-semibold"><i class="fa-solid fa-book-open mr-2 text-primary" aria-hidden="true"></i>Artikel Edukasi</h2>
      <div id="artikel-wrap" class="mt-4 grid gap-4 md:grid-cols-3"></div>
    </section>
  </main>

  @include('partials.siswa-footer')
</div>

<!-- Konfirmasi SOS -->
<div id="sos-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 p-4" role="dialog" aria-modal="true" aria-labelledby="sos-title">
  <div class="w-full max-w-sm rounded-2xl border border-line bg-surface p-6 text-center">
    <span class="ico-bad pulse mx-auto grid h-14 w-14 place-items-center rounded-full text-2xl"><i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i></span>
    <h2 id="sos-title" class="mt-4 font-heading text-lg font-semibold">Kirim sinyal darurat?</h2>
    <p class="mt-2 text-sm leading-relaxed text-muted">Guru BK yang sedang piket akan langsung menerima notifikasi. Gunakan hanya saat situasi mendesak.</p>
    <div class="mt-6 grid grid-cols-2 gap-3">
      <button id="sos-cancel" type="button" class="h-11 rounded-lg border border-line font-heading text-sm font-semibold transition hover:bg-soft">Batal</button>
      <button id="sos-send" type="button" class="btn-bad h-11 rounded-lg font-heading text-sm font-semibold transition hover:brightness-110">Kirim SOS</button>
    </div>
  </div>
</div>

<div id="toast" role="status" aria-live="polite" class="fixed bottom-5 left-1/2 z-[60] hidden max-w-[90vw] -translate-x-1/2 rounded-xl border border-line bg-surface px-4 py-3 text-sm shadow-xl"></div>
@endsection

@push('scripts')
<script>
$(function () {
  function esc(s) { return $('<div>').text(s).html(); }
  function ago(n) { var d = new Date(); d.setDate(d.getDate() - n); return d; }
  function fmt(d) { return d.toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' }); }
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* ================= DATA CONTOH (ganti dengan data server) ================= */
  var USER = { name: @json(auth()->user()->name ?? 'Febri Pratama'), kelas: 'X RPL 1' };
  var STAGES = [
    { k: 'diterima', t: 'Diterima', i: 'fa-inbox' },
    { k: 'ditinjau', t: 'Ditinjau', i: 'fa-magnifying-glass' },
    { k: 'diproses', t: 'Diproses', i: 'fa-gears' },
    { k: 'selesai', t: 'Selesai', i: 'fa-circle-check' }
  ];
  var STAGE_TEXT = [
    'Laporanmu sudah masuk dan menunggu ditinjau.',
    'Guru BK sedang meninjau bukti laporanmu.',
    'Laporanmu sedang ditindaklanjuti oleh sekolah.',
    'Kasus selesai. Beri tahu kami apakah kamu sudah aman.'
  ];
  var STATUS = {
    diterima: ['Diterima', 'fa-inbox'],
    ditinjau: ['Ditinjau', 'fa-magnifying-glass'],
    diproses: ['Diproses', 'fa-gears'],
    selesai: ['Selesai', 'fa-circle-check'],
    ditolak: ['Ditolak', 'fa-ban']
  };
  var reports = [
    { id: 'LB-2026-014', date: ago(1),  korban: USER.name,        terlapor: 'R.A. (X TKJ 2)', kat: 'Verbal', status: 'diproses' },
    { id: 'LB-2026-011', date: ago(7),  korban: 'D.S. (X RPL 2)', terlapor: 'G.P. (X RPL 3)', kat: 'Siber',  status: 'selesai', evaluated: false },
    { id: 'LB-2026-007', date: ago(19), korban: USER.name,        terlapor: 'Tidak diketahui', kat: 'Fisik', status: 'ditolak' }
  ];
  var TODAY = [
    { t: '07:45', i: 'fa-user-pen', x: 'Wali Kelas menambahkan catatan observasi pada LB-2026-014.' },
    { t: '09:30', i: 'fa-magnifying-glass', x: 'Guru BK meninjau bukti dan menyatakan laporan valid.' },
    { t: '10:05', i: 'fa-handshake-angle', x: 'Tindak lanjut dicatat: jadwal konseling.' }
  ];
  var ACTIONS = [
    { i: 'fa-pen-to-square', cls: 'ico-primary', t: 'Buat Laporan', d: 'Laporkan perundungan sebagai korban atau saksi. Identitasmu bisa dirahasiakan.', b: 'Buat Laporan', href: @json(route('siswa.laporan.index')) },
    { i: 'fa-clock-rotate-left', cls: 'ico-primary', t: 'Riwayat', d: 'Lihat semua laporan yang pernah kamu buat dan perkembangannya.', b: 'Lihat Riwayat', href: @json(route('siswa.riwayat')) },
    { i: 'fa-triangle-exclamation', cls: 'ico-bad pulse', t: 'Darurat SOS', d: 'Butuh bantuan sekarang? Hubungi Guru BK yang sedang piket.', b: 'Darurat SOS', href: @json(route('siswa.darurat')) }
  ];
  var ARTICLES = [
    { c: 'cover-1', i: 'fa-magnifying-glass', tag: 'Dasar', t: 'Mengenali 6 Jenis Perundungan', d: 'Fisik, verbal, sosial, siber, pemalakan, dan pelecehan: kenali ciri-cirinya sebelum terlambat.', m: 4 },
    { c: 'cover-2', i: 'fa-eye', tag: 'Saksi', t: 'Jadi Saksi yang Aman dan Berani', d: 'Kamu tidak harus menghadapi pelaku sendirian. Ini cara membantu tanpa membahayakan dirimu.', m: 5 },
    { c: 'cover-3', i: 'fa-heart', tag: 'Korban', t: 'Langkah Pertama Saat Kamu Jadi Korban', d: 'Apa yang harus dilakukan, siapa yang bisa dihubungi, dan mengapa bukti itu penting.', m: 6 }
  ];

  /* ================= NAVBAR INTERACTIONS ================= */
  $('#user-name').text(USER.name);
  $('#user-ini').text($.map(USER.name.split(' ').slice(0, 2), function (w) { return w.charAt(0); }).join(''));

  $('#menu-btn').on('click', function () {
    var open = $('#mobile-panel').toggleClass('hidden').is(':visible');
    $(this).attr({ 'aria-expanded': open, 'aria-label': open ? 'Tutup menu' : 'Buka menu' }).find('i').attr('class', open ? 'fa-solid fa-xmark' : 'fa-solid fa-bars');
  });
  $('#user-btn').on('click', function (e) {
    e.stopPropagation();
    $(this).attr('aria-expanded', $('#user-menu').toggleClass('hidden').is(':visible'));
  });
  $(document).on('click', function () { $('#user-menu').addClass('hidden'); $('#user-btn').attr('aria-expanded', false); });

  /* ================= SAPAAN SESUAI JAM + JAM ================= */
  function tick() {
    var now = new Date(), h = now.getHours(), g, ic;
    if (h >= 5 && h < 12) { g = 'Good morning'; ic = 'fa-sun'; }
    else if (h >= 12 && h < 18) { g = 'Good afternoon'; ic = 'fa-cloud-sun'; }
    else { g = 'Good evening'; ic = 'fa-moon'; }
    $('#greet').text(g + ', ' + USER.name);
    $('#greet-icon').attr('class', 'fa-solid ' + ic);
    $('#clock').text(now.toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' }) + ' · ' +
      now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }).replace(':', '.'));
    $('#today-date').text('Pembaruan laporanmu pada ' + now.toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long' }) + '.');
  }
  tick(); setInterval(tick, 30000);

  /* ================= RENDER ================= */
  function badge(s) { return '<span class="bd bd-' + s + '"><i class="fa-solid ' + STATUS[s][1] + '" aria-hidden="true"></i>' + STATUS[s][0] + '</span>'; }
  function empty(icon, title, text) {
    return '<div class="rounded-xl border border-dashed border-line px-4 py-10 text-center"><i class="fa-solid ' + icon + ' text-3xl text-muted" aria-hidden="true"></i>' +
      '<p class="mt-3 font-heading font-semibold">' + title + '</p><p class="mt-1 text-sm text-muted">' + text + '</p></div>';
  }

  function renderStats() {
    var run = $.grep(reports, function (r) { return r.status !== 'selesai' && r.status !== 'ditolak'; }).length;
    var done = $.grep(reports, function (r) { return r.status === 'selesai'; }).length;
    var items = [['fa-folder-open', 'Total', reports.length], ['fa-gears', 'Berjalan', run], ['fa-circle-check', 'Selesai', done]];
    $('#stats').html($.map(items, function (s) {
      return '<div class="rounded-2xl border border-line/60 bg-bg/50 px-4 py-3 text-center backdrop-blur"><dt class="text-xs font-medium"><i class="fa-solid ' + s[0] + ' mr-1 text-primary" aria-hidden="true"></i>' + s[1] +
        '</dt><dd class="count font-heading text-2xl font-bold" data-n="' + s[2] + '">' + (reduce ? s[2] : 0) + '</dd></div>';
    }).join(''));
    if (!reduce) $('.count').each(function () {
      var $c = $(this), n = +$c.data('n'), t0 = null;
      (function step(ts) { t0 = t0 || ts; var p = Math.min((ts - t0) / 900, 1); $c.text(Math.round(n * p)); if (p < 1) requestAnimationFrame(step); })(performance.now());
    });
  }

  function renderActions() {
    $('#menu-cepat').html($.map(ACTIONS, function (a) {
      var btn = a.sos ? 'btn-bad' : 'bg-primary text-on';
      return '<article class="lift flex min-h-[15rem] flex-col rounded-2xl border border-line bg-surface p-6">' +
        '<span class="' + a.cls + ' grid h-12 w-12 place-items-center rounded-xl text-xl"><i class="fa-solid ' + a.i + '" aria-hidden="true"></i></span>' +
        '<h2 class="mt-4 font-heading text-xl font-semibold">' + a.t + '</h2><p class="mt-1.5 text-sm leading-relaxed text-muted">' + a.d + '</p>' +
        '<div class="mt-auto pt-5 text-right"><a href="' + (a.href || '#') + '"' + (a.sos ? ' data-sos' : '') + ' class="' + btn + ' inline-flex h-10 items-center gap-2 rounded-lg px-4 font-heading text-sm font-semibold transition hover:brightness-110">' +
        a.b + ' <i class="fa-solid fa-arrow-right text-xs" aria-hidden="true"></i></a></div></article>';
    }).join(''));
  }

  function renderTable() {
    if (!reports.length) { $('#table-wrap').html('<div class="px-5 pb-6 sm:px-6">' + empty('fa-folder-open', 'Belum ada laporan', 'Laporan yang kamu buat akan muncul di sini.') + '</div>'); return; }
    var rows = $.map(reports, function (r) {
      return '<tr class="border-t border-line"><td class="whitespace-nowrap px-6 py-3.5 font-medium">' + esc(r.id) + '</td><td class="whitespace-nowrap px-4 py-3.5 text-muted">' + fmt(r.date) + '</td>' +
        '<td class="px-4 py-3.5">' + esc(r.korban) + '</td><td class="px-4 py-3.5">' + esc(r.terlapor) + '</td><td class="px-4 py-3.5">' + esc(r.kat) + '</td><td class="px-6 py-3.5">' + badge(r.status) + '</td></tr>';
    }).join('');
    var cards = $.map(reports, function (r) {
      return '<li class="rounded-xl border border-line p-4"><div class="flex items-center justify-between gap-2"><span class="font-heading font-semibold">' + esc(r.id) + '</span>' + badge(r.status) + '</div>' +
        '<p class="mt-1 text-xs text-muted">' + fmt(r.date) + ' · ' + esc(r.kat) + '</p>' +
        '<dl class="mt-3 grid grid-cols-2 gap-2 text-sm"><div><dt class="text-xs text-muted">Korban</dt><dd>' + esc(r.korban) + '</dd></div><div><dt class="text-xs text-muted">Terlapor</dt><dd>' + esc(r.terlapor) + '</dd></div></dl></li>';
    }).join('');
    $('#table-wrap').html(
      '<div class="hidden overflow-x-auto md:block"><table class="w-full text-left text-sm"><thead class="bg-soft text-xs uppercase tracking-wider text-muted"><tr>' +
      '<th scope="col" class="px-6 py-3">Kode</th><th scope="col" class="px-4 py-3">Tanggal</th><th scope="col" class="px-4 py-3">Korban</th><th scope="col" class="px-4 py-3">Terlapor (pelaku)</th><th scope="col" class="px-4 py-3">Kategori</th><th scope="col" class="px-6 py-3">Status</th>' +
      '</tr></thead><tbody>' + rows + '</tbody></table></div><ul class="space-y-3 px-5 pb-5 md:hidden">' + cards + '</ul>');
  }

  function renderProgress() {
    var act = $.grep(reports, function (r) { return r.status !== 'selesai' && r.status !== 'ditolak'; })[0];
    var pending = $.grep(reports, function (r) { return r.status === 'selesai' && !r.evaluated; })[0];
    var html = '';
    if (!act) html = empty('fa-circle-check', 'Tidak ada laporan yang sedang berjalan', 'Kalau ada kejadian, kamu bisa membuat laporan kapan saja.');
    else {
      var idx = $.map(STAGES, function (s) { return s.k; }).indexOf(act.status), pct = Math.round(idx / 3 * 100);
      var nodes = $.map(STAGES, function (s, i) {
        var st = i < idx ? 'bg-primary text-on' : i === idx ? 'bg-primary text-on ring-4 ring-primary/30' : 'border border-line bg-surface text-muted';
        return '<li class="flex flex-col items-center text-center"><span class="relative z-10 grid h-11 w-11 place-items-center rounded-full ' + st + '"><i class="fa-solid ' + (i < idx ? 'fa-check' : s.i) + '" aria-hidden="true"></i></span>' +
          '<span class="mt-2 text-xs font-semibold sm:text-sm' + (i > idx ? ' text-muted' : '') + '"' + (i === idx ? ' aria-current="step"' : '') + '>' + s.t + '</span></li>';
      }).join('');
      html = '<div class="mb-5 flex flex-wrap items-center justify-between gap-2"><p class="text-sm"><span class="font-heading font-semibold">' + esc(act.id) + '</span> <span class="text-muted">· Perundungan ' + esc(act.kat.toLowerCase()) + '</span></p>' + badge(act.status) + '</div>' +
        '<div class="relative"><div class="absolute left-[12.5%] right-[12.5%] top-[1.3rem] h-1 rounded bg-line" aria-hidden="true"><div class="h-full rounded bg-gradient-to-r from-primary to-[rgb(var(--info))] transition-all duration-1000" style="width:' + (reduce ? pct : 0) + '%" data-w="' + pct + '"></div></div>' +
        '<ol class="grid grid-cols-4">' + nodes + '</ol></div><p class="mt-5 text-center text-sm text-muted">' + STAGE_TEXT[idx] + '</p>';
    }
    if (pending) html += '<div class="alert-ok mt-6 rounded-xl border border-primary/50 bg-primary/10 p-4"><p class="text-sm"><i class="fa-solid fa-shield-heart mr-2 text-primary" aria-hidden="true"></i><span class="font-semibold">' + esc(pending.id) + '</span> sudah selesai. Apakah kamu sekarang merasa aman?</p>' +
      '<div class="mt-3 flex flex-wrap gap-2" data-id="' + esc(pending.id) + '"><button type="button" class="eval h-9 rounded-lg bg-primary px-4 text-sm font-semibold text-on" data-ok="1">Ya, sudah aman</button>' +
      '<button type="button" class="eval h-9 rounded-lg border border-line px-4 text-sm font-semibold hover:bg-soft" data-ok="0">Belum aman / terulang</button></div></div>';
    $('#progress-wrap').html(html);
    if (!reduce) setTimeout(function () { $('#progress-wrap [data-w]').each(function () { this.style.width = $(this).data('w') + '%'; }); }, 200);
  }

  function renderToday() {
    if (!TODAY.length) { $('#today-wrap').html(empty('fa-mug-hot', 'Belum ada pembaruan hari ini', 'Pembaruan dari Wali Kelas atau Guru BK akan muncul di sini.')); return; }
    $('#today-wrap').html('<ol class="space-y-0">' + $.map(TODAY.slice().reverse(), function (a, i) {
      return '<li class="relative flex gap-4 pb-6 last:pb-0">' + (i < TODAY.length - 1 ? '<span class="absolute bottom-0 left-5 top-10 w-px bg-line" aria-hidden="true"></span>' : '') +
        '<span class="ico-primary relative grid h-10 w-10 shrink-0 place-items-center rounded-full text-sm"><i class="fa-solid ' + a.i + '" aria-hidden="true"></i></span>' +
        '<div class="pt-1"><p class="font-heading text-xs font-semibold text-primary">' + a.t.replace(':', '.') + '</p><p class="mt-0.5 text-sm leading-relaxed">' + esc(a.x) + '</p></div></li>';
    }).join('') + '</ol>');
  }

  function renderArticles() {
    $('#artikel-wrap').html($.map(ARTICLES, function (a) {
      return '<article class="lift flex flex-col overflow-hidden rounded-2xl border border-line bg-surface"><div class="' + a.c + ' grid h-36 place-items-center text-white/90"><i class="fa-solid ' + a.i + ' text-5xl" aria-hidden="true"></i></div>' +
        '<div class="flex flex-1 flex-col p-5"><p class="flex items-center gap-2 text-xs"><span class="rounded-full bg-soft px-2.5 py-0.5 font-semibold text-primary">' + a.tag + '</span><span class="text-muted"><i class="fa-regular fa-clock mr-1" aria-hidden="true"></i>' + a.m + ' menit baca</span></p>' +
        '<h3 class="mt-3 font-heading text-lg font-semibold leading-snug">' + a.t + '</h3><p class="mt-2 text-sm leading-relaxed text-muted">' + a.d + '</p>' +
        '<a href="#" class="mt-auto pt-4 text-sm font-semibold text-primary hover:underline">Baca selengkapnya <i class="fa-solid fa-arrow-right text-xs" aria-hidden="true"></i></a></div></article>';
    }).join(''));
  }

  function renderAll() { renderStats(); renderActions(); renderTable(); renderProgress(); renderToday(); renderArticles(); }
  renderAll();

  $(document).on('click', '.eval', function () {
    var id = $(this).closest('[data-id]').data('id'), ok = $(this).data('ok') === 1;
    $.each(reports, function (_, r) { if (r.id === id) { if (ok) r.evaluated = true; else { r.status = 'diproses'; } } });
    renderAll();
    toast(ok ? 'Terima kasih. Kasus diarsipkan.' : 'Kasus dibuka kembali (Reopen) dan dikirim ke Guru BK.');
  });

  var tt;
  function toast(msg) { $('#toast').text(msg).removeClass('hidden'); clearTimeout(tt); tt = setTimeout(function () { $('#toast').addClass('hidden'); }, 4000); }
  var $opener = null;
  function openSos(el) { $opener = el; $('#app').attr('inert', ''); $('#sos-modal').removeClass('hidden').addClass('flex'); $('#sos-cancel').trigger('focus'); }
  function closeSos() { $('#sos-modal').addClass('hidden').removeClass('flex'); $('#app').removeAttr('inert'); if ($opener) $opener.trigger('focus'); }
  $(document).on('click', '[data-sos]', function (e) { e.preventDefault(); openSos($(this)); });
  $('#sos-cancel').on('click', closeSos);
  $('#sos-modal').on('click', function (e) { if (e.target === this) closeSos(); });
  $('#sos-send').on('click', function () { closeSos(); toast('Sinyal SOS terkirim ke Guru BK piket (demo).'); });
  $(document).on('keydown', function (e) { if (e.key === 'Escape') { if (!$('#sos-modal').hasClass('hidden')) closeSos(); $('#user-menu').addClass('hidden'); } });

  if ('IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (es) { $.each(es, function (_, e) { if (e.isIntersecting) { $(e.target).addClass('in'); io.unobserve(e.target); } }); }, { threshold: .08 });
    $('.reveal').each(function () { io.observe(this); });
  } else { $('.reveal').addClass('in'); }
});
</script>
@endpush
