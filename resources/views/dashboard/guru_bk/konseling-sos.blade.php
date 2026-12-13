@extends('layouts.staff', ['pageTitle' => 'Konseling & SOS', 'roleLabel' => 'Guru BK'])

@section('title', 'Konseling & SOS | LaporBullying')

@section('staff_content')
  <!-- [Header Card Nama Halaman] -->
  <section class="card flex flex-col justify-between gap-4 p-5 sm:flex-row sm:items-center">
    <div class="flex items-start gap-4">
      <span class="tile s-diproses"><i class="fa-solid fa-comments" aria-hidden="true"></i></span>
      <div>
        <h2 class="font-heading text-xl font-bold">Konseling &amp; Jadwal Piket SOS</h2>
        <p class="mt-0.5 text-xs text-muted sm:text-sm">Atur jadwal sesi konseling siswa dan status piket darurat SOS hari ini.</p>
      </div>
    </div>
    <div class="shrink-0">
      <span class="bd s-selesai"><i class="fa-solid fa-bell" aria-hidden="true"></i>Piket SOS Aktif</span>
    </div>
  </section>

  <!-- [Content Utama: Kalender & Tambah Jadwal (Kiri) + Daftar Jadwal Konseling & Piket SOS (Kanan)] -->
  <section class="grid grid-cols-1 gap-6 lg:grid-cols-3">
    <!-- Kalender Mini + Form Jadwal -->
    <div class="space-y-6">
      <div class="card p-5 space-y-3">
        <div class="flex items-center justify-between">
          <h3 id="cal-month" class="font-heading text-base font-bold">Desember 2026</h3>
          <span class="text-xs text-muted">Jadwal Konseling</span>
        </div>
        <div class="grid grid-cols-7 gap-1 text-center text-[11px] font-semibold text-muted" style="display:grid;grid-template-columns:repeat(7,minmax(0,1fr));">
          <span>Min</span><span>Sen</span><span>Sel</span><span>Rab</span><span>Kam</span><span>Jum</span><span>Sab</span>
        </div>
        <div id="cal-grid" class="grid grid-cols-7 gap-1 text-center text-xs" style="display:grid;grid-template-columns:repeat(7,minmax(0,1fr));"></div>
      </div>

      <div class="card p-5 space-y-4">
        <h3 class="font-heading text-base font-bold">Tambah Jadwal Konseling</h3>
        <form id="form-jadwal" class="space-y-3">
          <div>
            <label for="j-siswa" class="lbl">Siswa / Kasus</label>
            <input id="j-siswa" type="text" class="fld" placeholder="Contoh: Febri Pratama (LB-2026-021)" required />
          </div>
          <div class="grid grid-cols-2 gap-3">
            <div>
              <label for="j-tgl" class="lbl">Tanggal</label>
              <input id="j-tgl" type="date" class="fld" required />
            </div>
            <div>
              <label for="j-jam" class="lbl">Jam</label>
              <input id="j-jam" type="time" class="fld" value="09:00" required />
            </div>
          </div>
          <button type="submit" class="btn bg-primary text-on w-full"><i class="fa-solid fa-calendar-plus" aria-hidden="true"></i>Simpan Jadwal</button>
        </form>
      </div>
    </div>

    <!-- Daftar Jadwal Konseling & Pengaturan Piket SOS -->
    <div class="space-y-6 lg:col-span-2">
      <div class="card p-5 sm:p-6 space-y-4">
        <div class="flex items-center justify-between border-b border-line pb-3">
          <h3 class="font-heading text-lg font-bold">Daftar Jadwal Konseling</h3>
          <span id="jml-jadwal" class="text-xs font-semibold text-primary">0 jadwal</span>
        </div>
        <ul id="jadwal-list" class="space-y-3"></ul>
      </div>

      <div class="card p-5 sm:p-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
          <h3 class="font-heading text-base font-bold"><i class="fa-solid fa-phone-volume mr-2 text-[rgb(var(--bad))]" aria-hidden="true"></i>Kontak Piket SOS Hari Ini</h3>
          <p class="mt-1 text-xs text-muted">Nomor WhatsApp Guru BK piket yang ditampilkan ke siswa saat darurat: <b>0812 0000 0000</b></p>
        </div>
        <button type="button" id="toggle-piket" class="btn btn-line shrink-0">Ubah Status Piket</button>
      </div>
    </div>
  </section>

  <div id="toast" role="status" aria-live="polite" class="fixed bottom-5 left-1/2 z-[80] hidden max-w-[90vw] -translate-x-1/2 rounded-xl border border-line bg-surface px-4 py-3 text-sm shadow-xl"></div>
