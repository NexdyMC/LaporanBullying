@extends('layouts.staff', ['pageTitle' => 'Laporan Masuk', 'roleLabel' => 'Guru BK'])

@section('title', 'Laporan Masuk | LaporBullying')

@section('staff_content')
  <!-- [Header Card Nama Halaman] -->
  <section class="card flex flex-col justify-between gap-4 p-5 sm:flex-row sm:items-center">
    <div class="flex items-start gap-4">
      <span class="tile s-diterima"><i class="fa-solid fa-inbox" aria-hidden="true"></i></span>
      <div>
        <h2 class="font-heading text-xl font-bold">Laporan Masuk</h2>
        <p class="mt-0.5 text-xs text-muted sm:text-sm">Periksa laporan baru dari siswa, verifikasi bukti, dan tentukan tindak lanjut.</p>
      </div>
    </div>
    <div class="shrink-0 text-left sm:text-right">
      <span class="bd s-diproses"><i class="fa-solid fa-circle-play" aria-hidden="true"></i><span id="total-aktif">0</span> Perlu Ditangani</span>
      <p id="server-time" class="mt-1.5 text-xs text-muted"></p>
    </div>
  </section>

  <!-- [Content Utama: Filter, Tabel, & Detail Laporan] -->
  <section class="space-y-4">
    <!-- Filter Chip + Pencarian -->
    <div class="card space-y-3 p-4 sm:p-5">
      <div id="chips" class="flex flex-wrap gap-2"></div>
      <div class="relative">
        <label for="q-search" class="sr-only">Cari laporan</label>
        <i class="fa-solid fa-magnifying-glass pointer-events-none absolute left-3.5 top-3 text-sm text-muted" aria-hidden="true"></i>
        <input id="q-search" type="search" placeholder="Cari kode laporan, nama korban, terlapor, atau kategori..." class="fld pl-10" autocomplete="off" />
      </div>
    </div>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
      <!-- Tabel Daftar Laporan -->
      <div class="card overflow-hidden xl:col-span-2">
        <div class="hidden overflow-x-auto md:block">
          <table class="w-full text-left text-sm">
            <thead class="border-b border-line bg-soft/60 text-xs font-bold uppercase tracking-wider text-muted">
              <tr>
                <th scope="col" class="px-5 py-3">Kode</th>
                <th scope="col" class="px-3 py-3">Tanggal</th>
                <th scope="col" class="px-3 py-3">Kategori</th>
                <th scope="col" class="px-3 py-3">Korban</th>
                <th scope="col" class="px-3 py-3">Terlapor</th>
                <th scope="col" class="px-3 py-3">Bukti</th>
                <th scope="col" class="px-3 py-3">Status</th>
                <th scope="col" class="px-5 py-3 text-right">Aksi</th>
              </tr>
            </thead>
            <tbody id="tb-laporan" class="divide-y divide-line font-medium"></tbody>
          </table>
        </div>
        <ul id="cards-laporan" class="divide-y divide-line md:hidden"></ul>
      </div>

      <!-- Panel Detail Laporan -->
      <aside id="detail-panel" class="card p-5 space-y-4" aria-live="polite">
        <div class="text-center py-8 text-muted">
          <i class="fa-solid fa-folder-open text-3xl" aria-hidden="true"></i>
          <p class="mt-2 text-sm font-medium">Pilih salah satu laporan untuk melihat detailnya.</p>
        </div>
      </aside>
    </div>
  </section>

  <div id="toast" role="status" aria-live="polite" class="fixed bottom-5 left-1/2 z-[80] hidden max-w-[90vw] -translate-x-1/2 rounded-xl border border-line bg-surface px-4 py-3 text-sm shadow-xl"></div>
@endsection

