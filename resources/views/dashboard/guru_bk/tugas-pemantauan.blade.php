@extends('layouts.staff', ['pageTitle' => 'Tugas Pemantauan', 'roleLabel' => 'Guru BK'])

@section('title', 'Tugas Pemantauan | LaporBullying')

@section('staff_content')
  <!-- [Header Card Nama Halaman] -->
  <section class="card flex flex-col justify-between gap-4 p-5 sm:flex-row sm:items-center">
    <div class="flex items-start gap-4">
      <span class="tile s-ditinjau"><i class="fa-solid fa-clipboard-check" aria-hidden="true"></i></span>
      <div>
        <h2 class="font-heading text-xl font-bold">Tugas Pemantauan</h2>
        <p class="mt-0.5 text-xs text-muted sm:text-sm">Tugaskan Wali Kelas untuk memantau kondisi siswa tanpa membuka kronologi maupun bukti rahasia.</p>
      </div>
    </div>
    <div class="shrink-0">
      <span class="bd s-diproses"><i class="fa-solid fa-user-shield" aria-hidden="true"></i>Privasi Terjaga</span>
    </div>
  </section>

  <!-- [Content Utama: Form Penugasan (Kiri) + Tabel Daftar Tugas Pemantauan (Kanan)] -->
  <section class="grid grid-cols-1 gap-6 lg:grid-cols-3">
    <!-- Form Penugasan -->
    <div class="card p-5 sm:p-6 space-y-4">
      <div class="border-b border-line pb-3">
        <h3 class="font-heading text-lg font-bold">Buat Tugas Baru</h3>
        <p class="mt-0.5 text-xs text-muted">Wali Kelas hanya menerima nama siswa &amp; arahan pemantauan.</p>
      </div>

      <form id="form-tugas" class="space-y-4">
        <div>
          <label for="t-kasus" class="lbl">Pilih Kasus</label>
          <select id="t-kasus" class="fld" required>
            <option value="LB-2026-021|Febri Pratama (X RPL 1)|Pak Dedi Kurniawan, S.Kom.">LB-2026-021 — Febri Pratama (X RPL 1)</option>
            <option value="LB-2026-014|Salsa Amelia (XII AKL 2)|Bu Ani Rahmawati, S.Pd.">LB-2026-014 — Salsa Amelia (XII AKL 2)</option>
            <option value="LB-2026-017|M. Rizal (X TKJ 1)|Pak Hendra Wijaya, S.T.">LB-2026-017 — M. Rizal (X TKJ 1)</option>
          </select>
        </div>

        <div>
          <label for="t-wali" class="lbl">Wali Kelas Tujuan</label>
          <input id="t-wali" type="text" class="fld" readonly />
        </div>

        <div>
          <label for="t-instruksi" class="lbl">Arahan Pemantauan</label>
          <textarea id="t-instruksi" rows="3" class="fld" placeholder="Contoh: Pantau interaksi siswa di kelas selama 1 minggu dan laporkan jika ada perubahan sikap." required></textarea>
        </div>

        <button type="submit" class="btn bg-primary text-on w-full"><i class="fa-solid fa-paper-plane" aria-hidden="true"></i>Kirim Tugas ke Wali Kelas</button>
      </form>
    </div>

    <!-- Tabel Daftar Tugas Pemantauan -->
    <div class="card overflow-hidden lg:col-span-2">
      <div class="flex items-center justify-between gap-3 border-b border-line p-5">
        <div>
          <h3 class="font-heading text-lg font-bold">Daftar Tugas &amp; Hasil Pemantauan</h3>
          <p class="mt-0.5 text-xs text-muted">Pantau catatan observasi yang dikirim balik oleh Wali Kelas.</p>
        </div>
      </div>

      <div class="hidden overflow-x-auto md:block">
        <table class="w-full text-left text-sm">
          <thead class="border-b border-line bg-soft/60 text-xs font-bold uppercase tracking-wider text-muted">
            <tr>
              <th scope="col" class="px-5 py-3">Kode</th>
              <th scope="col" class="px-3 py-3">Siswa</th>
              <th scope="col" class="px-3 py-3">Wali Kelas</th>
              <th scope="col" class="px-3 py-3">Hasil Pemantauan</th>
              <th scope="col" class="px-5 py-3">Status</th>
            </tr>
          </thead>
          <tbody id="tb-tugas" class="divide-y divide-line font-medium"></tbody>
        </table>
      </div>
      <ul id="cards-tugas" class="divide-y divide-line md:hidden"></ul>
    </div>
  </section>

  <div id="toast" role="status" aria-live="polite" class="fixed bottom-5 left-1/2 z-[80] hidden max-w-[90vw] -translate-x-1/2 rounded-xl border border-line bg-surface px-4 py-3 text-sm shadow-xl"></div>
