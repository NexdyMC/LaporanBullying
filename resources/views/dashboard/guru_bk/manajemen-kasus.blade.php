@extends('layouts.staff', ['pageTitle' => 'Manajemen Kasus', 'roleLabel' => 'Guru BK'])

@section('title', 'Manajemen Kasus | LaporBullying')

@section('staff_content')
  <!-- [Header Card Nama Halaman] -->
  <section class="card flex flex-col justify-between gap-4 p-5 sm:flex-row sm:items-center">
    <div class="flex items-start gap-4">
      <span class="tile s-diproses"><i class="fa-solid fa-folder-open" aria-hidden="true"></i></span>
      <div>
        <h2 class="font-heading text-xl font-bold">Manajemen Kasus</h2>
        <p class="mt-0.5 text-xs text-muted sm:text-sm">Kelola proses penanganan kasus aktif, pantau timeline, catat tindak lanjut, dan cetak BAP.</p>
      </div>
    </div>
    <div class="flex flex-wrap items-center gap-2 shrink-0">
      <span class="bd s-reopen"><i class="fa-solid fa-rotate-left" aria-hidden="true"></i><span id="jml-reopen">0</span> Reopen</span>
      <button type="button" id="btn-export-bap" class="btn bg-primary text-on"><i class="fa-solid fa-file-pdf" aria-hidden="true"></i>Cetak BAP (PDF)</button>
    </div>
  </section>

  <!-- [Content Utama 1: Tabel Kasus Aktif (Full Width)] -->
  <section class="card overflow-hidden">
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-line p-5">
      <div>
        <h3 class="font-heading text-lg font-bold">Daftar Kasus Aktif &amp; Reopen</h3>
        <p class="mt-0.5 text-xs text-muted">Pilih salah satu kasus untuk melihat timeline dan mencatat tindak lanjut di bawah.</p>
      </div>
      <div class="flex gap-2">
        <button type="button" class="flt-btn btn btn-line bg-primary text-on border-primary" data-flt="semua">Semua</button>
        <button type="button" class="flt-btn btn btn-line" data-flt="reopen">Reopen</button>
        <button type="button" class="flt-btn btn btn-line" data-flt="diproses">Diproses</button>
      </div>
    </div>

    <div class="hidden overflow-x-auto md:block">
      <table class="w-full text-left text-sm">
        <thead class="border-b border-line bg-soft/60 text-xs font-bold uppercase tracking-wider text-muted">
          <tr>
            <th scope="col" class="px-5 py-3">Kode</th>
            <th scope="col" class="px-3 py-3">Korban</th>
            <th scope="col" class="px-3 py-3">Terlapor</th>
            <th scope="col" class="px-3 py-3">Kategori</th>
            <th scope="col" class="px-3 py-3">Tindak Lanjut Terakhir</th>
            <th scope="col" class="px-3 py-3">Status</th>
            <th scope="col" class="px-5 py-3 text-right">Aksi</th>
          </tr>
        </thead>
        <tbody id="tb-kasus" class="divide-y divide-line font-medium"></tbody>
      </table>
    </div>
    <ul id="cards-kasus" class="divide-y divide-line md:hidden"></ul>
  </section>

  <!-- [Content Utama 2: Timeline Penanganan (Kiri) + Form Tindak Lanjut (Kanan)] -->
  <section class="grid grid-cols-1 gap-6 lg:grid-cols-5">
    <!-- Timeline Penanganan -->
    <div class="card p-5 sm:p-6 lg:col-span-3">
      <div class="flex items-center justify-between gap-2 border-b border-line pb-4">
        <div>
          <span class="text-xs font-semibold uppercase tracking-wider text-primary">Timeline Kasus</span>
          <h3 id="tl-title" class="font-heading text-lg font-bold">-</h3>
        </div>
        <span id="tl-badge"></span>
      </div>
      <ol id="timeline-list" class="mt-5 space-y-0"></ol>
    </div>

    <!-- Form Catat Tindak Lanjut -->
    <div class="card p-5 sm:p-6 lg:col-span-2 space-y-4">
      <div class="border-b border-line pb-3">
        <h3 class="font-heading text-lg font-bold">Catat Tindak Lanjut</h3>
        <p class="mt-0.5 text-xs text-muted">Tambahkan tindakan resmi Guru BK ke timeline kasus.</p>
      </div>

      <form id="form-tindak" class="space-y-4">
        <div>
          <label for="tl-jenis" class="lbl">Jenis Tindakan</label>
          <select id="tl-jenis" class="fld" required>
            <option value="Konseling">Konseling</option>
            <option value="Mediasi">Mediasi</option>
            <option value="Panggilan Orang Tua">Panggilan Orang Tua</option>
            <option value="Pembinaan">Pembinaan</option>
            <option value="Sanksi">Sanksi</option>
          </select>
        </div>

        <div>
          <label for="tl-tanggal" class="lbl">Tanggal Tindakan</label>
          <input id="tl-tanggal" type="date" class="fld" required />
        </div>

        <div>
          <label for="tl-catatan" class="lbl">Hasil / Catatan Tindakan</label>
          <textarea id="tl-catatan" rows="3" class="fld" placeholder="Tuliskan hasil konseling, mediasi, atau kesepakatan..." required></textarea>
        </div>

        <div class="flex flex-col gap-2 pt-1">
          <button type="submit" class="btn bg-primary text-on w-full"><i class="fa-solid fa-plus" aria-hidden="true"></i>Simpan ke Timeline</button>
          <button type="button" id="btn-selesai" class="btn btn-line w-full"><i class="fa-solid fa-circle-check text-[rgb(var(--ok))]" aria-hidden="true"></i>Tandai Kasus Selesai</button>
        </div>
      </form>
    </div>
  </section>

  <div id="toast" role="status" aria-live="polite" class="fixed bottom-5 left-1/2 z-[80] hidden max-w-[90vw] -translate-x-1/2 rounded-xl border border-line bg-surface px-4 py-3 text-sm shadow-xl"></div>
