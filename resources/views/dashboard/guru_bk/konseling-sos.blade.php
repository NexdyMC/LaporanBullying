@extends('layouts.guru_bk', ['pageTitle' => 'Log SOS', 'roleLabel' => 'Guru BK'])

@section('title', 'Log SOS | LaporBullying')

@section('bk_content')
  @php
    $totalSos = $sosLogs->count();
    $aktifSos = $sosLogs->where('status', 'aktif')->count();
    $selesaiSos = $sosLogs->where('status', 'selesai')->count();
  @endphp

  <!-- [Header Card] -->
  <section class="card flex flex-col justify-between gap-4 p-5 sm:flex-row sm:items-center">
    <div class="flex items-start gap-4">
      <span class="tile s-ditolak"><i class="fa-solid fa-bell" aria-hidden="true"></i></span>
      <div>
        <h2 class="font-heading text-xl font-bold">Riwayat Log SOS</h2>
        <p class="mt-0.5 text-xs text-muted sm:text-sm">Catatan seluruh peringatan darurat SOS dari siswa beserta lokasi dan status penanganannya.</p>
      </div>
    </div>
    <div class="flex shrink-0 flex-wrap items-center gap-2">
      <span class="rounded-full border border-line bg-bg px-3 py-1.5 text-xs font-semibold">
        Total: {{ $totalSos }}
      </span>
      <span class="rounded-full border border-[rgb(var(--bad)/.4)] bg-[rgb(var(--bad)/.12)] px-3 py-1.5 text-xs font-semibold text-[rgb(var(--bad))]">
        Aktif: {{ $aktifSos }}
      </span>
      <span class="rounded-full border border-[rgb(var(--ok)/.4)] bg-[rgb(var(--ok)/.12)] px-3 py-1.5 text-xs font-semibold text-[rgb(var(--ok))]">
        Selesai: {{ $selesaiSos }}
      </span>
    </div>
  </section>

  <!-- [Tabel Log SOS] -->
  <section class="card overflow-hidden">
    <div class="flex flex-col gap-3 border-b border-line p-5 sm:flex-row sm:items-center sm:justify-between">
      <div>
        <h3 class="font-heading text-base font-bold">Daftar Peringatan Darurat</h3>
        <p class="text-xs text-muted">Diurutkan dari kejadian paling baru.</p>
      </div>
      <div class="relative w-full sm:w-64">
        <i class="fa-solid fa-magnifying-glass pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-xs text-muted" aria-hidden="true"></i>
        <input id="sos-search" type="search" placeholder="Cari siswa, kelas, lokasi..." class="fld pl-9 text-xs" />
      </div>
    </div>

    <div class="overflow-x-auto">
      <table class="w-full text-left text-xs sm:text-sm">
        <thead class="border-b border-line bg-bg/60 text-[11px] uppercase tracking-wider text-muted">
          <tr>
            <th class="px-4 py-3 font-semibold">#</th>
            <th class="px-4 py-3 font-semibold">Siswa</th>
            <th class="px-4 py-3 font-semibold">Kelas</th>
            <th class="px-4 py-3 font-semibold">Lokasi</th>
            <th class="px-4 py-3 font-semibold">Status</th>
            <th class="px-4 py-3 font-semibold">Diakhiri Oleh</th>
            <th class="px-4 py-3 font-semibold">Waktu Dikirim</th>
            <th class="px-4 py-3 font-semibold">Waktu Selesai</th>
          </tr>
        </thead>
        <tbody id="sos-tbody" class="divide-y divide-line">
          @forelse ($sosLogs as $idx => $log)
            @php
              $isAktif = $log->status === 'aktif';
              $siswaNama = $log->user?->name ?? 'Siswa';
              $siswaKelas = $log->user?->kelas?->nama_kelas ?? '-';
              $lokasi = $log->lokasi ?: 'Lokasi belum dipilih';
              $diakhiri = $log->diakhiriOleh?->name ?? ($isAktif ? '-' : 'Sistem');
            @endphp
            <tr class="sos-row hover:bg-bg/50 transition" data-search="{{ strtolower($siswaNama . ' ' . $siswaKelas . ' ' . $lokasi . ' ' . $log->status) }}">
              <td class="px-4 py-3 font-mono text-xs text-muted">{{ $idx + 1 }}</td>
              <td class="px-4 py-3 font-semibold text-ink">{{ $siswaNama }}</td>
              <td class="px-4 py-3 text-muted">{{ $siswaKelas }}</td>
              <td class="px-4 py-3">
                <span class="inline-flex items-center gap-1.5 text-ink">
                  <i class="fa-solid fa-location-dot text-xs text-[rgb(var(--bad))]" aria-hidden="true"></i>
                  {{ $lokasi }}
                </span>
              </td>
              <td class="px-4 py-3">
                @if ($isAktif)
                  <span class="inline-flex items-center gap-1.5 rounded-full bg-[rgb(var(--bad)/.15)] px-2.5 py-1 text-[11px] font-bold text-[rgb(var(--bad))]">
                    <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-[rgb(var(--bad))]"></span>Aktif
                  </span>
                @else
                  <span class="inline-flex items-center gap-1.5 rounded-full bg-[rgb(var(--ok)/.15)] px-2.5 py-1 text-[11px] font-bold text-[rgb(var(--ok))]">
                    <i class="fa-solid fa-check text-[10px]" aria-hidden="true"></i>Selesai
                  </span>
                @endif
              </td>
              <td class="px-4 py-3 text-muted">{{ $diakhiri }}</td>
              <td class="px-4 py-3 text-xs text-muted">{{ $log->created_at?->format('d M Y, H:i') ?? '-' }}</td>
              <td class="px-4 py-3 text-xs text-muted">{{ $log->ended_at?->format('d M Y, H:i') ?? '-' }}</td>
            </tr>
          @empty
            <tr>
              <td colspan="8" class="px-4 py-10 text-center text-sm text-muted">
                Belum ada riwayat peringatan SOS di database.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </section>
@endsection

@push('scripts')
<script>
  $(function () {
    $('#sos-search').on('input', function () {
      var q = $.trim($(this).val()).toLowerCase();
      $('#sos-tbody .sos-row').each(function () {
        var text = $(this).data('search') || '';
        $(this).toggle(!q || text.indexOf(q) !== -1);
      });
    });
  });
</script>
@endpush
