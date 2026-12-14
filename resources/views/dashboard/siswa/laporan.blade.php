@extends('layouts.app')

@section('title', 'Pusat Pelaporan — LaporBullying (SafeVoice)')

@section('content')
  @include('partials.siswa-navbar')

  <main class="max-w-5xl mx-auto px-6 py-8 space-y-8">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div>
        <h1 class="font-head text-2xl font-extrabold">Pusat Pelaporan</h1>
        <p class="text-xs sm:text-sm text-muted mt-1">Mulai laporan baru dengan aman atau pantau laporan yang masih aktif ditangani.</p>
      </div>
      <a href="{{ route('siswa.laporan.create') }}" class="px-5 py-2.5 bg-primary text-on text-xs font-semibold rounded-xl text-center hover:opacity-90 transition">
        <i class="fa-solid fa-plus mr-1.5"></i>Buat Laporan Baru
      </a>
    </div>

    <!-- Pusat Pelaporan: Pilihan Korban / Saksi -->
    <section class="space-y-4">
      <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <a href="{{ route('siswa.laporan.create', ['peran' => 'korban']) }}" class="block bg-surface border border-line hover:border-primary rounded-2xl p-6 transition">
          <div class="flex items-start gap-4">
            <div class="w-11 h-11 rounded-xl bg-soft text-primary flex items-center justify-center shrink-0"><i class="fa-solid fa-user-shield"></i></div>
            <div class="space-y-1">
              <h2 class="font-head text-base font-bold">Lapor sebagai Korban</h2>
              <p class="text-xs text-muted">Saya mengalami tindakan perundungan secara langsung dan membutuhkan bantuan.</p>
              <span class="inline-block pt-2 text-xs font-semibold text-primary">Mulai sebagai Korban →</span>
            </div>
          </div>
        </a>

        <a href="{{ route('siswa.laporan.create', ['peran' => 'saksi']) }}" class="block bg-surface border border-line hover:border-primary rounded-2xl p-6 transition">
          <div class="flex items-start gap-4">
            <div class="w-11 h-11 rounded-xl bg-soft text-primary flex items-center justify-center shrink-0"><i class="fa-solid fa-eye"></i></div>
            <div class="space-y-1">
              <h2 class="font-head text-base font-bold">Lapor sebagai Saksi</h2>
              <p class="text-xs text-muted">Saya melihat teman mengalami perundungan. Identitas pelapor dapat dirahasiakan.</p>
              <span class="inline-block pt-2 text-xs font-semibold text-primary">Mulai sebagai Saksi →</span>
            </div>
          </div>
        </a>
      </div>

      <div class="bg-surface border border-line rounded-2xl p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
        <div>
          <h2 class="font-head text-base font-bold">Persiapan Sebelum Lapor:</h2>
          <span class="text-muted">1. Siapkan minimal 1 bukti (foto/video/chat), 2. Catat tanggal lokasi &amp; kelas pelaku, 3. Identitas dijaga aman oleh Guru BK.</span>
        </div>
        <a href="{{ route('siswa.darurat') }}" class="px-3.5 py-2 border border-line hover:border-primary rounded-xl font-semibold shrink-0 text-center">Darurat SOS</a>
      </div>
    </section>

    <!-- Daftar Laporan Aktif -->
    <section class="space-y-4">
      <div class="flex items-center justify-between">
        <div>
          <h2 class="font-head text-lg font-bold">Laporan Aktif Saya</h2>
          <p class="text-xs text-muted">Menampilkan laporan yang sedang diverifikasi atau diproses.</p>
        </div>
        <a href="{{ route('siswa.riwayat') }}" class="text-xs font-semibold text-primary hover:underline">Lihat Arsip Riwayat →</a>
      </div>

      <div class="space-y-3">
        @forelse ($laporanAktif as $item)
          <div class="bg-surface border border-line rounded-2xl p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="space-y-1">
              <div class="flex items-center gap-2 text-xs">
                <span class="font-bold">#LB-{{ $item->created_at?->format('Y') }}-{{ str_pad((string) $item->id, 3, '0', STR_PAD_LEFT) }}</span>
                <span class="px-2.5 py-0.5 rounded-full bg-soft text-primary font-semibold">{{ ucfirst($item->status) }}</span>
                <span class="text-muted">• {{ $item->tanggal_kejadian?->translatedFormat('d M Y') ?? $item->created_at?->translatedFormat('d M Y') }}</span>
              </div>
              <h3 class="font-head font-bold text-sm">{{ $item->lokasi_kejadian }} — {{ $item->kategori->pluck('nama')->implode(', ') ?: 'Umum' }}</h3>
              <p class="text-xs text-muted">
                Terlapor: {{ $item->terlapor->isNotEmpty() ? $item->terlapor->map(fn ($t) => $t->name.($t->kelas ? " ({$t->kelas->nama_kelas})" : ''))->implode(', ') : 'Tidak diketahui' }}
                • Peran: {{ ucfirst($item->peran_pelapor) }}
              </p>
            </div>
            <a href="{{ route('siswa.riwayat') }}" class="px-4 py-2 text-xs font-semibold border border-line hover:border-primary rounded-xl text-center shrink-0">Lihat Detail →</a>
          </div>
        @empty
          <div class="bg-surface border border-dashed border-line rounded-2xl p-6 text-center text-xs text-muted">
            Belum ada laporan aktif saat ini.
          </div>
        @endforelse
      </div>
    </section>

  </main>
@endsection
