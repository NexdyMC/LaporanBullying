@extends('layouts.guru_bk', ['pageTitle' => 'Manajemen Kasus', 'roleLabel' => 'Guru BK'])

@section('title', 'Manajemen Kasus | LaporBullying')

@section('bk_content')
  <!-- [Header Card Nama Halaman] -->
  <section class="card flex flex-col justify-between gap-4 p-5 sm:flex-row sm:items-center">
    <div class="flex items-start gap-4">
      <span class="tile s-diproses"><i class="fa-solid fa-folder-open" aria-hidden="true"></i></span>
      <div>
        <h2 class="font-heading text-xl font-bold">Manajemen Kasus</h2>
        <p class="mt-0.5 text-xs text-muted sm:text-sm">Kelola proses penanganan kasus aktif, pantau timeline, dan catat tindak lanjut langsung ke database.</p>
      </div>
    </div>
    <div class="flex shrink-0 flex-wrap items-center gap-2">
      <span class="bd s-reopen"><i class="fa-solid fa-rotate-left" aria-hidden="true"></i>{{ $jmlReopen }} Reopen</span>
      <a href="{{ route('guru.bk.export.index') }}" class="btn bg-primary text-on">
        <i class="fa-solid fa-file-pdf" aria-hidden="true"></i>Cetak BAP (PDF)
      </a>
    </div>
  </section>

  <!-- [Content Utama 1: Tabel Kasus Aktif (Full Width)] -->
  <section class="card overflow-hidden">
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-line p-5">
      <div>
        <h3 class="font-heading text-lg font-bold">Daftar Kasus Aktif &amp; Reopen</h3>
        <p class="mt-0.5 text-xs text-muted">Pilih salah satu kasus untuk melihat timeline dan mencatat tindak lanjut di bawah.</p>
      </div>
      <div class="flex flex-wrap gap-2">
        @foreach (['semua' => 'Semua', 'reopen' => 'Reopen', 'diproses' => 'Diproses', 'diterima' => 'Diterima', 'diverifikasi' => 'Diverifikasi'] as $val => $label)
          @php $active = ($statusFilter ?: 'semua') === $val; @endphp
          <a href="{{ route('guru.bk.kasus.index', ['status' => $val]) }}"
             class="btn h-10 px-4 text-xs {{ $active ? 'border border-primary bg-primary text-on' : 'btn-line' }}">
            {{ $label }}
          </a>
        @endforeach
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
        <tbody class="divide-y divide-line font-medium">
          @forelse ($kasus as $k)
            @php
              $isSelected = $k['id'] === $selectedId;
              $statusClass = match ($k['status']) {
                'reopen' => 's-reopen',
                'diproses' => 's-diproses',
                'diverifikasi' => 's-ditinjau',
                'diterima' => 's-diterima',
                default => 's-diproses',
              };
              $statusIcon = match ($k['status']) {
                'reopen' => 'fa-rotate-left',
                'diproses' => 'fa-gears',
                'diverifikasi' => 'fa-magnifying-glass',
                'diterima' => 'fa-inbox',
                default => 'fa-gears',
              };
            @endphp
            <tr class="{{ $isSelected ? 'bg-soft/60' : 'hover:bg-soft/40' }}">
              <td class="whitespace-nowrap px-5 py-3.5 font-bold">{{ $k['kode'] }}</td>
              <td class="px-3 py-3.5">{{ $k['korban'] }}</td>
              <td class="px-3 py-3.5">{{ $k['terlapor'] }}</td>
              <td class="px-3 py-3.5">{{ $k['kategori'] }}</td>
              <td class="px-3 py-3.5 text-xs text-muted">{{ $k['tindak_terakhir'] }}</td>
              <td class="px-3 py-3.5">
                <span class="bd {{ $statusClass }} capitalize"><i class="fa-solid {{ $statusIcon }}" aria-hidden="true"></i>{{ $k['status'] }}</span>
              </td>
              <td class="px-5 py-3.5 text-right">
                <a href="{{ route('guru.bk.kasus.index', ['status' => $statusFilter, 'id' => $k['id']]) }}" class="btn btn-line h-9 px-3 text-xs">Kelola</a>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="7" class="px-5 py-8 text-center text-xs text-muted">Belum ada kasus aktif untuk filter ini.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <ul class="divide-y divide-line md:hidden">
      @forelse ($kasus as $k)
        <li class="space-y-2 p-4">
          <div class="flex items-center justify-between gap-2">
            <span class="font-heading font-bold">{{ $k['kode'] }}</span>
            <span class="bd s-diproses capitalize">{{ $k['status'] }}</span>
          </div>
          <p class="text-xs text-muted">{{ $k['kategori'] }} &middot; {{ $k['tindak_terakhir'] }}</p>
          <p class="text-sm">Korban: <b>{{ $k['korban'] }}</b></p>
          <a href="{{ route('guru.bk.kasus.index', ['status' => $statusFilter, 'id' => $k['id']]) }}" class="btn btn-line h-9 w-full text-xs">Kelola Timeline</a>
        </li>
      @empty
        <li class="p-6 text-center text-xs text-muted">Belum ada kasus aktif.</li>
      @endforelse
    </ul>
  </section>

  <!-- [Content Utama 2: Timeline Penanganan (Kiri) + Form Tindak Lanjut (Kanan)] -->
  @php $activeKasus = $kasus->firstWhere('id', $selectedId); @endphp
  @if ($activeKasus)
    <section class="grid grid-cols-1 gap-6 lg:grid-cols-5">
      <!-- Timeline Penanganan -->
      <div class="card p-5 sm:p-6 lg:col-span-3">
        <div class="flex items-center justify-between gap-2 border-b border-line pb-4">
          <div>
            <span class="text-xs font-semibold uppercase tracking-wider text-primary">Timeline Kasus</span>
            <h3 class="font-heading text-lg font-bold">{{ $activeKasus['kode'] }} &mdash; {{ $activeKasus['korban'] }}</h3>
          </div>
          <div class="flex flex-wrap items-center gap-2">
            @php
              $buktiPayload = [
                'nama' => $activeKasus['korban_nama'],
                'kelas' => $activeKasus['korban_kelas'],
                'tanggal' => $activeKasus['tanggal_kejadian'],
                'deskripsi' => $activeKasus['deskripsi'],
                'files' => $activeKasus['bukti'],
              ];
            @endphp
            <button type="button" data-bukti-open data-bukti="{{ json_encode($buktiPayload) }}" class="btn btn-line h-9 px-3 text-xs">
              <i class="fa-regular fa-image" aria-hidden="true"></i>Lihat Bukti ({{ count($activeKasus['bukti']) }})
            </button>
            <span class="bd {{ $activeKasus['status'] === 'reopen' ? 's-reopen' : 's-diproses' }} capitalize">{{ $activeKasus['status'] }}</span>
          </div>
        </div>
        <ol class="mt-5 space-y-0">
          @foreach ($activeKasus['timeline'] as $idx => $item)
            <li class="relative flex gap-4 pb-6 last:pb-0">
              @if (!$loop->last)
                <span class="absolute bottom-0 left-4 top-8 w-px bg-line" aria-hidden="true"></span>
              @endif
              <span class="relative z-10 grid h-8 w-8 shrink-0 place-items-center rounded-full bg-soft text-xs font-bold text-primary">{{ $idx + 1 }}</span>
              <div class="min-w-0 flex-1 rounded-xl border border-line bg-bg p-3.5">
                <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                  <span class="font-heading font-bold text-primary">{{ $item['tahap'] }} ({{ $item['oleh'] }})</span>
                  <span class="text-muted">{{ $item['tgl'] }}</span>
                </div>
                <p class="mt-1 text-xs leading-relaxed sm:text-sm">{{ $item['ket'] }}</p>
              </div>
            </li>
          @endforeach
        </ol>
      </div>

      <!-- Form Catat Tindak Lanjut -->
      <div class="card space-y-4 p-5 sm:p-6 lg:col-span-2">
        <div class="border-b border-line pb-3">
          <h3 class="font-heading text-lg font-bold">Catat Tindak Lanjut</h3>
          <p class="mt-0.5 text-xs text-muted">Tambahkan tindakan resmi Guru BK ke timeline kasus {{ $activeKasus['kode'] }}.</p>
        </div>

        <form method="POST" action="{{ route('guru.bk.kasus.tindak-lanjut', $activeKasus['id']) }}" class="space-y-4">
          @csrf
          <div>
            <label for="tl-jenis" class="lbl">Jenis Tindakan</label>
            <select id="tl-jenis" name="jenis" class="fld" required>
              <option value="Konseling">Konseling</option>
              <option value="Mediasi">Mediasi</option>
              <option value="Panggilan Orang Tua">Panggilan Orang Tua</option>
              <option value="Pembinaan">Pembinaan</option>
              <option value="Sanksi">Sanksi</option>
            </select>
          </div>

          <div>
            <label for="tl-tanggal" class="lbl">Tanggal Tindakan</label>
            <input id="tl-tanggal" name="tanggal" type="date" class="fld" value="{{ date('Y-m-d') }}" required />
          </div>

          <div>
            <label for="tl-catatan" class="lbl">Hasil / Catatan Tindakan</label>
            <textarea id="tl-catatan" name="catatan" rows="3" class="fld" placeholder="Tuliskan hasil konseling, mediasi, atau kesepakatan..." required></textarea>
          </div>

          <button type="submit" class="btn w-full bg-primary text-on">
            <i class="fa-solid fa-plus" aria-hidden="true"></i>Simpan ke Timeline
          </button>
        </form>

        <form method="POST" action="{{ route('guru.bk.kasus.selesai', $activeKasus['id']) }}" onsubmit="return confirm('Tandai kasus {{ $activeKasus['kode'] }} sebagai Selesai?');">
          @csrf
          <button type="submit" class="btn btn-line w-full">
            <i class="fa-solid fa-circle-check text-[rgb(var(--ok))]" aria-hidden="true"></i>Tandai Kasus Selesai
          </button>
        </form>
      </div>
    </section>
  @endif
@endsection
