@extends('layouts.app')

@section('title', 'Riwayat Laporan | LaporBullying')

@section('content')
<div id="app">
  <a href="#konten" class="sr-only focus:not-sr-only focus:fixed focus:left-3 focus:top-3 focus:z-[70] focus:rounded-lg focus:bg-primary focus:px-4 focus:py-2 focus:font-semibold focus:text-on">Lewati ke konten utama</a>

  @include('partials.siswa-navbar')

  <main id="konten" tabindex="-1" class="mx-auto max-w-3xl space-y-5 px-4 py-8 sm:px-6">
    @if (session('success'))
      <div class="rounded-xl border border-primary/50 bg-primary/10 p-4 text-sm font-medium text-primary">
        <i class="fa-solid fa-circle-check mr-2" aria-hidden="true"></i>{{ session('success') }}
      </div>
    @endif

    <section class="flex flex-wrap items-end justify-between gap-4" aria-labelledby="judul">
      <div>
        <h1 id="judul" class="font-heading text-3xl font-bold tracking-tight"><i class="fa-solid fa-clock-rotate-left mr-2 text-primary" aria-hidden="true"></i>Riwayat Laporan</h1>
        <p class="mt-1.5 text-sm text-muted sm:text-base">Ikuti perjalanan setiap laporanmu, dari dikirim sampai selesai.</p>
      </div>
      <a href="{{ route('siswa.laporan.index') }}" class="inline-flex h-10 items-center gap-2 rounded-lg bg-primary px-4 font-heading text-sm font-semibold text-on transition hover:brightness-110"><i class="fa-solid fa-pen-to-square" aria-hidden="true"></i>Buat Laporan</a>
    </section>

    <section class="space-y-3" aria-label="Saring laporan">
      <div id="chips" class="flex flex-wrap gap-2"></div>
      <div class="relative">
        <label for="f-q" class="sr-only">Cari laporan</label>
        <i class="fa-solid fa-magnifying-glass pointer-events-none absolute left-3 top-3.5 text-sm text-muted" aria-hidden="true"></i>
        <input id="f-q" type="search" placeholder="Cari kode, nama, atau kategori" class="fld pl-9" autocomplete="off" />
      </div>
    </section>

    <section id="tree" class="space-y-4" aria-live="polite"></section>
  </main>

  @include('partials.siswa-footer')
</div>

<div id="sos-modal" class="fixed inset-0 z-[60] hidden items-center justify-center bg-black/60 p-4" role="dialog" aria-modal="true" aria-labelledby="sos-title">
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
<div id="toast" role="status" aria-live="polite" class="fixed bottom-5 left-1/2 z-[80] hidden max-w-[90vw] -translate-x-1/2 rounded-xl border border-line bg-surface px-4 py-3 text-sm shadow-xl"></div>
@endsection

