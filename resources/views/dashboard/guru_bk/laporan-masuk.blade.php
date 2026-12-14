@extends('layouts.guru_bk', ['pageTitle' => 'Laporan Masuk', 'roleLabel' => 'Guru BK'])

@section('title', 'Laporan Masuk | LaporBullying')

@section('bk_content')
  <!-- [Header Card Nama Halaman] -->
  <section class="card flex flex-col justify-between gap-4 p-5 sm:flex-row sm:items-center">
    <div class="flex items-start gap-4">
      <span class="tile s-diterima"><i class="fa-solid fa-inbox" aria-hidden="true"></i></span>
      <div>
        <h2 class="font-heading text-xl font-bold">Laporan Masuk</h2>
        <p class="mt-0.5 text-xs text-muted sm:text-sm">Tinjau laporan baru dari siswa, perbarui status kasus, dan catat tanggapan langsung ke database.</p>
      </div>
    </div>
  </section>

  <!-- [Filter & Daftar Laporan] -->
  <section class="card overflow-hidden">
    <div class="border-b border-line p-5">
      <form method="GET" action="{{ route('guru.bk.laporan.index') }}" class="flex flex-col justify-between gap-3 lg:flex-row lg:items-center">
        <div class="flex flex-wrap gap-2">
          @foreach (['semua' => 'Semua', 'diterima' => 'Diterima', 'diverifikasi' => 'Diverifikasi', 'diproses' => 'Diproses', 'selesai' => 'Selesai', 'ditolak' => 'Ditolak'] as $val => $label)
            @php $active = ($status ?: 'semua') === $val; @endphp
            <a href="{{ route('guru.bk.laporan.index', ['status' => $val, 'q' => $q]) }}"
               class="btn h-9 px-3 text-xs {{ $active ? 'border border-primary bg-primary text-on' : 'btn-line' }}">
              {{ $label }}
            </a>
          @endforeach
        </div>
        <div class="flex gap-2">
          <input type="text" name="q" value="{{ $q }}" placeholder="Cari nama korban / lokasi..." class="fld w-48 sm:w-56" />
          <button type="submit" class="btn h-10 bg-primary px-4 text-xs text-on">Cari</button>
        </div>
      </form>
    </div>

    <div class="divide-y divide-line">
      @forelse ($laporan as $item)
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
        <div class="space-y-3 p-5 transition hover:bg-soft/30">
          <div class="flex flex-col justify-between gap-2 sm:flex-row sm:items-start">
            <div class="space-y-0.5">
              <span class="text-xs font-bold text-primary">#LPR-{{ str_pad($item->id, 3, '0', STR_PAD_LEFT) }}</span>
              <h3 class="font-heading text-sm font-bold">{{ $item->lokasi_kejadian }} ({{ $item->tanggal_kejadian }})</h3>
              <p class="text-xs text-muted">
                Korban: <strong class="text-text">{{ $item->korban_nama ?? '-' }}</strong> ({{ $item->korban_kelas ?? '-' }}) &bull; Peran Pelapor: {{ $item->peran_pelapor }}
              </p>
            </div>
            <div class="flex shrink-0 items-center gap-2 self-start">
              @php
                $buktiPayload = [
                  'nama' => $item->korban_nama ?? '-',
                  'kelas' => $item->korban_kelas ?? '-',
                  'tanggal' => $item->tanggal_kejadian,
                  'deskripsi' => $item->deskripsi,
                  'files' => $buktiMap[$item->id] ?? [],
                ];
              @endphp
              <button type="button" data-bukti-open data-bukti="{{ json_encode($buktiPayload) }}" class="btn btn-line h-8 px-3 text-xs">
                <i class="fa-regular fa-image" aria-hidden="true"></i>Lihat Bukti ({{ count($buktiMap[$item->id] ?? []) }})
              </button>
              <span class="bd {{ $statusClass }} capitalize">{{ $item->status }}</span>
              <form method="POST" action="{{ route('guru.bk.laporan.destroy', $item->id) }}" onsubmit="return confirm('Hapus laporan #{{ $item->id }} beserta seluruh file buktinya?')" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-bad h-8 px-3 text-xs" title="Hapus Laporan">
                  <i class="fa-solid fa-trash" aria-hidden="true"></i>Hapus
                </button>
              </form>
            </div>
          </div>

          <p class="rounded-xl border border-line bg-bg p-3.5 text-xs leading-relaxed sm:text-sm">{{ $item->deskripsi }}</p>

          <!-- Form Update Status & Catatan Tanggapan -->
          <form method="POST" action="{{ route('guru.bk.laporan.tanggapan', $item->id) }}" onsubmit="const b=this.querySelector('button[type=submit]');if(b.dataset.sent)return false;b.dataset.sent=1;b.disabled=true;b.textContent='Menyimpan...';" class="grid grid-cols-1 gap-2 pt-1 sm:grid-cols-12">
            @csrf
            <select name="status" class="fld sm:col-span-3">
              @foreach (['diterima', 'diverifikasi', 'diproses', 'selesai', 'ditolak'] as $st)
                <option value="{{ $st }}" @selected($item->status === $st)>Status: {{ ucfirst($st) }}</option>
              @endforeach
            </select>
            <input type="text" name="catatan" placeholder="Tulis tanggapan Guru BK..." class="fld sm:col-span-7" />
            <button type="submit" class="btn h-10 bg-primary text-xs text-on sm:col-span-2">Simpan</button>
          </form>
        </div>
      @empty
        <div class="p-8 text-center text-xs text-muted">Tidak ada laporan yang cocok.</div>
      @endforelse
    </div>
  </section>
@endsection

@push('scripts')
  <script src="{{ asset('js/status.js') }}"></script>
@endpush
