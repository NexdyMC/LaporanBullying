@extends('layouts.guru_bk', ['pageTitle' => 'Tugas Pemantauan', 'roleLabel' => 'Guru BK'])

@section('title', 'Tugas Pemantauan | LaporBullying')

@section('bk_content')
  <!-- [Header Card Nama Halaman] -->
  <section class="card flex flex-col justify-between gap-4 p-5 sm:flex-row sm:items-center">
    <div class="flex items-start gap-4">
      <span class="tile s-ditinjau"><i class="fa-solid fa-clipboard-check" aria-hidden="true"></i></span>
      <div>
        <h2 class="font-heading text-xl font-bold">Tugas Pemantauan</h2>
        <p class="mt-0.5 text-xs text-muted sm:text-sm">Catat hasil pemantauan siswa dan hasil koordinasi Guru BK dengan wali kelas (via WhatsApp atau tatap muka).</p>
      </div>
    </div>
    <div class="shrink-0">
      <span class="bd s-diproses"><i class="fa-solid fa-user-shield" aria-hidden="true"></i>Dikelola Guru BK</span>
    </div>
  </section>

  <!-- [Content Utama: Form Catatan (Kiri) + Tabel Riwayat Pemantauan (Kanan)] -->
  <section class="grid grid-cols-1 gap-6 lg:grid-cols-3">
    <!-- Form Catatan Pemantauan -->
    <div class="card space-y-4 p-5 sm:p-6">
      <div class="border-b border-line pb-3">
        <h3 class="font-heading text-lg font-bold">Catat Pemantauan Baru</h3>
        <p class="mt-0.5 text-xs text-muted">Data langsung tersimpan ke tabel <code>tindak_lanjut</code>.</p>
      </div>

      <form method="POST" action="{{ route('guru.bk.pemantauan.store') }}" class="space-y-4">
        @csrf
        <div>
          <label for="p-kasus" class="lbl">Pilih Kasus</label>
          <select id="p-kasus" name="laporan_id" class="fld" required>
            @forelse ($kasusList as $ks)
              <option value="{{ $ks->id }}">
                #LPR-{{ str_pad((string) $ks->id, 3, '0', STR_PAD_LEFT) }} &mdash; {{ $ks->korban_nama ?? '-' }} ({{ $ks->korban_kelas ?? '-' }})
              </option>
            @empty
              <option value="">Belum ada data laporan</option>
            @endforelse
          </select>
        </div>

        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-1">
          <div>
            <label for="p-jenis" class="lbl">Jenis Catatan</label>
            <select id="p-jenis" name="jenis" class="fld" required>
              <option value="Pemantauan">Pemantauan Langsung</option>
              <option value="Koordinasi WA">Koordinasi WA Wali Kelas</option>
            </select>
          </div>

          <div>
            <label for="p-tgl" class="lbl">Tanggal</label>
            <input id="p-tgl" name="tanggal" type="date" class="fld" value="{{ date('Y-m-d') }}" required />
          </div>
        </div>

        <div>
          <label for="p-catatan" class="lbl">Hasil Pemantauan / Koordinasi</label>
          <textarea id="p-catatan" name="catatan" rows="3" class="fld" placeholder="Contoh: Sudah koordinasi via WA dengan wali kelas, siswa terlihat lebih tenang minggu ini." required></textarea>
        </div>

        <button type="submit" class="btn w-full bg-primary text-on" @disabled($kasusList->isEmpty())>
          <i class="fa-solid fa-floppy-disk" aria-hidden="true"></i>Simpan Catatan
        </button>
      </form>
    </div>

    <!-- Tabel Daftar Pemantauan -->
    <div class="card overflow-hidden lg:col-span-2">
      <div class="flex items-center justify-between gap-3 border-b border-line p-5">
        <div>
          <h3 class="font-heading text-lg font-bold">Riwayat Pemantauan &amp; Koordinasi</h3>
          <p class="mt-0.5 text-xs text-muted">Seluruh catatan observasi dan komunikasi yang direkam oleh Guru BK.</p>
        </div>
        <span class="text-xs font-semibold text-primary">{{ $pemantauanList->count() }} catatan</span>
      </div>

      <div class="hidden overflow-x-auto md:block">
        <table class="w-full text-left text-sm">
          <thead class="border-b border-line bg-soft/60 text-xs font-bold uppercase tracking-wider text-muted">
            <tr>
              <th scope="col" class="px-5 py-3">Kode</th>
              <th scope="col" class="px-3 py-3">Siswa</th>
              <th scope="col" class="px-3 py-3">Jenis</th>
              <th scope="col" class="px-3 py-3">Hasil Pemantauan</th>
              <th scope="col" class="px-5 py-3">Tanggal</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-line font-medium">
            @forelse ($pemantauanList as $item)
              <tr class="hover:bg-soft/40">
                <td class="whitespace-nowrap px-5 py-3.5 font-bold">#LPR-{{ str_pad((string) $item->laporan_id, 3, '0', STR_PAD_LEFT) }}</td>
                <td class="px-3 py-3.5">
                  <div>{{ $item->korban_nama ?? '-' }}</div>
                  <div class="text-xs text-muted">{{ $item->korban_kelas ?? '-' }}</div>
                </td>
                <td class="px-3 py-3.5">
                  <span class="bd {{ $item->jenis === 'Koordinasi WA' ? 's-selesai' : 's-diproses' }}">{{ $item->jenis }}</span>
                </td>
                <td class="px-3 py-3.5 text-xs leading-relaxed">{{ $item->catatan }}</td>
                <td class="whitespace-nowrap px-5 py-3.5 text-xs text-muted">{{ $item->tanggal }}</td>
              </tr>
            @empty
              <tr>
                <td colspan="5" class="px-5 py-8 text-center text-xs text-muted">Belum ada catatan pemantauan atau koordinasi di database.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      <ul class="divide-y divide-line md:hidden">
        @forelse ($pemantauanList as $item)
          <li class="space-y-1.5 p-4">
            <div class="flex items-center justify-between gap-2">
              <span class="font-heading font-bold">#LPR-{{ str_pad((string) $item->laporan_id, 3, '0', STR_PAD_LEFT) }}</span>
              <span class="bd {{ $item->jenis === 'Koordinasi WA' ? 's-selesai' : 's-diproses' }}">{{ $item->jenis }}</span>
            </div>
            <p class="text-sm font-semibold">{{ $item->korban_nama ?? '-' }} ({{ $item->korban_kelas ?? '-' }})</p>
            <p class="text-xs text-muted">{{ $item->catatan }}</p>
            <p class="text-[11px] text-muted">{{ $item->tanggal }} &bull; {{ $item->guru_bk_nama ?? 'Guru BK' }}</p>
          </li>
        @empty
          <li class="p-6 text-center text-xs text-muted">Belum ada catatan pemantauan.</li>
        @endforelse
      </ul>
    </div>
  </section>
@endsection