@endsection

@push('scripts')
  <script>
  $(function () {
    function esc(s) { return $('<div>').text(s == null ? '' : s).html(); }

    var JADWAL = [
      { siswa: 'M. Rizal (LB-2026-017)', tgl: '2026-12-14', jam: '09:00', ruang: 'Ruang BK 1', st: 'Terjadwal' },
      { siswa: 'Salsa Amelia (LB-2026-014)', tgl: '2026-12-15', jam: '10:30', ruang: 'Ruang Mediasi', st: 'Terjadwal' }
    ];

    var today = new Date().toISOString().slice(0, 10);
    $('#j-tgl').val(today);

    function renderCalendar() {
      var now = new Date();
      var y = now.getFullYear(), m = now.getMonth();
      var firstDay = new Date(y, m, 1).getDay();
      var daysInMonth = new Date(y, m + 1, 0).getDate();
      var bookedDays = $.map(JADWAL, function (j) { return Number(j.tgl.split('-')[2]); });

      var html = '';
      for (var i = 0; i < firstDay; i++) html += '<span></span>';
      for (var d = 1; d <= daysInMonth; d++) {
        var isToday = d === now.getDate();
        var hasEvent = bookedDays.indexOf(d) > -1;
        var cls = isToday ? 'bg-primary text-on font-bold' : hasEvent ? 'bg-soft text-primary font-semibold' : 'hover:bg-soft/60';
        html += '<span class="grid h-8 place-items-center rounded-lg ' + cls + '">' + d + '</span>';
      }
      $('#cal-grid').html(html);
    }

    function renderList() {
      $('#jml-jadwal').text(JADWAL.length + ' jadwal');
      $('#jadwal-list').html($.map(JADWAL, function (j) {
        return '<li class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-line bg-bg p-4">' +
          '<div>' +
            '<p class="font-heading text-sm font-bold">' + esc(j.siswa) + '</p>' +
            '<p class="mt-0.5 text-xs text-muted"><i class="fa-regular fa-calendar mr-1.5 text-primary" aria-hidden="true"></i>' + esc(j.tgl) + ' · ' + esc(j.jam) + ' WIB · ' + esc(j.ruang) + '</p>' +
          '</div>' +
          '<span class="bd s-diproses">' + esc(j.st) + '</span>' +
          '</li>';
      }).join(''));
    }

    renderCalendar();
    renderList();

    $('#form-jadwal').on('submit', function (e) {
      e.preventDefault();
      var siswa = $.trim($('#j-siswa').val());
      var tgl = $('#j-tgl').val();
      var jam = $('#j-jam').val();
      if (!siswa || !tgl || !jam) return;

      JADWAL.unshift({ siswa: siswa, tgl: tgl, jam: jam, ruang: 'Ruang BK 1', st: 'Terjadwal' });
      $('#j-siswa').val('');
      renderCalendar();
      renderList();
      toast('Jadwal konseling untuk ' + siswa + ' berhasil ditambahkan.');
    });

    $('#toggle-piket').on('click', function () {
      toast('Status piket SOS diperbarui (demo).');
    });

    var tt;
    function toast(msg) { $('#toast').text(msg).removeClass('hidden'); clearTimeout(tt); tt = setTimeout(function () { $('#toast').addClass('hidden'); }, 3500); }
  });
  </script>
@endpush
