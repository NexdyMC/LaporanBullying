@extends('layouts.staff', ['pageTitle' => 'Export Data', 'roleLabel' => 'Guru BK'])

@section('title', 'Export Data | LaporBullying')

@section('staff_content')
  <!-- [Header Card Nama Halaman] -->
  <section class="card flex flex-col justify-between gap-4 p-5 sm:flex-row sm:items-center">
    <div class="flex items-start gap-4">
      <span class="tile s-diproses"><i class="fa-solid fa-file-export" aria-hidden="true"></i></span>
      <div>
        <h2 class="font-heading text-xl font-bold">Export Data &amp; Laporan</h2>
        <p class="mt-0.5 text-xs text-muted sm:text-sm">Unduh rekap laporan perundungan, BAP kasus, atau riwayat tindak lanjut dalam format PDF maupun Excel.</p>
      </div>
    </div>
    <div class="shrink-0">
      <span class="bd s-selesai"><i class="fa-solid fa-shield-heart" aria-hidden="true"></i>Siap Unduh</span>
    </div>
  </section>

  <!-- [Pilihan Export] -->
  <section class="grid grid-cols-1 gap-6 md:grid-cols-2">
    <div class="card p-6 space-y-4">
      <div class="flex items-center gap-3">
        <span class="tile s-reopen"><i class="fa-solid fa-file-pdf" aria-hidden="true"></i></span>
        <div>
          <h3 class="font-heading text-lg font-bold">Export Laporan PDF</h3>
          <p class="text-xs text-muted">Cocok untuk arsip resmi sekolah, BAP, dan laporan ke Kepala Sekolah.</p>
        </div>
      </div>

      <div class="space-y-3">
        <div>
          <label for="pdf-periode" class="lbl">Periode Data</label>
          <select id="pdf-periode" class="fld">
            <option value="bulan-ini">Bulan Ini (Desember 2026)</option>
            <option value="semester">Semester Ganjil 2026/2027</option>
            <option value="semua">Semua Data</option>
          </select>
        </div>
        <div>
          <label for="pdf-status" class="lbl">Filter Status</label>
          <select id="pdf-status" class="fld">
            <option value="semua">Semua Status</option>
            <option value="selesai">Hanya Selesai</option>
            <option value="diproses">Sedang Diproses &amp; Reopen</option>
          </select>
        </div>
      </div>

      <button type="button" class="btn-export btn bg-primary text-on w-full" data-fmt="PDF">
        <i class="fa-solid fa-download" aria-hidden="true"></i>Unduh Rekap PDF
      </button>
    </div>

    <div class="card p-6 space-y-4">
      <div class="flex items-center gap-3">
        <span class="tile s-selesai"><i class="fa-solid fa-file-excel" aria-hidden="true"></i></span>
        <div>
          <h3 class="font-heading text-lg font-bold">Export Data Excel (.xlsx)</h3>
          <p class="text-xs text-muted">Cocok untuk pengolahan data statistik, filter kelas, dan rekap kategori.</p>
        </div>
      </div>

      <div class="space-y-3">
        <div>
          <label for="xls-periode" class="lbl">Periode Data</label>
          <select id="xls-periode" class="fld">
            <option value="bulan-ini">Bulan Ini (Desember 2026)</option>
            <option value="semester">Semester Ganjil 2026/2027</option>
            <option value="semua">Semua Data</option>
          </select>
        </div>
        <div>
          <label for="xls-kolom" class="lbl">Sertakan Kolom</label>
          <select id="xls-kolom" class="fld">
            <option value="lengkap">Lengkap (Kode, Korban, Terlapor, Status, Tindak Lanjut)</option>
            <option value="ringkas">Ringkas (Tanpa Catatan Konseling)</option>
          </select>
        </div>
      </div>

      <button type="button" class="btn-export btn btn-line w-full" data-fmt="Excel (.xlsx)">
        <i class="fa-solid fa-table" aria-hidden="true"></i>Unduh Data Excel
      </button>
    </div>
  </section>

  <!-- [Riwayat Export Terakhir] -->
  <section class="card overflow-hidden">
    <div class="border-b border-line p-5">
      <h3 class="font-heading text-lg font-bold">Riwayat Export Terakhir</h3>
      <p class="mt-0.5 text-xs text-muted">Catatan file yang baru saja dibuat oleh Guru BK.</p>
    </div>
    <div class="overflow-x-auto">
      <table class="w-full text-left text-sm">
        <thead class="border-b border-line bg-soft/60 text-xs font-bold uppercase tracking-wider text-muted">
          <tr>
            <th scope="col" class="px-5 py-3">Nama File</th>
            <th scope="col" class="px-3 py-3">Format</th>
            <th scope="col" class="px-3 py-3">Waktu</th>
            <th scope="col" class="px-5 py-3">Status</th>
          </tr>
        </thead>
        <tbody id="tb-export" class="divide-y divide-line font-medium">
          <tr>
            <td class="px-5 py-3.5 font-bold">rekap-laporan-des-2026.pdf</td>
            <td class="px-3 py-3.5">PDF</td>
            <td class="px-3 py-3.5 text-muted">Hari ini, 08.15</td>
            <td class="px-5 py-3.5"><span class="bd s-selesai"><i class="fa-solid fa-circle-check" aria-hidden="true"></i>Selesai</span></td>
          </tr>
        </tbody>
      </table>
    </div>
  </section>

  <div id="toast" role="status" aria-live="polite" class="fixed bottom-5 left-1/2 z-[80] hidden max-w-[90vw] -translate-x-1/2 rounded-xl border border-line bg-surface px-4 py-3 text-sm shadow-xl"></div>
@endsection

@push('scripts')
  <script>
  $(function () {
    $('.btn-export').on('click', function () {
      var fmt = $(this).data('fmt');
      var file = 'rekap-laporbullying-' + new Date().toISOString().slice(0, 10) + (fmt === 'PDF' ? '.pdf' : '.xlsx');
      $('#tb-export').prepend(
        '<tr><td class="px-5 py-3.5 font-bold">' + file + '</td><td class="px-3 py-3.5">' + fmt + '</td>' +
        '<td class="px-3 py-3.5 text-muted">Baru saja</td>' +
        '<td class="px-5 py-3.5"><span class="bd s-selesai"><i class="fa-solid fa-circle-check" aria-hidden="true"></i>Selesai</span></td></tr>'
      );
      toast('Menyiapkan unduhan ' + file + ' (demo).');
    });

    var tt;
    function toast(msg) { $('#toast').text(msg).removeClass('hidden'); clearTimeout(tt); tt = setTimeout(function () { $('#toast').addClass('hidden'); }, 3500); }
  });
  </script>
@endpush
