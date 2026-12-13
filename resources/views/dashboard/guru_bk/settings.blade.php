@extends('layouts.staff', ['pageTitle' => 'Pengaturan', 'roleLabel' => 'Guru BK'])

@section('title', 'Pengaturan | LaporBullying')

@section('staff_content')
  <!-- [Header Card Nama Halaman — Gaya Pengaturan] -->
  <section class="card flex flex-col justify-between gap-4 p-5 sm:flex-row sm:items-center">
    <div class="flex items-start gap-4">
      <span class="tile s-diproses"><i class="fa-solid fa-gear" aria-hidden="true"></i></span>
      <div>
        <h2 class="font-heading text-xl font-bold">Pengaturan Guru BK</h2>
        <p class="mt-0.5 text-xs text-muted sm:text-sm">Atur status piket SOS, notifikasi laporan baru, dan preferensi privasi penanganan kasus.</p>
      </div>
    </div>
    <div class="shrink-0 text-left sm:text-right">
      <span class="bd s-selesai"><i class="fa-solid fa-circle-play" aria-hidden="true"></i>Piket Aktif</span>
      <p id="server-time" class="mt-1.5 text-xs text-muted"></p>
    </div>
  </section>

  <!-- [Form Pengaturan] -->
  <form id="form-settings" class="grid grid-cols-1 gap-6 lg:grid-cols-2">
    <div class="card p-6 space-y-4">
      <h3 class="font-heading text-lg font-bold border-b border-line pb-3">Kontak &amp; Piket SOS</h3>
      <div>
        <label for="set-wa" class="lbl">Nomor WhatsApp Piket SOS</label>
        <input id="set-wa" type="tel" class="fld" value="081200000000" placeholder="0812..." required />
        <p class="mt-1 text-xs text-muted">Nomor ini ditampilkan ke siswa pada halaman Darurat SOS.</p>
      </div>
      <div>
        <label for="set-ruang" class="lbl">Lokasi Ruang Konseling</label>
        <input id="set-ruang" type="text" class="fld" value="Ruang Bimbingan Konseling (Lantai 1)" required />
      </div>
      <div>
        <label for="set-jam" class="lbl">Jam Layanan Piket</label>
        <input id="set-jam" type="text" class="fld" value="07.00 – 15.00 WIB" required />
      </div>
    </div>

    <div class="card p-6 space-y-4">
      <h3 class="font-heading text-lg font-bold border-b border-line pb-3">Notifikasi &amp; Privasi</h3>
      <label class="opt-check">
        <input type="checkbox" checked />
        <span><strong>Prioritaskan Kasus Reopen</strong><br><small class="text-muted">Selalu tampilkan kasus berulang di baris paling atas.</small></span>
      </label>
      <label class="opt-check">
        <input type="checkbox" checked />
        <span><strong>Penanda Laporan &gt; 24 Jam</strong><br><small class="text-muted">Beri label kuning jika laporan baru belum ditinjau lebih dari 24 jam.</small></span>
      </label>
      <label class="opt-check">
        <input type="checkbox" checked />
        <span><strong>Sembunyikan Kronologi dari Wali Kelas</strong><br><small class="text-muted">Wali Kelas hanya menerima nama siswa &amp; arahan pemantauan.</small></span>
      </label>
      <div class="pt-2">
        <button type="submit" class="btn bg-primary text-on w-full"><i class="fa-solid fa-floppy-disk" aria-hidden="true"></i>Simpan Pengaturan</button>
      </div>
    </div>
  </form>

  <div id="toast" role="status" aria-live="polite" class="fixed bottom-5 left-1/2 z-[80] hidden max-w-[90vw] -translate-x-1/2 rounded-xl border border-line bg-surface px-4 py-3 text-sm shadow-xl"></div>
@endsection

@push('scripts')
  <script>
  $(function () {
    function updateClock() {
      var now = new Date();
      $('#server-time').text('Waktu server: ' + now.toLocaleDateString('id-ID', { weekday: 'short', day: 'numeric', month: 'short', year: 'numeric' }) + ', ' +
        now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }).replace(':', '.'));
    }
    updateClock(); setInterval(updateClock, 30000);

    $('#form-settings').on('submit', function (e) {
      e.preventDefault();
      toast('Pengaturan Guru BK berhasil disimpan (demo).');
    });

    var tt;
    function toast(msg) { $('#toast').text(msg).removeClass('hidden'); clearTimeout(tt); tt = setTimeout(function () { $('#toast').addClass('hidden'); }, 3500); }
  });
  </script>
@endpush