@push('scripts')
  <script>
  $(function () {
    function esc(s) { return $('<div>').text(s == null ? '' : s).html(); }
    function ago(n) { var d = new Date(); d.setDate(d.getDate() - n); return d; }
    function fmt(d) { return d.toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' }); }

    var STATUS = {
      diterima: ['Baru', 'fa-inbox'],
      ditinjau: ['Ditinjau', 'fa-magnifying-glass'],
      diproses: ['Diproses', 'fa-gears'],
      reopen: ['Reopen', 'fa-rotate-left'],
      selesai: ['Selesai', 'fa-circle-check'],
      ditolak: ['Ditolak', 'fa-ban']
    };

    var R = [
      { id: 'LB-2026-021', d: 0, jam: 4,  kat: 'Verbal',    peran: 'Korban', korban: 'Febri Pratama', kelas: 'X RPL 1',  terlapor: 'R.A. (X TKJ 2)',  lokasi: 'Kantin', bukti: ['screenshot-chat.jpg'], kron: 'Diejek berulang kali saat jam istirahat di kantin.', st: 'diterima' },
      { id: 'LB-2026-020', d: 2, jam: 36, kat: 'Siber',     peran: 'Korban', korban: 'Dimas Saputra', kelas: 'X RPL 2',  terlapor: 'G.P. (X RPL 3)',  lokasi: 'Grup WhatsApp', bukti: ['wa-1.png', 'wa-2.png'], kron: 'Foto diedit dan disebarkan di grup kelas tanpa izin.', st: 'diterima' },
      { id: 'LB-2026-019', d: 1, jam: 18, kat: 'Fisik',     peran: 'Saksi',  korban: 'Nadia Putri',   kelas: 'XI DKV 1', terlapor: 'T.S. (XI RPL 2)', lokasi: 'Koridor Lantai 2', bukti: ['video-koridor.mp4'], kron: 'Didorong hingga terjatuh saat jam pulang.', st: 'ditinjau' },
      { id: 'LB-2026-014', d: 6, jam: 48, kat: 'Sosial',    peran: 'Korban', korban: 'Salsa Amelia',  kelas: 'XII AKL 2', terlapor: 'Y.K. (XII AKL 2)', lokasi: 'Ruang Kelas', bukti: ['bukti-chat.jpg'], kron: 'Perundungan terulang kembali setelah mediasi.', st: 'reopen' },
      { id: 'LB-2026-017', d: 3, jam: 72, kat: 'Pemalakan', peran: 'Korban', korban: 'M. Rizal',      kelas: 'X TKJ 1',  terlapor: 'A.F. (XI TKJ 3)', lokasi: 'Parkiran', bukti: ['foto-1.jpg'], kron: 'Diminta uang jajan secara paksa di parkiran.', st: 'diproses' },
      { id: 'LB-2026-009', d: 12, jam: 0, kat: 'Verbal',    peran: 'Korban', korban: 'Aulia Rahma',   kelas: 'XI RPL 4', terlapor: 'B.N. (XI RPL 4)', lokasi: 'Lapangan', bukti: ['rekaman.mp3'], kron: 'Sudah diselesaikan lewat mediasi.', st: 'selesai' }
    ];

    var state = { status: 'semua', q: '', selectedId: R[0].id };

    function updateClock() {
      var now = new Date();
      $('#server-time').text('Waktu server: ' + now.toLocaleDateString('id-ID', { weekday: 'short', day: 'numeric', month: 'short', year: 'numeric' }) + ', ' +
        now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }).replace(':', '.'));
    }
    updateClock(); setInterval(updateClock, 30000);

    function badge(s) { return '<span class="bd s-' + s + '"><i class="fa-solid ' + STATUS[s][1] + '" aria-hidden="true"></i>' + STATUS[s][0] + '</span>'; }

    function filtered() {
      var q = state.q.toLowerCase();
      return $.grep(R, function (r) {
        if (state.status !== 'semua' && r.st !== state.status) return false;
        return !q || (r.id + ' ' + r.korban + ' ' + r.terlapor + ' ' + r.kat).toLowerCase().indexOf(q) > -1;
      }).sort(function (a, b) {
        return (b.st === 'reopen') - (a.st === 'reopen') || (b.st === 'diterima') - (a.st === 'diterima') || a.d - b.d;
      });
    }

    function renderChips() {
      var keys = ['semua', 'diterima', 'ditinjau', 'diproses', 'reopen', 'selesai', 'ditolak'];
      var aktif = $.grep(R, function (r) { return r.st === 'diterima' || r.st === 'reopen' || r.st === 'ditinjau'; }).length;
      $('#total-aktif').text(aktif);

      $('#chips').html($.map(keys, function (k) {
        var n = k === 'semua' ? R.length : $.grep(R, function (r) { return r.st === k; }).length;
        var on = state.status === k;
        return '<button type="button" class="chip-st inline-flex h-8 items-center gap-1.5 rounded-full border px-3 text-xs font-semibold transition ' +
          (on ? 'border-primary bg-primary text-on' : 'border-line bg-surface hover:border-primary') + '" data-st="' + k + '">' +
          (k === 'semua' ? 'Semua' : STATUS[k][0]) + ' <span class="opacity-80">' + n + '</span></button>';
      }).join(''));
    }

    function renderList() {
      var list = filtered();
      if (!list.length) {
        var empty = '<tr><td colspan="8" class="px-5 py-10 text-center text-muted">Tidak ada laporan yang sesuai filter.</td></tr>';
        $('#tb-laporan').html(empty);
        $('#cards-laporan').html('<li class="p-6 text-center text-sm text-muted">Tidak ada laporan yang sesuai filter.</li>');
        return;
      }

      $('#tb-laporan').html($.map(list, function (r) {
        var warn = r.st === 'diterima' && r.jam > 24 ? '<span class="ml-1.5 rounded bg-[rgb(var(--warn)/.18)] px-1.5 py-0.5 text-[10px] font-bold text-[rgb(var(--warn))]">>24j</span>' : '';
        var active = r.id === state.selectedId ? 'bg-soft/60' : 'hover:bg-soft/40';
        return '<tr class="' + active + '">' +
          '<td class="whitespace-nowrap px-5 py-3.5 font-bold">' + esc(r.id) + warn + '</td>' +
          '<td class="whitespace-nowrap px-3 py-3.5 text-muted">' + fmt(ago(r.d)) + '</td>' +
          '<td class="px-3 py-3.5">' + esc(r.kat) + '</td>' +
          '<td class="px-3 py-3.5">' + esc(r.korban) + '<span class="block text-xs font-normal text-muted">' + esc(r.kelas) + '</span></td>' +
          '<td class="px-3 py-3.5">' + esc(r.terlapor) + '</td>' +
          '<td class="px-3 py-3.5 text-xs text-muted">' + r.bukti.length + ' file</td>' +
          '<td class="px-3 py-3.5">' + badge(r.st) + '</td>' +
          '<td class="px-5 py-3.5 text-right"><button type="button" class="btn-open btn btn-line" data-id="' + esc(r.id) + '">Buka</button></td>' +
          '</tr>';
      }).join(''));

      $('#cards-laporan').html($.map(list, function (r) {
        return '<li class="p-4 space-y-2">' +
          '<div class="flex items-center justify-between gap-2"><span class="font-heading font-bold">' + esc(r.id) + '</span>' + badge(r.st) + '</div>' +
          '<p class="text-xs text-muted">' + fmt(ago(r.d)) + ' · ' + esc(r.kat) + ' · ' + r.bukti.length + ' bukti</p>' +
          '<p class="text-sm">Korban: <b>' + esc(r.korban) + '</b> (' + esc(r.kelas) + ')</p>' +
          '<div class="pt-1"><button type="button" class="btn-open btn btn-line w-full" data-id="' + esc(r.id) + '">Buka Detail</button></div>' +
          '</li>';
      }).join(''));
    }

    function renderDetail() {
      var r = $.grep(R, function (x) { return x.id === state.selectedId; })[0];
      if (!r) return;

      var buktiHtml = $.map(r.bukti, function (b) {
        return '<li class="flex items-center justify-between rounded-lg border border-line bg-bg px-3 py-2 text-xs">' +
          '<span><i class="fa-solid fa-paperclip mr-2 text-primary" aria-hidden="true"></i>' + esc(b) + '</span>' +
          '<span class="text-primary font-semibold">Terlampir</span></li>';
      }).join('');

      $('#detail-panel').html(
        '<div class="flex items-start justify-between gap-2 border-b border-line pb-3">' +
          '<div><p class="text-xs font-semibold text-muted">Detail Kasus</p><h3 class="font-heading text-lg font-bold">' + esc(r.id) + '</h3></div>' +
          badge(r.st) +
        '</div>' +
        '<dl class="grid grid-cols-2 gap-3 text-xs">' +
          '<div><dt class="text-muted">Korban</dt><dd class="font-semibold mt-0.5">' + esc(r.korban) + ' (' + esc(r.kelas) + ')</dd></div>' +
          '<div><dt class="text-muted">Terlapor</dt><dd class="font-semibold mt-0.5">' + esc(r.terlapor) + '</dd></div>' +
          '<div><dt class="text-muted">Lokasi</dt><dd class="font-semibold mt-0.5">' + esc(r.lokasi) + '</dd></div>' +
          '<div><dt class="text-muted">Peran Pelapor</dt><dd class="font-semibold mt-0.5">' + esc(r.peran) + '</dd></div>' +
        '</dl>' +
        '<div><p class="text-xs font-semibold text-muted mb-1">Kronologi</p><p class="rounded-xl border border-line bg-bg p-3 text-xs leading-relaxed">' + esc(r.kron) + '</p></div>' +
        '<div><p class="text-xs font-semibold text-muted mb-1.5">Bukti (' + r.bukti.length + ')</p><ul class="space-y-1.5">' + buktiHtml + '</ul></div>' +
        '<div class="space-y-2 border-t border-line pt-4">' +
          '<div class="grid grid-cols-2 gap-2">' +
            '<button type="button" class="act-status btn bg-primary text-on" data-st="ditinjau">Mulai Tinjau</button>' +
            '<button type="button" class="act-status btn bg-soft text-primary" data-st="diproses">Proses Kasus</button>' +
          '</div>' +
          '<button type="button" id="btn-tolak" class="btn btn-bad w-full">Tolak Laporan</button>' +
          '<a href="{{ route('guru.bk.pemantauan.index') }}" class="btn btn-line w-full"><i class="fa-solid fa-clipboard-check" aria-hidden="true"></i>Tugaskan Pemantauan ke Wali Kelas</a>' +
        '</div>'
      );
    }

    function refresh() { renderChips(); renderList(); renderDetail(); }
    refresh();

    $('#chips').on('click', '.chip-st', function () { state.status = $(this).data('st'); refresh(); });
    $('#q-search').on('input', function () { state.q = $.trim(this.value); renderList(); });
    $(document).on('click', '.btn-open', function () { state.selectedId = $(this).data('id'); renderList(); renderDetail(); });
    $(document).on('click', '.act-status', function () {
      var st = $(this).data('st');
      $.each(R, function (_, r) { if (r.id === state.selectedId) r.st = st; });
      refresh();
      toast('Status laporan ' + state.selectedId + ' diubah menjadi ' + STATUS[st][0] + '.');
    });
    $(document).on('click', '#btn-tolak', function () {
      var alasan = prompt('Masukkan alasan penolakan (wajib diisi):');
      if (!alasan || !$.trim(alasan)) return;
      $.each(R, function (_, r) { if (r.id === state.selectedId) r.st = 'ditolak'; });
      refresh();
      toast('Laporan ' + state.selectedId + ' ditolak.');
    });

    var tt;
    function toast(msg) { $('#toast').text(msg).removeClass('hidden'); clearTimeout(tt); tt = setTimeout(function () { $('#toast').addClass('hidden'); }, 3500); }
  });
  </script>
@endpush