@push('scripts')
<script>
$(function () {
  function esc(s) { return $('<div>').text(s == null ? '' : s).html(); }
  function ago(n) { var d = new Date(); d.setDate(d.getDate() - n); return d; }
  function at(n, hm) { var d = ago(n), p = hm.split(':'); d.setHours(+p[0], +p[1], 0, 0); return d; }
  function pad(n) { return ('0' + n).slice(-2); }
  function fmt(d) { return d.toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' }); }
  function fmtS(d) { return d.toLocaleDateString('id-ID', { day: 'numeric', month: 'short' }); }
  function hm(d) { return pad(d.getHours()) + '.' + pad(d.getMinutes()); }

  var USER = { name: @json(auth()->user()->name ?? 'Febri Pratama') };
  var STATUS = { diterima: ['Diterima', 'fa-inbox'], ditinjau: ['Ditinjau', 'fa-magnifying-glass'], diproses: ['Diproses', 'fa-gears'], selesai: ['Selesai', 'fa-circle-check'], ditolak: ['Ditolak', 'fa-ban'] };
  var PROC = $.extend({}, STATUS, { dinilai: ['Dinilai', 'fa-shield-heart'], reopen: ['Dibuka kembali', 'fa-rotate-left'], tunggu: ['Menunggu kamu', 'fa-hourglass-half'] });
  var BUKTI_I = { foto: 'fa-image', video: 'fa-video', audio: 'fa-music', dok: 'fa-file-lines' };
  var WHO_C = { 'Siswa': 'text-primary', 'Guru BK': 'text-[rgb(var(--info))]', 'Sistem': 'text-muted' };
  function E(d, t, step, who, msg, show) { return { t: at(d, t), step: step, who: who, msg: msg, show: show !== false }; }
  var reports = [
    { id: 'LB-2026-014', date: ago(1), lokasi: 'Ruang kelas', kat: 'Verbal', peran: 'Korban', korban: USER.name, terlapor: 'R.A. (X TKJ 2)', status: 'diproses', tindak: ['Konseling'],
      kron: 'Beberapa kali diejek di depan teman sekelas saat jam istirahat.', bukti: [['foto', 'tangkapan-layar.jpg'], ['video', 'rekaman-1.mp4']],
      log: [E(1, '08:10', 'diterima', 'Siswa', 'Laporan dibuat dan diterima sistem.'), E(1, '09:00', 'ditinjau', 'Wali Kelas', 'Catatan observasi ditambahkan.', false), E(1, '10:30', 'ditinjau', 'Guru BK', 'Bukti ditinjau dan dinyatakan valid.'), E(0, '10:05', 'diproses', 'Guru BK', 'Status diubah menjadi Diproses.')] },
    { id: 'LB-2026-002', date: ago(0), lokasi: 'Kelas', kat: 'Verbal', peran: 'Korban', korban: USER.name, terlapor: 'Y.K. (X RPL 3)', status: 'diterima', tindak: [],
      kron: 'Dihina dengan kata-kata kasar.', bukti: [['video', 'rekaman-2.mp4']],
      log: [E(0, '06:55', 'diterima', 'Siswa', 'Laporan dibuat dan diterima sistem.')] },
    { id: 'LB-2026-003', date: ago(3), lokasi: 'Gerbang sekolah', kat: 'Pemalakan', peran: 'Saksi', korban: 'M.R. (X TKJ 1)', terlapor: 'T.S. (XI RPL 2)', status: 'ditinjau', tindak: [],
      kron: 'Melihat teman diminta uang secara paksa.', bukti: [['video', 'video-gerbang.mp4']],
      log: [E(3, '15:30', 'diterima', 'Siswa', 'Laporan dibuat dan diterima sistem.'), E(2, '08:20', 'ditinjau', 'Guru BK', 'Laporan sedang ditinjau.')] },
    { id: 'LB-2026-011', date: ago(7), lokasi: 'Grup chat kelas', kat: 'Siber', peran: 'Saksi', korban: 'D.S. (X RPL 2)', terlapor: 'G.P. (X RPL 3)', status: 'selesai', evaluated: false, tindak: ['Mediasi', 'Pembinaan'],
      kron: 'Melihat teman diejek dan disebarkan fotonya di grup chat.', bukti: [['foto', 'screenshot-grup.png']],
      log: [E(7, '13:20', 'diterima', 'Siswa', 'Laporan dibuat dan diterima sistem.'), E(6, '08:00', 'ditinjau', 'Guru BK', 'Laporan ditinjau.'), E(5, '09:15', 'diproses', 'Guru BK', 'Status diubah menjadi Diproses.'), E(2, '14:00', 'selesai', 'Guru BK', 'Kasus dinyatakan selesai.')] },
    { id: 'LB-2026-007', date: ago(19), lokasi: 'Lapangan', kat: 'Fisik', peran: 'Korban', korban: USER.name, terlapor: 'Tidak diketahui', status: 'ditolak', tindak: [],
      alasan: 'Bukti belum cukup menunjukkan kejadian. Kamu bisa membuat laporan baru dengan bukti tambahan.',
      kron: 'Didorong saat berbaris.', bukti: [['dok', 'catatan.pdf']],
      log: [E(19, '07:40', 'diterima', 'Siswa', 'Laporan dibuat dan diterima sistem.'), E(18, '10:00', 'ditolak', 'Guru BK', 'Laporan ditolak.')] },
    { id: 'LB-2026-005', date: ago(30), lokasi: 'Kantin', kat: 'Sosial', peran: 'Korban', korban: USER.name, terlapor: 'A.F. (X RPL 1)', status: 'selesai', evaluated: true, tindak: ['Panggilan orang tua'],
      kron: 'Dikucilkan dan tidak diajak dalam kelompok.', bukti: [['foto', 'bukti.jpg']],
      log: [E(30, '12:10', 'diterima', 'Siswa', 'Laporan dibuat dan diterima sistem.'), E(28, '09:00', 'diproses', 'Guru BK', 'Status diubah menjadi Diproses.'), E(20, '11:00', 'selesai', 'Guru BK', 'Kasus dinyatakan selesai.'), E(19, '08:30', 'dinilai', 'Siswa', 'Dinilai sudah aman. Kasus diarsipkan.')] },
    { id: 'LB-2025-041', date: ago(45), lokasi: 'Media sosial', kat: 'Siber', peran: 'Korban', korban: USER.name, terlapor: 'Akun anonim', status: 'selesai', evaluated: true, tindak: ['Pembinaan'],
      kron: 'Menerima pesan ancaman dari akun tanpa nama.', bukti: [['foto', 'pesan.png']],
      log: [E(45, '19:00', 'diterima', 'Siswa', 'Laporan dibuat dan diterima sistem.'), E(40, '10:00', 'diproses', 'Guru BK', 'Status diubah menjadi Diproses.'), E(36, '13:00', 'selesai', 'Guru BK', 'Kasus dinyatakan selesai.'), E(35, '08:00', 'dinilai', 'Siswa', 'Dinilai sudah aman. Kasus diarsipkan.')] },
    { id: 'LB-2025-036', date: ago(60), lokasi: 'Ruang kelas', kat: 'Fisik', peran: 'Saksi', korban: 'B.N. (X RPL 2)', terlapor: 'H.D. (X RPL 2)', status: 'ditolak', tindak: [], alasan: 'Laporan sama dengan kasus yang sudah ditangani sebelumnya.',
      kron: 'Melihat temannya dipukul.', bukti: [['foto', 'foto.jpg']],
      log: [E(60, '10:10', 'diterima', 'Siswa', 'Laporan dibuat dan diterima sistem.'), E(58, '09:00', 'ditolak', 'Guru BK', 'Laporan ditolak.')] }
  ];

  $('#user-name').text(USER.name);
  $('#user-ini').text($.map(USER.name.split(' ').slice(0, 2), function (w) { return w.charAt(0); }).join(''));
  $('#menu-btn').on('click', function () {
    var open = $('#mobile-panel').toggleClass('hidden').is(':visible');
    $(this).attr({ 'aria-expanded': open, 'aria-label': open ? 'Tutup menu' : 'Buka menu' }).find('i').attr('class', open ? 'fa-solid fa-xmark' : 'fa-solid fa-bars');
  });
  $('#user-btn').on('click', function (e) { e.stopPropagation(); $(this).attr('aria-expanded', $('#user-menu').toggleClass('hidden').is(':visible')); });
  $(document).on('click', function () { $('#user-menu').addClass('hidden'); $('#user-btn').attr('aria-expanded', false); });

  var S = { status: 'semua', q: '', shown: 5 }, OPEN = {};
  var laporanUrl = @json(route('siswa.laporan.index'));
  function find(id) { return $.grep(reports, function (r) { return r.id === id; })[0]; }
  function badge(s) { return '<span class="bd s-' + s + '"><i class="fa-solid ' + STATUS[s][1] + '" aria-hidden="true"></i>' + STATUS[s][0] + '</span>'; }
  function chip(t) { return '<li class="rounded-full bg-bg/60 px-2.5 py-1 text-xs font-medium"><i class="fa-solid fa-handshake-angle mr-1.5 text-primary" aria-hidden="true"></i>' + esc(t) + '</li>'; }

  function filtered() {
    var q = S.q.toLowerCase();
    return $.grep(reports, function (r) {
      if (S.status !== 'semua' && r.status !== S.status) return false;
      return !q || (r.id + ' ' + r.korban + ' ' + r.terlapor + ' ' + r.kat).toLowerCase().indexOf(q) > -1;
    }).sort(function (a, b) { return b.date - a.date; });
  }

  function rowHtml(row, last) {
    var p = PROC[row.step], own = row.who === 'Siswa';
    var bubble = '<div class="rounded-2xl rounded-tl-sm border p-3.5 ' + (own ? 'border-primary/30 bg-primary/10' : 'border-line bg-soft/50') + '">' +
      '<p class="text-xs font-semibold ' + (WHO_C[row.who] || 'text-muted') + '">' + esc(row.who) + '</p>' +
      '<p class="mt-1 text-sm leading-relaxed">' + esc(row.msg) + '</p>' + (row.extra || '') +
      '<p class="mt-1.5 text-right text-[11px] text-muted">' + (row.t ? hm(row.t) : '') + '</p></div>' + (row.actions || '');
    return '<li class="grid grid-cols-[2.25rem_1fr] gap-x-3 md:grid-cols-[7.5rem_2.25rem_1fr]">' +
      '<div class="hidden pt-1.5 text-right md:block"><p class="text-xs font-semibold s-' + row.step + '" style="color:rgb(var(--c))">' + p[0] + '</p><p class="text-[11px] text-muted">' + (row.t ? fmtS(row.t) : '') + '</p></div>' +
      '<div class="relative flex justify-center">' + (last ? '' : '<span class="absolute bottom-0 top-9 w-px bg-line" aria-hidden="true"></span>') +
      '<span class="nd nd-' + row.step + ' s-' + row.step + ' relative z-10 grid h-9 w-9 place-items-center rounded-full text-sm"><i class="fa-solid ' + p[1] + '" aria-hidden="true"></i></span></div>' +
      '<div class="pb-4"><p class="mb-1 text-xs font-semibold md:hidden s-' + row.step + '" style="color:rgb(var(--c))">' + p[0] + (row.t ? ' <span class="font-normal text-muted">· ' + fmtS(row.t) + '</span>' : '') + '</p>' + bubble + '</div></li>';
  }

  function groupHtml(r) {
    var open = !!OPEN[r.id];
    var logs = $.grep(r.log, function (l) { return l.show; }).sort(function (a, b) { return a.t - b.t; });
    var rows = $.map(logs, function (l, i) {
      var extra = '';
      if (l.step === 'diterima' && i === 0) extra = '<p class="mt-2 text-sm leading-relaxed text-muted">' + esc(r.kron) + '</p><ul class="mt-2 flex flex-wrap gap-1.5">' + $.map(r.bukti, function (b) { return '<li class="rounded-lg bg-bg/60 px-2.5 py-1 text-xs"><i class="fa-solid ' + BUKTI_I[b[0]] + ' mr-1.5 text-primary" aria-hidden="true"></i>' + esc(b[1]) + '</li>'; }).join('') + '</ul>';
      if (l.step === 'diproses' && r.tindak.length) extra = '<ul class="mt-2 flex flex-wrap gap-1.5" aria-label="Tindak lanjut">' + $.map(r.tindak, chip).join('') + '</ul>';
      if (l.step === 'ditolak' && r.alasan) extra = '<div class="box-bad mt-2 rounded-lg p-2.5 text-sm"><span class="font-semibold">Alasan:</span> ' + esc(r.alasan) + '</div>';
      return { step: l.step, who: l.who, msg: l.msg, t: l.t, extra: extra };
    });
    if (r.status === 'selesai' && !r.evaluated) rows.push({ step: 'tunggu', who: 'Sistem', msg: 'Kasus ini sudah selesai. Apakah kamu sekarang merasa aman?',
      actions: '<div class="mt-2 flex flex-wrap gap-2" data-id="' + r.id + '"><button type="button" class="eval h-9 rounded-lg bg-primary px-4 text-sm font-semibold text-on" data-ok="1">Ya, sudah aman</button><button type="button" class="eval h-9 rounded-lg border border-line px-4 text-sm font-semibold hover:bg-soft" data-ok="0">Belum aman / terulang</button></div>' });
    var foot = '';
    if (r.status === 'selesai' && r.evaluated) foot = '<button type="button" class="eval inline-flex h-9 items-center gap-2 rounded-lg border border-line px-3 text-sm font-semibold hover:bg-soft" data-id="' + r.id + '" data-ok="0"><i class="fa-solid fa-rotate-left" aria-hidden="true"></i>Perundungan terulang? Buka kembali kasus</button>';
    if (r.status === 'ditolak') foot = '<a href="' + laporanUrl + '" class="inline-flex h-9 items-center gap-2 rounded-lg bg-primary px-3 text-sm font-semibold text-on"><i class="fa-solid fa-pen-to-square" aria-hidden="true"></i>Buat laporan baru</a>';

    return '<article class="rounded-2xl border border-line bg-surface">' +
      '<button type="button" class="grp flex w-full items-start gap-3 p-4 text-left sm:p-5" data-id="' + r.id + '" aria-expanded="' + open + '" aria-controls="g-' + r.id + '">' +
      '<span class="nd s-' + r.status + ' grid h-10 w-10 shrink-0 place-items-center rounded-xl text-base"><i class="fa-solid ' + STATUS[r.status][1] + '" aria-hidden="true"></i></span>' +
      '<span class="min-w-0 flex-1"><span class="flex flex-wrap items-center gap-2"><span class="font-heading font-semibold">' + esc(r.id) + '</span>' + badge(r.status) + '</span>' +
      '<span class="mt-1 block text-sm text-muted">' + r.kat + ' · Sebagai ' + r.peran + ' · ' + fmt(r.date) + '</span>' +
      '<span class="mt-0.5 block text-sm">Korban: ' + esc(r.korban) + ' <span class="text-muted">·</span> Terlapor: ' + esc(r.terlapor) + '</span></span>' +
      '<i class="fa-solid fa-chevron-down chev mt-1 text-sm text-muted" aria-hidden="true"></i></button>' +
      '<div id="g-' + r.id + '" class="' + (open ? '' : 'hidden ') + 'border-t border-line px-4 pt-5 sm:px-5"><ol>' + $.map(rows, function (row, i) { return rowHtml(row, i === rows.length - 1); }).join('') + '</ol>' +
      (foot ? '<div class="border-t border-line py-3">' + foot + '</div>' : '') + '</div></article>';
  }

  function renderChips() {
    var keys = ['semua', 'diterima', 'ditinjau', 'diproses', 'selesai', 'ditolak'];
    $('#chips').html($.map(keys, function (k) {
      var n = k === 'semua' ? reports.length : $.grep(reports, function (r) { return r.status === k; }).length, on = S.status === k;
      return '<button type="button" class="chipf inline-flex h-8 items-center gap-1.5 rounded-full border px-3 text-xs font-semibold transition ' + (on ? 'border-primary bg-primary text-on' : 'border-line bg-surface hover:border-primary') + '" data-st="' + k + '" aria-pressed="' + on + '">' +
        (k === 'semua' ? 'Semua' : STATUS[k][0]) + '<span class="' + (on ? 'opacity-80' : 'text-muted') + '">' + n + '</span></button>';
    }).join(''));
  }
  function renderTree() {
    var all = filtered(), list = all.slice(0, S.shown);
    if (!reports.length) { $('#tree').html('<div class="rounded-2xl border border-dashed border-line px-4 py-14 text-center"><i class="fa-solid fa-folder-open text-4xl text-muted" aria-hidden="true"></i><p class="mt-3 font-heading font-semibold">Belum ada laporan</p><p class="mt-1 text-sm text-muted">Laporan yang kamu buat akan muncul di sini.</p></div>'); return; }
    if (!all.length) { $('#tree').html('<div class="rounded-2xl border border-dashed border-line px-4 py-14 text-center"><i class="fa-solid fa-magnifying-glass text-4xl text-muted" aria-hidden="true"></i><p class="mt-3 font-heading font-semibold">Tidak ada laporan yang cocok</p><button type="button" id="reset" class="mt-3 h-9 rounded-lg border border-line px-4 text-sm font-semibold hover:bg-soft">Reset filter</button></div>'); return; }
    $('#tree').html($.map(list, groupHtml).join('') + (all.length > S.shown ? '<div class="text-center"><button type="button" id="more" class="h-10 rounded-lg border border-line px-5 text-sm font-semibold hover:bg-soft">Tampilkan lebih banyak (' + (all.length - S.shown) + ')</button></div>' : ''));
  }
  function refresh() { renderChips(); renderTree(); }
  var first = filtered()[0]; if (first) OPEN[first.id] = true;
  refresh();

  $('#chips').on('click', '.chipf', function () { S.status = $(this).data('st'); S.shown = 5; refresh(); });
  $('#f-q').on('input', function () { S.q = $.trim(this.value); S.shown = 5; renderTree(); });
  $('#tree').on('click', '.grp', function () { var id = $(this).data('id'); OPEN[id] = !OPEN[id]; renderTree(); $('.grp[data-id="' + id + '"]').trigger('focus'); });
  $('#tree').on('click', '#more', function () { S.shown += 5; renderTree(); });
  $('#tree').on('click', '#reset', function () { S = { status: 'semua', q: '', shown: 5 }; $('#f-q').val(''); refresh(); });

  $('#tree').on('click', '.eval', function () {
    var id = $(this).data('id') || $(this).closest('[data-id]').data('id'), r = find(id), ok = $(this).data('ok') === 1, now = new Date();
    if (ok) { r.evaluated = true; r.log.push({ t: now, step: 'dinilai', who: 'Siswa', msg: 'Dinilai sudah aman. Kasus diarsipkan.', show: true }); }
    else {
      r.status = 'diproses'; r.evaluated = false; OPEN[id] = true;
      r.log.push({ t: now, step: 'reopen', who: 'Siswa', msg: 'Kasus dibuka kembali (Reopen).', show: true }, { t: new Date(now.getTime() + 1000), step: 'diproses', who: 'Sistem', msg: 'Diteruskan ke Guru BK untuk ditindaklanjuti.', show: true });
    }
    refresh();
    toast(ok ? 'Terima kasih. Kasus diarsipkan.' : 'Kasus dibuka kembali dan dikirim ke Guru BK.');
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
});
</script>
@endpush
