@extends('layouts.guru_bk', ['pageTitle' => 'Dashboard', 'roleLabel' => 'Guru BK'])

@section('title', 'Dashboard Guru BK | LaporBullying')

@section('bk_content')
  <!-- [Header Card Nama Halaman] -->
  <section class="card flex flex-col justify-between gap-4 p-5 sm:flex-row sm:items-center">
    <div class="flex items-start gap-4">
      <span class="tile s-diproses"><i class="fa-solid fa-chart-pie" aria-hidden="true"></i></span>
      <div>
        <h2 class="font-heading text-xl font-bold">Dashboard Guru BK</h2>
        <p class="mt-0.5 text-sm text-smalbold sm:text-sm">Ringkasan laporan masuk dan status penanganan kasus bullying secara langsung dari database.</p>
      </div>
    </div>
    <div class="flex shrink-0 flex-wrap items-center gap-2">
      <a href="{{ route('guru.bk.laporan.index') }}" class="btn bg-primary text-on">
        <i class="fa-solid fa-inbox" aria-hidden="true"></i>Lihat Semua Laporan
      </a>
    </div>
  </section>

  <!-- [Kartu Statistik] -->
  <section class="grid grid-cols-2 gap-4 lg:grid-cols-4">
    <div class="card flex items-center gap-4 p-5">
      <span class="tile s-ditinjau"><i class="fa-solid fa-envelope-open-text" aria-hidden="true"></i></span>
      <div class="min-w-0">
        <p class="truncate text-sm text-smalbold">Laporan Baru</p>
        <p class="font-heading text-2xl font-bold text-[rgb(var(--warn))]">{{ $stats['diterima'] ?? 0 }}</p>
      </div>
    </div>
    <div class="card flex items-center gap-4 p-5">
      <span class="tile s-diproses"><i class="fa-solid fa-gears" aria-hidden="true"></i></span>
      <div class="min-w-0">
        <p class="truncate text-sm text-smalbold">Sedang Diproses</p>
        <p class="font-heading text-2xl font-bold text-primary">{{ $stats['diproses'] ?? 0 }}</p>
      </div>
    </div>
    <div class="card flex items-center gap-4 p-5">
      <span class="tile s-selesai"><i class="fa-solid fa-circle-check" aria-hidden="true"></i></span>
      <div class="min-w-0">
        <p class="truncate text-sm text-smalbold">Selesai</p>
        <p class="font-heading text-2xl font-bold text-[rgb(var(--ok))]">{{ $stats['selesai'] ?? 0 }}</p>
      </div>
    </div>
    <div class="card flex items-center gap-4 p-5">
      <span class="tile s-ditolak"><i class="fa-solid fa-circle-xmark" aria-hidden="true"></i></span>
      <div class="min-w-0">
        <p class="truncate text-sm text-smalbold">Ditolak</p>
        <p class="font-heading text-2xl font-bold text-[rgb(var(--bad))]">{{ $stats['ditolak'] ?? 0 }}</p>
      </div>
    </div>
  </section>

  <!-- [Daftar Laporan Terbaru] -->
  <section class="card overflow-hidden">
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-line p-5">
      <div>
        <h3 class="font-heading text-lg font-bold">Laporan Masuk Terbaru</h3>
        <p class="mt-0.5 text-sm text-smalbold">Laporan dari siswa langsung masuk ke Guru BK tanpa perantara wali kelas.</p>
      </div>
      <a href="{{ route('guru.bk.laporan.index') }}" class="btn btn-line">Lihat Semua</a>
    </div>

    <div class="divide-y divide-line">
      @forelse ($laporanTerbaru as $item)
        @php
          $statusClass = match ($item->status) {
            'diterima' => 's-diterima',
            'diverifikasi', 'ditinjau' => 's-ditinjau',
            'diproses' => 's-diproses',
            'selesai' => 's-selesai',
            'ditolak' => 's-ditolak',
            default => 's-diproses',
          };
        @endphp
        <div class="flex flex-col justify-between gap-3 p-4 transition hover:bg-soft/40 sm:flex-row sm:items-center sm:px-5">
          <div class="min-w-0 space-y-1">
            <div class="font-heading text-sm font-bold">
              #LPR-{{ str_pad($item->id, 3, '0', STR_PAD_LEFT) }} &bull; {{ $item->lokasi_kejadian }}
            </div>
            <div class="text-sm text-smalbold">
              Korban: {{ $item->korban_nama ?? '-' }} ({{ $item->korban_kelas ?? '-' }}) &bull; Tanggal: {{ $item->tanggal_kejadian }}
            </div>
          </div>
          <div class="flex shrink-0 items-center gap-2">
            <span class="bd {{ $statusClass }} capitalize">{{ $item->status }}</span>
            <a href="{{ route('guru.bk.laporan.index') }}" class="btn btn-line h-9 px-3 text-sm">Kelola</a>
          </div>
        </div>
      @empty
        <div class="p-8 text-center text-sm text-smalbold">Belum ada laporan masuk di database.</div>
      @endforelse
    </div>
  </section>
@endsection
