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
    @if (session('error'))
      <div class="rounded-xl border p-4 text-sm font-medium" style="border-color: rgb(var(--bad)); color: rgb(var(--bad)); background: rgb(var(--bad) / .10);">
        <i class="fa-solid fa-circle-exclamation mr-2" aria-hidden="true"></i>{{ session('error') }}
      </div>
    @endif

    <section class="flex flex-wrap items-end justify-between gap-4" aria-labelledby="judul">
      <div>
        <h1 id="judul" class="font-heading text-3xl font-bold tracking-tight"><i class="fa-solid fa-clock-rotate-left mr-2 text-primary" aria-hidden="true"></i>Riwayat Laporan</h1>
        <p class="mt-1.5 text-sm text-muted sm:text-base">Ikuti perjalanan setiap laporanmu, dari dikirim sampai selesai.</p>
      </div>
      <a href="{{ route('siswa.laporan.create') }}" class="inline-flex h-10 items-center gap-2 rounded-lg bg-primary px-4 font-heading text-sm font-semibold text-on transition hover:brightness-110"><i class="fa-solid fa-pen-to-square" aria-hidden="true"></i>Buat Laporan</a>
    </section>

    <section class="space-y-3" aria-label="Saring laporan">
      <div id="chips" class="flex flex-wrap gap-2"></div>
      <div class="relative">
        <label for="f-q" class="sr-only">Cari laporan</label>
        <i class="fa-solid fa-magnifying-glass pointer-events-none absolute left-3 top-3.5 text-sm text-muted" aria-hidden="true"></i>
        <input id="f-q" type="search" placeholder="Cari kode, nama, atau kategori" class="fld !pl-9" autocomplete="off" />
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
<div id="del-modal" class="fixed inset-0 z-[60] hidden items-center justify-center bg-black/60 p-4" role="dialog" aria-modal="true" aria-labelledby="del-title">
  <div class="w-full max-w-sm rounded-2xl border border-line bg-surface p-6 text-center">
    <span class="ico-bad mx-auto grid h-14 w-14 place-items-center rounded-full text-2xl"><i class="fa-solid fa-trash-can" aria-hidden="true"></i></span>
    <h2 id="del-title" class="mt-4 font-heading text-lg font-semibold">Hapus laporan?</h2>
    <p class="mt-2 text-sm leading-relaxed text-muted">Laporan <strong id="del-code" class="text-text"></strong> beserta lampiran buktinya akan dihapus permanen dan tidak dapat dikembalikan.</p>
    <div class="mt-6 grid grid-cols-2 gap-3">
      <button id="del-cancel" type="button" class="h-11 rounded-lg border border-line font-heading text-sm font-semibold transition hover:bg-soft">Batal</button>
      <button id="del-confirm" type="button" class="btn-bad h-11 rounded-lg font-heading text-sm font-semibold transition hover:brightness-110">Ya, Hapus</button>
    </div>
  </div>
</div>