@endsection

@push('scripts')
  <script>
  $(function () {
    function esc(s) { return $('<div>').text(s == null ? '' : s).html(); }

    var TUGAS = [
      { kode: 'LB-2026-014', siswa: 'Salsa Amelia (XII AKL 2)', wali: 'Bu Ani Rahmawati, S.Pd.', hasil: 'Siswa terlihat lebih tenang, namun masih duduk terpisah saat istirahat.', st: 'selesai' },
      { kode: 'LB-2026-017', siswa: 'M. Rizal (X TKJ 1)', wali: 'Pak Hendra Wijaya, S.T.', hasil: 'Menunggu laporan observasi dari Wali Kelas.', st: 'ditinjau' }
    ];

    function syncWali() {
      var parts = $('#t-kasus').val().split('|');
      $('#t-wali').val(parts[2] || '');
    }
    syncWali();
    $('#t-kasus').on('change', syncWali);

    function badge(st) {
      return st === 'selesai'
        ? '<span class="bd s-selesai"><i class="fa-solid fa-circle-check" aria-hidden="true"></i>Dilaporkan</span>'
        : '<span class="bd s-ditinjau"><i class="fa-solid fa-hourglass-half" aria-hidden="true"></i>Dipantau</span>';
    }

    function render() {
      $('#tb-tugas').html($.map(TUGAS, function (t) {
        return '<tr class="hover:bg-soft/40">' +
          '<td class="whitespace-nowrap px-5 py-3.5 font-bold">' + esc(t.kode) + '</td>' +
          '<td class="px-3 py-3.5">' + esc(t.siswa) + '</td>' +
          '<td class="px-3 py-3.5 text-xs text-muted">' + esc(t.wali) + '</td>' +
          '<td class="px-3 py-3.5 text-xs">' + esc(t.hasil) + '</td>' +
          '<td class="px-5 py-3.5">' + badge(t.st) + '</td>' +
          '</tr>';
      }).join(''));

      $('#cards-tugas').html($.map(TUGAS, function (t) {
        return '<li class="p-4 space-y-1.5">' +
          '<div class="flex items-center justify-between gap-2"><span class="font-heading font-bold">' + esc(t.kode) + '</span>' + badge(t.st) + '</div>' +
          '<p class="text-sm font-semibold">' + esc(t.siswa) + '</p>' +
          '<p class="text-xs text-muted">Wali: ' + esc(t.wali) + '</p>' +
          '<p class="text-xs leading-relaxed">' + esc(t.hasil) + '</p>' +
          '</li>';
      }).join(''));
    }
    render();

    $('#form-tugas').on('submit', function (e) {
      e.preventDefault();
      var parts = $('#t-kasus').val().split('|');
      var instruksi = $.trim($('#t-instruksi').val());
      if (!instruksi) return;

      TUGAS.unshift({
        kode: parts[0],
        siswa: parts[1],
        wali: parts[2],
        hasil: 'Arahan: ' + instruksi,
        st: 'ditinjau'
      });
      $('#t-instruksi').val('');
      render();
      toast('Tugas pemantauan untuk ' + parts[1] + ' dikirim ke ' + parts[2] + '.');
    });

    var tt;
    function toast(msg) { $('#toast').text(msg).removeClass('hidden'); clearTimeout(tt); tt = setTimeout(function () { $('#toast').addClass('hidden'); }, 3500); }
  });
  </script>
@endpush
