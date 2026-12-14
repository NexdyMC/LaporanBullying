@extends('layouts.guru_bk', ['pageTitle' => 'Konseling & SOS', 'roleLabel' => 'Guru BK'])

@section('title', 'Konseling & SOS | LaporBullying')

@section('bk_content')
  <!-- [Header Card Nama Halaman] -->
  <section class="card flex flex-col justify-between gap-4 p-5 sm:flex-row sm:items-center">
    <div class="flex items-start gap-4">
      <span class="tile s-diproses"><i class="fa-solid fa-comments" aria-hidden="true"></i></span>
      <div>
        <h2 class="font-heading text-xl font-bold">Konseling &amp; Jadwal Piket SOS</h2>
        <p class="mt-0.5 text-xs text-muted sm:text-sm">Atur jadwal sesi konseling siswa dan pantau kontak darurat Guru BK dari database.</p>
      </div>
    </div>
    <div class="shrink-0">
      <span class="bd s-selesai"><i class="fa-solid fa-bell" aria-hidden="true"></i>{{ $guruBkContacts->count() }} Guru BK Terdaftar</span>
    </div>
  </section>

  <!-- [Content Utama: Kalender & Tambah Jadwal (Kiri) + Daftar Jadwal & Kontak SOS (Kanan)] -->
  <section class="grid grid-cols-1 gap-6 lg:grid-cols-3">
    <!-- Kalender Mini + Form Jadwal -->
    <div class="space-y-6">
      <div class="card space-y-3 p-5">
        <div class="flex items-center justify-between">
          <h3 id="cal-month" class="font-heading text-base font-bold">{{ now()->translatedFormat('F Y') }}</h3>
          <span class="text-xs text-muted">Jadwal Konseling</span>
        </div>
        <div class="grid grid-cols-7 gap-1 text-center text-[11px] font-semibold text-muted" style="display:grid;grid-template-columns:repeat(7,minmax(0,1fr));">
          <span>Min</span><span>Sen</span><span>Sel</span><span>Rab</span><span>Kam</span><span>Jum</span><span>Sab</span>
        </div>
        <div id="cal-grid" class="grid grid-cols-7 gap-1 text-center text-xs" style="display:grid;grid-template-columns:repeat(7,minmax(0,1fr));"></div>
      </div>

      <div class="card space-y-4 p-5">
        <h3 class="font-heading text-base font-bold">Tambah Jadwal Konseling</h3>
        <form method="POST" action="{{ route('guru.bk.konseling.store') }}" class="space-y-3">
          @csrf
          <div>
            <label for="j-kasus" class="lbl">Siswa / Kasus</label>
            <select id="j-kasus" name="laporan_id" class="fld" required>
              @forelse ($kasusList as $ks)
                <option value="{{ $ks->id }}">
                  #LPR-{{ str_pad((string) $ks->id, 3, '0', STR_PAD_LEFT) }} &mdash; {{ $ks->korban_nama ?? '-' }} ({{ $ks->korban_kelas ?? '-' }})
                </option>
              @empty
                <option value="">Belum ada data laporan</option>
              @endforelse
            </select>
          </div>
          <div class="grid grid-cols-2 gap-3">
            <div>
              <label for="j-tgl" class="lbl">Tanggal</label>
              <input id="j-tgl" name="tanggal" type="date" class="fld" value="{{ date('Y-m-d') }}" required />
            </div>
            <div>
              <label for="j-jam" class="lbl">Jam</label>
              <input id="j-jam" name="jam" type="time" class="fld" value="09:00" />
            </div>
          </div>
          <div>
            <label for="j-catatan" class="lbl">Catatan / Lokasi</label>
            <textarea id="j-catatan" name="catatan" rows="2" class="fld" placeholder="Contoh: Ruang BK 1 — sesi konseling awal"></textarea>
          </div>
          <button type="submit" class="btn w-full bg-primary text-on" @disabled($kasusList->isEmpty())>
            <i class="fa-solid fa-calendar-plus" aria-hidden="true"></i>Simpan Jadwal
          </button>
        </form>
      </div>
    </div>

    <!-- Daftar Jadwal Konseling & Kontak Piket SOS -->
    <div class="space-y-6 lg:col-span-2">
      <div class="card space-y-4 p-5 sm:p-6">
        <div class="flex items-center justify-between border-b border-line pb-3">
          <h3 class="font-heading text-lg font-bold">Daftar Jadwal Konseling</h3>
          <span class="text-xs font-semibold text-primary">{{ $jadwalList->count() }} jadwal</span>
        </div>
        <ul class="space-y-3">
          @forelse ($jadwalList as $j)
            <li class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-line bg-bg p-4">
              <div class="space-y-0.5">
                <p class="font-heading text-sm font-bold">
                  #LPR-{{ str_pad((string) $j->laporan_id, 3, '0', STR_PAD_LEFT) }} &mdash; {{ $j->korban_nama ?? '-' }} ({{ $j->korban_kelas ?? '-' }})
                </p>
                <p class="text-xs text-muted">
                  <i class="fa-regular fa-calendar mr-1.5 text-primary" aria-hidden="true"></i>{{ $j->tanggal }} &middot; {{ $j->guru_bk_nama ?? 'Guru BK' }}
                </p>
                @if ($j->catatan)
                  <p class="text-xs">{{ $j->catatan }}</p>
                @endif
              </div>
              <span class="bd s-diproses">Terjadwal</span>
            </li>
          @empty
            <li class="rounded-xl border border-line bg-bg p-6 text-center text-xs text-muted">Belum ada jadwal konseling di database.</li>
          @endforelse
        </ul>
      </div>

      <div class="card space-y-3 p-5 sm:p-6">
        <h3 class="font-heading text-base font-bold">
          <i class="fa-solid fa-phone-volume mr-2 text-[rgb(var(--bad))]" aria-hidden="true"></i>Kontak Piket SOS Guru BK
        </h3>
        <div class="divide-y divide-line">
          @forelse ($guruBkContacts as $bk)
            <div class="flex flex-wrap items-center justify-between gap-2 py-2.5 text-xs sm:text-sm">
              <div>
                <p class="font-semibold">{{ $bk->name }}</p>
                <p class="text-xs text-muted">{{ $bk->email }}</p>
              </div>
              <span class="font-heading font-semibold text-primary">{{ $bk->no_telepon ?: 'Belum diisi' }}</span>
            </div>
          @empty
            <p class="py-2 text-xs text-muted">Belum ada akun Guru BK terdaftar.</p>
          @endforelse
        </div>
      </div>
    </div>
  </section>
@endsection

@push('scripts')
  <script>
    $(function () {
      var jadwalDates = @json($jadwalList->pluck('tanggal')->values()->all());
      var now = new Date();
      var y = now.getFullYear(), m = now.getMonth();
      var firstDay = new Date(y, m, 1).getDay();
      var daysInMonth = new Date(y, m + 1, 0).getDate();
      var ymPrefix = y + '-' + String(m + 1).padStart(2, '0') + '-';

      var bookedDays = $.map(jadwalDates, function (d) {
        return d && d.indexOf(ymPrefix) === 0 ? Number(d.split('-')[2]) : null;
      });

      var html = '';
      for (var i = 0; i < firstDay; i++) html += '<span></span>';
      for (var d = 1; d <= daysInMonth; d++) {
        var isToday = d === now.getDate();
        var hasEvent = bookedDays.indexOf(d) > -1;
        var cls = isToday ? 'bg-primary text-on font-bold' : hasEvent ? 'bg-soft text-primary font-semibold' : 'hover:bg-soft/60';
        html += '<span class="grid h-8 place-items-center rounded-lg ' + cls + '">' + d + '</span>';
      }
      $('#cal-grid').html(html);
    });
  </script>
@endpush
