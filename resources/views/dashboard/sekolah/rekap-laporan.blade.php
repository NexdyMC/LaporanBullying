@extends('layouts.staff', ['pageTitle' => 'Rekap Laporan', 'roleLabel' => 'Kepala Sekolah'])

@section('title', 'Rekap Laporan | LaporBullying')

@section('staff_content')
  <section class="card flex flex-col justify-between gap-4 p-5 sm:flex-row sm:items-center">
    <div class="flex items-start gap-4">
      <span class="tile s-diterima"><i class="fa-solid fa-file-lines" aria-hidden="true"></i></span>
      <div>
        <h2 class="font-heading text-xl font-bold">Rekapitulasi Laporan Sekolah</h2>
        <p class="mt-0.5 text-xs text-muted sm:text-sm">Data ringkas laporan perundungan untuk pemantauan dan rapat evaluasi sekolah (tanpa membuka kronologi pribadi siswa).</p>
      </div>
    </div>
    <div class="flex flex-wrap gap-2 shrink-0">
      <button type="button" class="btn-exp btn bg-primary text-on" data-fmt="PDF"><i class="fa-solid fa-file-pdf" aria-hidden="true"></i>Export PDF</button>
      <button type="button" class="btn-exp btn btn-line" data-fmt="Excel"><i class="fa-solid fa-file-excel" aria-hidden="true"></i>Export Excel</button>
    </div>
  </section>

  <section class="card overflow-hidden">
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-line p-5">
      <div class="flex flex-wrap gap-2">
        <button type="button" class="flt-sek btn btn-line bg-primary text-on border-primary" data-st="semua">Semua</button>
        <button type="button" class="flt-sek btn btn-line" data-st="diproses">Diproses</button>
        <button type="button" class="flt-sek btn btn-line" data-st="selesai">Selesai</button>
        <button type="button" class="flt-sek btn btn-line" data-st="reopen">Reopen</button>
      </div>
      <input id="q-sek" type="search" class="fld sm:w-64" placeholder="Cari kode, kelas, kategori..." />
    </div>

    <div class="overflow-x-auto">
      <table class="w-full text-left text-sm">
        <thead class="border-b border-line bg-soft/60 text-xs font-bold uppercase tracking-wider text-muted">
          <tr>
            <th scope="col" class="px-5 py-3">Kode</th>
            <th scope="col" class="px-3 py-3">Tanggal</th>
            <th scope="col" class="px-3 py-3">Kelas</th>
            <th scope="col" class="px-3 py-3">Kategori</th>
            <th scope="col" class="px-3 py-3">Tindak Lanjut</th>
            <th scope="col" class="px-5 py-3">Status</th>
          </tr>
        </thead>
        <tbody id="tb-sek" class="divide-y divide-line font-medium"></tbody>
      </table>
    </div>
  </section>

  <div id="toast" role="status" aria-live="polite" class="fixed bottom-5 left-1/2 z-[80] hidden max-w-[90vw] -translate-x-1/2 rounded-xl border border-line bg-surface px-4 py-3 text-sm shadow-xl"></div>
@endsection

@push('scripts')
  <script>
  $(function () {
    var DATA = [
      { id: 'LB-2026-014', tgl: '7 Des 2026', kelas: 'XII AKL 2', kat: 'Sosial', tindak: 'Mediasi (Terulang)', st: 'reopen' },
      { id: 'LB-2026-017', tgl: '10 Des 2026', kelas: 'X TKJ 1', kat: 'Pemalakan', tindak: 'Konseling', st: 'diproses' },
      { id: 'LB-2026-009', tgl: '1 Des 2026', kelas: 'XI RPL 4', kat: 'Verbal', tindak: 'Mediasi & Pembinaan', st: 'selesai' },
      { id: 'LB-2026-005', tgl: '13 Nov 2026', kelas: 'X RPL 1', kat: 'Sosial', tindak: 'Panggilan Orang Tua', st: 'selesai' }
    ];
    var STATUS = { diproses: ['Diproses', 'fa-gears'], selesai: ['Selesai', 'fa-circle-check'], reopen: ['Reopen', 'fa-rotate-left'] };
    var state = { st: 'semua', q: '' };

    function render() {
      var q = state.q.toLowerCase();
      var list = $.grep(DATA, function (r) {
        if (state.st !== 'semua' && r.st !== state.st) return false;
        return !q || (r.id + ' ' + r.kelas + ' ' + r.kat + ' ' + r.tindak).toLowerCase().indexOf(q) > -1;
      });
      $('#tb-sek').html($.map(list, function (r) {
        return '<tr class="hover:bg-soft/40">' +
          '<td class="px-5 py-3.5 font-bold">' + r.id + '</td>' +
          '<td class="px-3 py-3.5 text-muted">' + r.tgl + '</td>' +
          '<td class="px-3 py-3.5">' + r.kelas + '</td>' +
          '<td class="px-3 py-3.5">' + r.kat + '</td>' +
          '<td class="px-3 py-3.5 text-xs text-muted">' + r.tindak + '</td>' +
          '<td class="px-5 py-3.5"><span class="bd s-' + r.st + '"><i class="fa-solid ' + STATUS[r.st][1] + '" aria-hidden="true"></i>' + STATUS[r.st][0] + '</span></td>' +
          '</tr>';
      }).join('') || '<tr><td colspan="6" class="px-5 py-8 text-center text-muted">Tidak ada data.</td></tr>');
    }
    render();

    $('.flt-sek').on('click', function () {
      state.st = $(this).data('st');
      $('.flt-sek').removeClass('bg-primary text-on border-primary');
      $(this).addClass('bg-primary text-on border-primary');
      render();
    });
    $('#q-sek').on('input', function () { state.q = $.trim(this.value); render(); });
    $('.btn-exp').on('click', function () { toast('Menyiapkan export rekap ' + $(this).data('fmt') + ' (demo).'); });

    var tt;
    function toast(msg) { $('#toast').text(msg).removeClass('hidden'); clearTimeout(tt); tt = setTimeout(function () { $('#toast').addClass('hidden'); }, 3500); }
  });
  </script>
@endpush