@endsection

@push('scripts')
  <script>
  $(function () {
    function esc(s) { return $('<div>').text(s == null ? '' : s).html(); }

    var STATUS = {
      reopen: ['Reopen', 'fa-rotate-left'],
      diproses: ['Diproses', 'fa-gears'],
      selesai: ['Selesai', 'fa-circle-check']
    };

    var KASUS = [
      {
        id: 'LB-2026-014', korban: 'Salsa Amelia (XII AKL 2)', terlapor: 'Y.K. (XII AKL 2)', kat: 'Sosial', st: 'reopen',
        tindakTerakhir: 'Mediasi (Terulang)',
        timeline: [
          { tgl: '7 Des 2026', tahap: 'Diterima', oleh: 'Siswa', ket: 'Laporan awal masuk ke sistem.' },
          { tgl: '8 Des 2026', tahap: 'Mediasi', oleh: 'Guru BK', ket: 'Mediasi pertama dilakukan, kedua pihak sepakat berdamai.' },
          { tgl: '11 Des 2026', tahap: 'Reopen', oleh: 'Siswa', ket: 'Siswa melaporkan perundungan terjadi lagi (kasus dibuka kembali).' }
        ]
      },
      {
        id: 'LB-2026-017', korban: 'M. Rizal (X TKJ 1)', terlapor: 'A.F. (XI TKJ 3)', kat: 'Pemalakan', st: 'diproses',
        tindakTerakhir: 'Konseling Korban',
        timeline: [
          { tgl: '10 Des 2026', tahap: 'Diterima', oleh: 'Siswa', ket: 'Laporan pemalakan di parkiran sekolah.' },
          { tgl: '11 Des 2026', tahap: 'Ditinjau', oleh: 'Guru BK', ket: 'Bukti foto diverifikasi valid.' },
          { tgl: '12 Des 2026', tahap: 'Konseling', oleh: 'Guru BK', ket: 'Sesi konseling awal dengan korban.' }
        ]
      },
      {
        id: 'LB-2026-011', korban: 'Dimas Saputra (X RPL 2)', terlapor: 'G.P. (X RPL 3)', kat: 'Siber', st: 'reopen',
        tindakTerakhir: 'Pembinaan',
        timeline: [
          { tgl: '4 Des 2026', tahap: 'Diterima', oleh: 'Siswa', ket: 'Penyebaran foto di grup chat kelas.' },
          { tgl: '6 Des 2026', tahap: 'Pembinaan', oleh: 'Guru BK', ket: 'Pembinaan terlapor dan penghapusan konten.' },
          { tgl: '12 Des 2026', tahap: 'Reopen', oleh: 'Siswa', ket: 'Siswa merasa masih mendapat sindiran di grup.' }
        ]
      }
    ];

    var state = { flt: 'semua', selectedId: KASUS[0].id };
    var today = new Date().toISOString().slice(0, 10);
    $('#tl-tanggal').val(today);

    function badge(s) { return '<span class="bd s-' + s + '"><i class="fa-solid ' + STATUS[s][1] + '" aria-hidden="true"></i>' + STATUS[s][0] + '</span>'; }

    function filtered() {
      return $.grep(KASUS, function (k) {
        return state.flt === 'semua' || k.st === state.flt;
      });
    }

    function renderTable() {
      var list = filtered();
      $('#jml-reopen').text($.grep(KASUS, function (k) { return k.st === 'reopen'; }).length);

      $('#tb-kasus').html($.map(list, function (k) {
        var active = k.id === state.selectedId ? 'bg-soft/60' : 'hover:bg-soft/40';
        return '<tr class="' + active + '">' +
          '<td class="whitespace-nowrap px-5 py-3.5 font-bold">' + esc(k.id) + '</td>' +
          '<td class="px-3 py-3.5">' + esc(k.korban) + '</td>' +
          '<td class="px-3 py-3.5">' + esc(k.terlapor) + '</td>' +
          '<td class="px-3 py-3.5">' + esc(k.kat) + '</td>' +
          '<td class="px-3 py-3.5 text-xs text-muted">' + esc(k.tindakTerakhir) + '</td>' +
          '<td class="px-3 py-3.5">' + badge(k.st) + '</td>' +
          '<td class="px-5 py-3.5 text-right"><button type="button" class="btn-kelola btn btn-line" data-id="' + esc(k.id) + '">Kelola</button></td>' +
          '</tr>';
      }).join(''));

      $('#cards-kasus').html($.map(list, function (k) {
        return '<li class="p-4 space-y-2">' +
          '<div class="flex items-center justify-between gap-2"><span class="font-heading font-bold">' + esc(k.id) + '</span>' + badge(k.st) + '</div>' +
          '<p class="text-xs text-muted">' + esc(k.kat) + ' · ' + esc(k.tindakTerakhir) + '</p>' +
          '<p class="text-sm">Korban: <b>' + esc(k.korban) + '</b></p>' +
          '<button type="button" class="btn-kelola btn btn-line w-full" data-id="' + esc(k.id) + '">Kelola Timeline</button>' +
          '</li>';
      }).join(''));
    }

    function renderTimeline() {
      var k = $.grep(KASUS, function (x) { return x.id === state.selectedId; })[0];
      if (!k) return;

      $('#tl-title').text(k.id + ' — ' + k.korban);
      $('#tl-badge').html(badge(k.st));

      $('#timeline-list').html($.map(k.timeline, function (item, idx) {
        var last = idx === k.timeline.length - 1;
        return '<li class="relative flex gap-4 pb-6 last:pb-0">' +
          (last ? '' : '<span class="absolute bottom-0 left-4 top-8 w-px bg-line" aria-hidden="true"></span>') +
          '<span class="relative z-10 grid h-8 w-8 shrink-0 place-items-center rounded-full bg-soft text-xs font-bold text-primary">' + (idx + 1) + '</span>' +
          '<div class="min-w-0 flex-1 rounded-xl border border-line bg-bg p-3.5">' +
            '<div class="flex flex-wrap items-center justify-between gap-2 text-xs">' +
              '<span class="font-heading font-bold text-primary">' + esc(item.tahap) + ' (' + esc(item.oleh) + ')</span>' +
              '<span class="text-muted">' + esc(item.tgl) + '</span>' +
            '</div>' +
            '<p class="mt-1 text-xs leading-relaxed sm:text-sm">' + esc(item.ket) + '</p>' +
          '</div>' +
        '</li>';
      }).join(''));
    }

    function refresh() { renderTable(); renderTimeline(); }
    refresh();

    $('.flt-btn').on('click', function () {
      state.flt = $(this).data('flt');
      $('.flt-btn').removeClass('bg-primary text-on border-primary');
      $(this).addClass('bg-primary text-on border-primary');
      renderTable();
    });

    $(document).on('click', '.btn-kelola', function () {
      state.selectedId = $(this).data('id');
      refresh();
    });

    $('#form-tindak').on('submit', function (e) {
      e.preventDefault();
      var jenis = $('#tl-jenis').val();
      var tgl = $('#tl-tanggal').val();
      var ket = $.trim($('#tl-catatan').val());
      if (!ket) return;

      $.each(KASUS, function (_, k) {
        if (k.id === state.selectedId) {
          k.st = 'diproses';
          k.tindakTerakhir = jenis;
          k.timeline.push({ tgl: tgl, tahap: jenis, oleh: 'Guru BK', ket: ket });
        }
      });
      $('#tl-catatan').val('');
      refresh();
      toast('Tindak lanjut "' + jenis + '" ditambahkan ke timeline ' + state.selectedId + '.');
    });

    $('#btn-selesai').on('click', function () {
      $.each(KASUS, function (_, k) {
        if (k.id === state.selectedId) {
          k.st = 'selesai';
          k.timeline.push({ tgl: today, tahap: 'Selesai', oleh: 'Guru BK', ket: 'Kasus dinyatakan selesai dan menunggu evaluasi keamanan siswa.' });
        }
      });
      refresh();
      toast('Kasus ' + state.selectedId + ' ditandai Selesai.');
    });

    $('#btn-export-bap').on('click', function () {
      toast('Menyiapkan cetak BAP (PDF) untuk kasus ' + state.selectedId + ' (demo).');
    });

    var tt;
    function toast(msg) { $('#toast').text(msg).removeClass('hidden'); clearTimeout(tt); tt = setTimeout(function () { $('#toast').addClass('hidden'); }, 3500); }
  });
  </script>
@endpush
