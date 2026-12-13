@extends('layouts.staff', ['pageTitle' => 'Dashboard Kepala Sekolah', 'roleLabel' => 'Kepala Sekolah'])

@section('title', 'Dashboard Kepala Sekolah | LaporBullying')

@section('staff_content')
  <section class="card flex flex-col justify-between gap-4 p-5 sm:flex-row sm:items-center">
    <div class="flex items-start gap-4">
      <span class="tile s-diproses"><i class="fa-solid fa-school" aria-hidden="true"></i></span>
      <div>
        <h2 class="font-heading text-xl font-bold">Ringkasan Eksekutif Sekolah</h2>
        <p class="mt-0.5 text-xs text-muted sm:text-sm">Pantau tren laporan perundungan, tingkat penyelesaian kasus, dan evaluasi keamanan sekolah.</p>
      </div>
    </div>
    <a href="{{ route('sekolah.laporan.index') }}" class="btn bg-primary text-on shrink-0"><i class="fa-solid fa-file-lines" aria-hidden="true"></i>Lihat Rekap Laporan</a>
  </section>

  <section class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">
    <div class="card s-diterima p-6">
      <div class="flex items-start justify-between gap-3">
        <div><p class="text-xs font-semibold uppercase tracking-wider text-muted">Total Laporan</p><p class="mt-2 font-heading text-4xl font-extrabold" style="color:rgb(var(--c))">24</p><p class="mt-1 text-xs text-muted">Semester ini</p></div>
        <span class="tile"><i class="fa-solid fa-folder-open" aria-hidden="true"></i></span>
      </div>
    </div>
    <div class="card s-diproses p-6">
      <div class="flex items-start justify-between gap-3">
        <div><p class="text-xs font-semibold uppercase tracking-wider text-muted">Sedang Ditangani</p><p class="mt-2 font-heading text-4xl font-extrabold" style="color:rgb(var(--c))">4</p><p class="mt-1 text-xs text-muted">Oleh Guru BK</p></div>
        <span class="tile"><i class="fa-solid fa-gears" aria-hidden="true"></i></span>
      </div>
    </div>
    <div class="card s-selesai p-6">
      <div class="flex items-start justify-between gap-3">
        <div><p class="text-xs font-semibold uppercase tracking-wider text-muted">Kasus Selesai</p><p class="mt-2 font-heading text-4xl font-extrabold" style="color:rgb(var(--c))">18</p><p class="mt-1 text-xs text-muted">75% tuntas</p></div>
        <span class="tile"><i class="fa-solid fa-circle-check" aria-hidden="true"></i></span>
      </div>
    </div>
    <div class="card s-reopen p-6">
      <div class="flex items-start justify-between gap-3">
        <div><p class="text-xs font-semibold uppercase tracking-wider text-muted">Kasus Reopen</p><p class="mt-2 font-heading text-4xl font-extrabold" style="color:rgb(var(--c))">2</p><p class="mt-1 text-xs text-muted">Perlu perhatian</p></div>
        <span class="tile"><i class="fa-solid fa-rotate-left" aria-hidden="true"></i></span>
      </div>
    </div>
  </section>

  <section class="grid grid-cols-1 gap-6 lg:grid-cols-3">
    <div class="card p-5 sm:p-6 lg:col-span-2">
      <h3 class="font-heading text-lg font-bold">Tren Laporan Bulanan</h3>
      <p class="text-xs text-muted">Jumlah laporan masuk 6 bulan terakhir</p>
      <div class="relative mt-4 h-64 w-full"><canvas id="c-sek-tren"></canvas></div>
    </div>
    <div class="card p-5 sm:p-6">
      <h3 class="font-heading text-lg font-bold">Sebaran Kategori</h3>
      <p class="text-xs text-muted">Semester Ganjil 2026/2027</p>
      <div class="relative mt-4 h-64 w-full"><canvas id="c-sek-kat"></canvas></div>
    </div>
  </section>
@endsection

@push('scripts')
  <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
  <script>
  $(function () {
    function rgb(v, a) {
      var p = getComputedStyle(document.documentElement).getPropertyValue(v).trim().split(/\s+/).join(',');
      return a == null ? 'rgb(' + p + ')' : 'rgba(' + p + ',' + a + ')';
    }
    var c1 = null, c2 = null;
    function build() {
      if (typeof Chart === 'undefined') return;
      if (c1) c1.destroy(); if (c2) c2.destroy();
      Chart.defaults.font.family = "'Inter', sans-serif";
      Chart.defaults.color = rgb('--muted');
      c1 = new Chart($('#c-sek-tren')[0], {
        type: 'bar',
        data: { labels: ['Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'], datasets: [{ label: 'Laporan', data: [3, 5, 4, 6, 4, 2], backgroundColor: rgb('--primary', .85), borderRadius: 8, maxBarThickness: 44 }] },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { x: { grid: { display: false } }, y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: rgb('--line') } } } }
      });
      c2 = new Chart($('#c-sek-kat')[0], {
        type: 'doughnut',
        data: { labels: ['Verbal', 'Siber', 'Fisik', 'Sosial', 'Pemalakan'], datasets: [{ data: [8, 6, 5, 3, 2], backgroundColor: ['#2dd4bf', '#22d3ee', '#fbbf24', '#f87171', '#a78bfa'], borderWidth: 0 }] },
        options: { responsive: true, maintainAspectRatio: false, cutout: '62%', plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 8, padding: 12 } } } }
      });
    }
    build();
    $('.theme-toggle').on('click', function () { setTimeout(build, 50); });
  });
  </script>
@endpush