<div id="edit-modal" class="fixed inset-0 z-[60] hidden items-center justify-center bg-black/60 p-4" role="dialog" aria-modal="true" aria-labelledby="edit-title">
  <div class="w-full max-w-lg rounded-2xl border border-line bg-surface p-6">
    <div class="flex items-center justify-between gap-3">
      <div>
        <h2 id="edit-title" class="font-heading text-lg font-semibold">Edit Laporan</h2>
        <p class="text-xs text-muted">Kode: <span id="edit-code" class="font-semibold text-text"></span></p>
      </div>
      <button id="edit-close" type="button" class="grid h-9 w-9 place-items-center rounded-lg border border-line text-muted transition hover:bg-soft hover:text-text" aria-label="Tutup form edit"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button>
    </div>

    <form id="edit-form" class="mt-4 space-y-4">
      <div class="grid gap-3 sm:grid-cols-2">
        <div>
          <label for="edit-tgl" class="mb-1 block text-xs font-semibold text-muted">Tanggal Kejadian</label>
          <input id="edit-tgl" type="date" class="fld" required />
        </div>
        <div>
          <label for="edit-lokasi" class="mb-1 block text-xs font-semibold text-muted">Lokasi Kejadian</label>
          <input id="edit-lokasi" type="text" class="fld" maxlength="255" placeholder="Contoh: Kantin sekolah" required />
        </div>
      </div>

      <div>
        <span class="mb-1.5 block text-xs font-semibold text-muted">Kategori Perundungan</span>
        <div id="edit-kat-list" class="flex flex-wrap gap-2"></div>
      </div>

      <div>
        <label for="edit-kron" class="mb-1 block text-xs font-semibold text-muted">Kronologi Kejadian</label>
        <textarea id="edit-kron" rows="4" minlength="10" class="fld resize-y" placeholder="Ceritakan kejadiannya..." required></textarea>
      </div>

      <p id="edit-err" class="hidden rounded-lg border border-bad/40 bg-bad/10 px-3 py-2 text-xs text-bad"></p>

      <div class="flex items-center justify-end gap-2.5 pt-1">
        <button id="edit-cancel" type="button" class="h-10 rounded-lg border border-line px-4 font-heading text-sm font-semibold transition hover:bg-soft">Batal</button>
        <button id="edit-save" type="submit" class="inline-flex h-10 items-center gap-2 rounded-lg bg-primary px-4 font-heading text-sm font-semibold text-on transition hover:brightness-110"><i class="fa-solid fa-floppy-disk" aria-hidden="true"></i>Simpan Perubahan</button>
      </div>
    </form>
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

  var USER = { name: @json(auth()->user()->name ?? 'Siswa') };
  var CSRF = @json(csrf_token());
  var KATEGORI = @json($kategoriList);
  var STATUS = { diterima: ['Diterima', 'fa-inbox'], ditinjau: ['Ditinjau', 'fa-magnifying-glass'], diverifikasi: ['Diverifikasi', 'fa-magnifying-glass'], diproses: ['Diproses', 'fa-gears'], selesai: ['Selesai', 'fa-circle-check'], ditolak: ['Ditolak', 'fa-ban'] };
  var PROC = $.extend({}, STATUS, { dinilai: ['Dinilai', 'fa-shield-heart'], reopen: ['Dibuka kembali', 'fa-rotate-left'], tunggu: ['Menunggu kamu', 'fa-hourglass-half'] });
  var BUKTI_I = { foto: 'fa-image', video: 'fa-video', audio: 'fa-music', dok: 'fa-file-lines' };
  var WHO_C = { 'Siswa': 'text-primary', 'Guru BK': 'text-[rgb(var(--info))]', 'Sistem': 'text-muted' };

  var reports = $.map(@json($reports), function (r) {
    r.date = r.date ? new Date(r.date) : new Date();
    if (r.status === 'diverifikasi') r.status = 'ditinjau';
    r.log = $.map(r.log || [], function (l) {
      l.t = l.t ? new Date(l.t) : new Date();
      if (l.step === 'diverifikasi') l.step = 'ditinjau';
      return l;
    });
    return r;
  });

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
    var metaRow = (row.t || row.bubbleActions)
      ? '<div class="mt-2.5 flex flex-wrap items-center justify-between gap-2">' +
        '<span class="text-[11px] text-muted">' + (row.t ? hm(row.t) : '') + '</span>' +
        (row.bubbleActions || '') +
        '</div>'
      : '';
    var bubble = '<div class="rounded-2xl rounded-tl-sm border p-3.5 ' + (own ? 'border-primary/30 bg-primary/10' : 'border-line bg-soft/50') + '">' +
      '<p class="text-xs font-semibold ' + (WHO_C[row.who] || 'text-muted') + '">' + esc(row.who) + '</p>' +
      '<p class="mt-1 text-sm leading-relaxed">' + esc(row.msg) + '</p>' + (row.extra || '') +
      metaRow + '</div>' + (row.actions || '');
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
      if (l.step === 'diterima' && i === 0) extra = '<p class="mt-2 text-sm leading-relaxed text-muted">' + esc(r.kron) + '</p><ul class="mt-2 flex flex-wrap gap-1.5">' + $.map(r.bukti, function (b) { return '<li class="inline-flex max-w-full items-center rounded-lg bg-bg/60 px-2.5 py-1 text-xs" title="' + esc(b[1]) + '"><i class="fa-solid ' + BUKTI_I[b[0]] + ' mr-1.5 shrink-0 text-primary" aria-hidden="true"></i><span class="max-w-[200px] truncate">' + esc(b[1]) + '</span></li>'; }).join('') + '</ul>';
      if (l.step === 'diproses' && r.tindak.length) extra = '<ul class="mt-2 flex flex-wrap gap-1.5" aria-label="Tindak lanjut">' + $.map(r.tindak, chip).join('') + '</ul>';
      if (l.step === 'ditolak' && r.alasan) extra = '<div class="box-bad mt-2 rounded-lg p-2.5 text-sm"><span class="font-semibold">Alasan:</span> ' + esc(r.alasan) + '</div>';
      var bubbleActions = '';
      if (i === 0 && r.can_modify) {
        bubbleActions = '<div class="flex items-center gap-1.5">' +
          '<button type="button" class="btn-edit inline-flex h-7 items-center gap-1.5 rounded-lg border border-line bg-surface/80 px-2.5 text-[11px] font-semibold text-primary transition hover:border-primary hover:bg-soft" data-id="' + r.id + '"><i class="fa-solid fa-pen" aria-hidden="true"></i>Edit</button>' +
          '<button type="button" class="btn-del inline-flex h-7 items-center gap-1.5 rounded-lg border border-line bg-surface/80 px-2.5 text-[11px] font-semibold text-muted transition hover:border-bad/50 hover:bg-bad/10 hover:text-bad" data-id="' + r.id + '"><i class="fa-solid fa-trash-can" aria-hidden="true"></i>Hapus</button>' +
          '</div>';
      }
      return { step: l.step, who: l.who, msg: l.msg, t: l.t, extra: extra, bubbleActions: bubbleActions };
    });
    if (r.status === 'selesai' && !r.evaluated) rows.push({ step: 'tunggu', who: 'Sistem', msg: 'Kasus ini sudah selesai. Apakah kamu sekarang merasa aman?',
      actions: '<div class="mt-2 flex flex-wrap gap-2" data-id="' + r.id + '"><button type="button" class="eval h-9 rounded-lg bg-primary px-4 text-sm font-semibold text-on" data-ok="1">Ya, sudah aman</button><button type="button" class="eval h-9 rounded-lg border border-line px-4 text-sm font-semibold hover:bg-soft" data-ok="0">Belum aman / terulang</button></div>' });
    var foot = '';
    if (r.status === 'diterima') {
      foot = '<button type="button" class="btn-del-lap inline-flex h-9 items-center gap-2 rounded-lg border px-3 text-sm font-semibold transition hover:opacity-90" data-db-id="' + r.db_id + '" data-id="' + esc(r.id) + '" style="border-color:rgb(var(--bad)/.5);color:rgb(var(--bad));background:rgb(var(--bad)/.10)"><i class="fa-solid fa-trash" aria-hidden="true"></i>Hapus Laporan</button>';
    }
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

  $('#tree').on('click', '.btn-del-lap', function () {
    var dbId = $(this).data('db-id');
    var kode = $(this).data('id');
    if (!confirm('Hapus laporan ' + kode + ' beserta seluruh file buktinya?')) return;

    $.ajax({
      url: '/siswa/riwayat/' + dbId,
      method: 'DELETE',
      data: { _token: @json(csrf_token()) }
    }).done(function (res) {
      reports = $.grep(reports, function (r) { return r.db_id !== dbId; });
      refresh();
      toast((res && res.message) || 'Laporan berhasil dihapus.');
    }).fail(function (xhr) {
      var msg = (xhr.responseJSON && xhr.responseJSON.message) || 'Gagal menghapus laporan.';
      toast(msg);
    });
  });

  $('#tree').on('click', '.eval', function () {
    var id = $(this).data('id') || $(this).closest('[data-id]').data('id'), r = find(id), ok = $(this).data('ok') === 1, now = new Date();
    if (!r) return;

    $.post('/siswa/riwayat/' + r.db_id + '/evaluasi', {
      _token: @json(csrf_token()),
      aman: ok ? 1 : 0
    }).done(function () {
      if (ok) {
        r.evaluated = true;
        r.log.push({ t: now, step: 'dinilai', who: 'Siswa', msg: 'Dinilai sudah aman. Kasus diarsipkan.', show: true });
      } else {
        r.status = 'diproses';
        r.evaluated = false;
        OPEN[id] = true;
        r.log.push(
          { t: now, step: 'reopen', who: 'Siswa', msg: 'Kasus dibuka kembali (Reopen).', show: true },
          { t: new Date(now.getTime() + 1000), step: 'diproses', who: 'Sistem', msg: 'Diteruskan ke Guru BK untuk ditindaklanjuti.', show: true }
        );
      }
      refresh();
      toast(ok ? 'Terima kasih. Kasus diarsipkan.' : 'Kasus dibuka kembali dan dikirim ke Guru BK.');
    }).fail(function () {
      toast('Gagal menyimpan evaluasi. Silakan coba lagi.');
    });
  });

  var tt;
  function toast(msg) { $('#toast').text(msg).removeClass('hidden'); clearTimeout(tt); tt = setTimeout(function () { $('#toast').addClass('hidden'); }, 4000); }

  var delTarget = null;
  function openDel(r) {
    delTarget = r;
    $('#del-code').text(r.id);
    $('#app').attr('inert', '');
    $('#del-modal').removeClass('hidden').addClass('flex');
    $('#del-cancel').trigger('focus');
  }
  function closeDel() {
    delTarget = null;
    $('#del-modal').addClass('hidden').removeClass('flex');
    $('#app').removeAttr('inert');
  }
  $('#tree').on('click', '.btn-del', function () {
    var r = find($(this).data('id'));
    if (r) openDel(r);
  });
  $('#del-cancel').on('click', closeDel);
  $('#del-modal').on('click', function (e) { if (e.target === this) closeDel(); });
  $('#del-confirm').on('click', function () {
    if (!delTarget) return;
    var r = delTarget, $btn = $(this).prop('disabled', true).text('Menghapus...');
    $.ajax({
      url: '/siswa/riwayat/' + r.db_id,
      type: 'DELETE',
      data: { _token: CSRF }
    }).done(function (res) {
      reports = $.grep(reports, function (item) { return item.db_id !== r.db_id; });
      delete OPEN[r.id];
      closeDel();
      refresh();
      toast(res.message || 'Laporan berhasil dihapus.');
    }).fail(function (xhr) {
      var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Gagal menghapus laporan.';
      closeDel();
      toast(msg);
    }).always(function () {
      $btn.prop('disabled', false).text('Ya, Hapus');
    });
  });

  var editTarget = null;
  function renderEditKategori(selectedIds) {
    var sel = $.map(selectedIds || [], function (id) { return Number(id); });
    $('#edit-kat-list').html($.map(KATEGORI, function (k) {
      var on = sel.indexOf(Number(k.id)) > -1;
      return '<label class="inline-flex cursor-pointer items-center gap-1.5 rounded-full border px-3 py-1.5 text-xs font-semibold transition ' +
        (on ? 'border-primary bg-primary text-on' : 'border-line bg-bg hover:border-primary') + '">' +
        '<input type="checkbox" name="kategori_ids[]" value="' + k.id + '" class="sr-only edit-kat-cb"' + (on ? ' checked' : '') + ' />' +
        '<span>' + esc(k.nama) + '</span></label>';
    }).join(''));
  }
  function openEdit(r) {
    editTarget = r;
    $('#edit-code').text(r.id);
    $('#edit-tgl').val(r.date_iso || '');
    $('#edit-lokasi').val(r.lokasi || '');
    $('#edit-kron').val(r.kron || '');
    $('#edit-err').addClass('hidden').text('');
    renderEditKategori(r.kategori_ids || []);
    $('#app').attr('inert', '');
    $('#edit-modal').removeClass('hidden').addClass('flex');
    $('#edit-lokasi').trigger('focus');
  }
  function closeEdit() {
    editTarget = null;
    $('#edit-modal').addClass('hidden').removeClass('flex');
    $('#app').removeAttr('inert');
  }
  $('#tree').on('click', '.btn-edit', function () {
    var r = find($(this).data('id'));
    if (r) openEdit(r);
  });
  $('#edit-kat-list').on('change', '.edit-kat-cb', function () {
    var $lbl = $(this).closest('label');
    if (this.checked) {
      $lbl.removeClass('border-line bg-bg hover:border-primary').addClass('border-primary bg-primary text-on');
    } else {
      $lbl.removeClass('border-primary bg-primary text-on').addClass('border-line bg-bg hover:border-primary');
    }
  });
  $('#edit-close, #edit-cancel').on('click', closeEdit);
  $('#edit-modal').on('click', function (e) { if (e.target === this) closeEdit(); });
  $('#edit-form').on('submit', function (e) {
    e.preventDefault();
    if (!editTarget) return;
    var r = editTarget;
    var katIds = $('.edit-kat-cb:checked').map(function () { return Number(this.value); }).get();
    if (!katIds.length) {
      $('#edit-err').text('Pilih minimal satu kategori perundungan.').removeClass('hidden');
      return;
    }
    var $btn = $('#edit-save').prop('disabled', true);
    $('#edit-err').addClass('hidden').text('');
    $.ajax({
      url: '/siswa/riwayat/' + r.db_id,
      type: 'PUT',
      data: {
        _token: CSRF,
        tanggal_kejadian: $('#edit-tgl').val(),
        lokasi_kejadian: $.trim($('#edit-lokasi').val()),
        deskripsi: $.trim($('#edit-kron').val()),
        kategori_ids: katIds
      }
    }).done(function (res) {
      if (res.laporan) {
        r.lokasi = res.laporan.lokasi;
        r.date = res.laporan.date ? new Date(res.laporan.date) : r.date;
        r.date_iso = res.laporan.date_iso;
        r.kron = res.laporan.kron;
        r.kat = res.laporan.kat;
        r.kategori_ids = res.laporan.kategori_ids;
      }
      OPEN[r.id] = true;
      closeEdit();
      refresh();
      toast(res.message || 'Laporan berhasil diperbarui.');
    }).fail(function (xhr) {
      var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Gagal menyimpan perubahan.';
      if (xhr.responseJSON && xhr.responseJSON.errors) {
        var firstKey = Object.keys(xhr.responseJSON.errors)[0];
        if (firstKey) msg = xhr.responseJSON.errors[firstKey][0];
      }
      $('#edit-err').text(msg).removeClass('hidden');
    }).always(function () {
      $btn.prop('disabled', false);
    });
  });

  var $opener = null;
  function openSos(el) { $opener = el; $('#app').attr('inert', ''); $('#sos-modal').removeClass('hidden').addClass('flex'); $('#sos-cancel').trigger('focus'); }
  function closeSos() { $('#sos-modal').addClass('hidden').removeClass('flex'); $('#app').removeAttr('inert'); if ($opener) $opener.trigger('focus'); }
  $(document).on('click', '[data-sos]', function (e) { e.preventDefault(); openSos($(this)); });
  $('#sos-cancel').on('click', closeSos);
  $('#sos-modal').on('click', function (e) { if (e.target === this) closeSos(); });
  $('#sos-send').on('click', function () { closeSos(); toast('Sinyal SOS terkirim ke Guru BK piket (demo).'); });
  $(document).on('keydown', function (e) {
    if (e.key === 'Escape') {
      if (!$('#sos-modal').hasClass('hidden')) closeSos();
      if (!$('#del-modal').hasClass('hidden')) closeDel();
      if (!$('#edit-modal').hasClass('hidden')) closeEdit();
      $('#user-menu').addClass('hidden');
    }
  });
});
</script>
@endpush
