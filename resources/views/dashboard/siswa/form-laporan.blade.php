@extends('layouts.app')

@section('title', 'Buat Laporan | LaporBullying')

@section('content')
  <button type="button" class="theme-toggle fixed right-4 top-4 z-50 grid h-10 w-10 place-items-center rounded-xl border border-line bg-surface text-muted transition hover:text-text"
          aria-label="Ganti ke mode terang" aria-pressed="true">
    <i class="fa-solid fa-sun hidden dark:inline" aria-hidden="true"></i>
    <i class="fa-solid fa-moon dark:hidden" aria-hidden="true"></i>
  </button>

  <main class="mx-auto min-h-screen max-w-xl px-5 py-16">

    <div id="wizard">
      <h1 class="font-heading text-2xl font-semibold tracking-tight">Buat Laporan</h1>
      <p id="st-label" class="mt-2 text-sm text-muted" aria-live="polite">Langkah 1 dari 4</p>
      <div id="bar" class="mt-2 grid grid-cols-4 gap-1.5" aria-hidden="true">
        <span class="h-1 rounded bg-primary"></span><span class="h-1 rounded bg-line"></span><span class="h-1 rounded bg-line"></span><span class="h-1 rounded bg-line"></span>
      </div>

      <form id="form" method="POST" action="{{ route('siswa.laporan.store') }}" enctype="multipart/form-data" novalidate class="mt-8">
        @csrf

        @if ($errors->any())
          <div class="mb-6 rounded-xl border p-4 text-sm" style="border-color: rgb(var(--bad)); color: rgb(var(--bad)); background: rgb(var(--bad) / .10);" role="alert">
            <p class="font-semibold mb-1"><i class="fa-solid fa-circle-exclamation mr-1.5"></i>Periksa kembali data laporanmu:</p>
            <ul class="list-disc pl-5 space-y-0.5 text-xs">
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <!-- Langkah 1 -->
        <fieldset class="step" data-step="1">
          <legend class="sr-only">Langkah 1: peran</legend>
          <h2 class="step-h font-heading text-xl font-semibold" tabindex="-1">Kamu sebagai apa dalam kejadian ini?</h2>
          <p class="mt-1 text-sm text-muted">Semua isian wajib diisi.</p>

          <div class="cards mt-5" role="radiogroup" aria-label="Peran" aria-describedby="peran-error">
            <label class="card-opt"><input type="radio" name="peran" value="Korban" @checked(strtolower(old('peran', request('peran', ''))) === 'korban') /><span class="card-ico"><i class="fa-solid fa-heart-crack" aria-hidden="true"></i></span><b>Korban</b><small>Aku mengalami perundungan</small></label>
            <label class="card-opt"><input type="radio" name="peran" value="Saksi" @checked(strtolower(old('peran', request('peran', ''))) === 'saksi') /><span class="card-ico"><i class="fa-solid fa-eye" aria-hidden="true"></i></span><b>Saksi</b><small>Aku melihat kejadiannya</small></label>
          </div>
          <p id="peran-error" class="err hidden"></p>

          <div id="korban-box" class="mt-5 hidden grid gap-4 sm:grid-cols-[2fr_1fr]">
            <div><label for="korban_nama" class="lbl">Nama korban</label><input id="korban_nama" name="korban_nama" type="text" class="fld" maxlength="80" autocomplete="off" aria-describedby="korban_nama-error" /><p id="korban_nama-error" class="err hidden"></p></div>
            <div><label for="korban_kelas" class="lbl">Kelas korban</label>
              <select id="korban_kelas" name="korban_kelas" class="fld" aria-describedby="korban_kelas-error">
                <option value="">Pilih kelas</option>
                @foreach ($kelasList as $kelas)
                  <option value="{{ $kelas->nama_kelas }}" @selected(old('korban_kelas') === $kelas->nama_kelas)>{{ $kelas->nama_kelas }}</option>
                @endforeach
              </select>
              <p id="korban_kelas-error" class="err hidden"></p>
            </div>
          </div>

          <label class="opt-check mt-6"><input type="checkbox" name="rahasia" checked /><span>Rahasiakan identitasku dari pelaku</span></label>
        </fieldset>

        <!-- Langkah 2 -->
        <fieldset class="step hidden" data-step="2">
          <legend class="sr-only">Langkah 2: tanggal dan lokasi</legend>
          <h2 class="step-h font-heading text-xl font-semibold" tabindex="-1">Kapan dan di mana kejadiannya?</h2>
          <div class="mt-5 space-y-4">
            <div><label for="tanggal" class="lbl">Tanggal kejadian</label><input id="tanggal" name="tanggal" type="date" class="fld" aria-describedby="tanggal-error" /><p id="tanggal-error" class="err hidden"></p></div>
            <div>
              <label for="lokasi" class="lbl">Lokasi kejadian</label>
              <select id="lokasi" name="lokasi" class="fld" aria-describedby="lokasi-error">
                <option value="">Pilih lokasi</option>
                <option>Ruang kelas</option><option>Kantin</option><option>Kopsis</option><option>Gudang</option><option>Lapangan</option>
                <option>Toilet</option><option>Perpustakaan</option><option>Laboratorium</option><option>Koridor atau tangga</option><option>Parkiran</option>
                <option>Grup chat atau media sosial</option><option value="Lainnya">Lainnya (tulis sendiri)</option>
              </select>
              <p id="lokasi-error" class="err hidden"></p>
            </div>
            <div id="lokasi-lain-box" class="hidden">
              <label for="lokasi_lain" class="lbl">Tulis lokasi kejadian</label>
              <input id="lokasi_lain" name="lokasi_lain" type="text" class="fld" maxlength="100" placeholder="Contoh: Depan gerbang, bengkel jurusan" autocomplete="off" aria-describedby="lokasi_lain-error" />
              <p id="lokasi_lain-error" class="err hidden"></p>
            </div>
          </div>
        </fieldset>

        <!-- Langkah 3 -->
        <fieldset class="step hidden" data-step="3">
          <legend class="sr-only">Langkah 3: kategori dan terlapor</legend>
          <h2 class="step-h font-heading text-xl font-semibold" tabindex="-1">Jenis perundungan dan terlapor</h2>
          <div id="kategori-box" class="cards mt-5" role="radiogroup" aria-label="Kategori perundungan" aria-describedby="kategori-error"></div>
          <p id="kategori-error" class="err hidden"></p>

          <div class="mt-6 space-y-4">
            <div class="grid gap-4 sm:grid-cols-[2fr_1fr]">
              <div><label for="terlapor_nama" class="lbl">Nama terlapor (orang yang membully)</label><input id="terlapor_nama" name="terlapor_nama" type="text" class="fld" maxlength="80" autocomplete="off" aria-describedby="terlapor_nama-error" /><p id="terlapor_nama-error" class="err hidden"></p></div>
              <div><label for="terlapor_kelas" class="lbl">Kelas terlapor</label>
                <select id="terlapor_kelas" name="terlapor_kelas" class="fld" aria-describedby="terlapor_kelas-error">
                  <option value="">Pilih kelas</option>
                  @foreach ($kelasList as $kelas)
                    <option value="{{ $kelas->nama_kelas }}" @selected(old('terlapor_kelas') === $kelas->nama_kelas)>{{ $kelas->nama_kelas }}</option>
                  @endforeach
                </select>
                <p id="terlapor_kelas-error" class="err hidden"></p>
              </div>
            </div>
            <p class="text-xs text-muted">Nama dan kelas membantu Guru BK memastikan orang yang dimaksud.</p>
            <label class="opt-check"><input type="checkbox" id="tidak-tahu" name="terlapor_tidak_diketahui" /><span>Aku tidak tahu nama atau kelas terlapor</span></label>
          </div>
        </fieldset>

        <!-- Langkah 4 -->
        <fieldset class="step hidden" data-step="4">
          <legend class="sr-only">Langkah 4: bukti dan kronologi</legend>
          <h2 class="step-h font-heading text-xl font-semibold" tabindex="-1">Bukti dan kronologi</h2>

          <div class="mt-5">
            <span class="lbl">Bukti (minimal 1)</span>
            <label id="dz" class="dz" for="bukti">
              <i class="fa-solid fa-cloud-arrow-up mb-2 block text-2xl" aria-hidden="true"></i>
              Tarik file ke sini atau klik untuk memilih<br /><small><span id="dz-types"></span> Maksimal 5 file, masing-masing 25 MB.</small>
              <input id="bukti" name="bukti[]" type="file" class="sr-only" multiple aria-describedby="bukti-error" />
            </label>
            <p id="bukti-error" class="err hidden"></p>
            <ul id="file-list" class="mt-3 space-y-2"></ul>
          </div>

          <div class="mt-6">
            <label for="kronologi" class="lbl">Kronologi kejadian</label>
            <textarea id="kronologi" name="kronologi" rows="6" maxlength="2000" class="fld" placeholder="Ceritakan apa yang terjadi, siapa yang terlibat, dan bagaimana kejadiannya." aria-describedby="kronologi-error kronologi-count"></textarea>
            <div class="flex justify-between gap-3"><p id="kronologi-error" class="err hidden"></p><p id="kronologi-count" class="ml-auto mt-1.5 text-xs text-muted">0/2000</p></div>
          </div>
        </fieldset>

        <div class="mt-8 flex items-center justify-between gap-3">
          <button type="button" id="back" class="btn border border-line bg-surface hover:bg-soft">Batal</button>
          <button type="submit" id="next" class="btn bg-primary text-on transition hover:brightness-110">Lanjut</button>
        </div>
      </form>
    </div>

    <!-- Setelah terkirim -->
    <section id="done" class="hidden" tabindex="-1" aria-labelledby="done-h">
      <h1 id="done-h" class="font-heading text-2xl font-semibold tracking-tight"><i class="fa-solid fa-circle-check mr-2 text-primary" aria-hidden="true"></i>Laporan terkirim</h1>
      <p class="mt-3 text-sm leading-relaxed text-muted">Terima kasih sudah berani melapor. Laporanmu diterima dan akan ditinjau oleh Guru BK.</p>
      <dl class="mt-6 grid grid-cols-2 gap-3 text-sm">
        <div class="rounded-lg border border-line bg-surface px-4 py-3"><dt class="text-xs text-muted">Kode laporan</dt><dd id="kode" class="font-semibold"></dd></div>
        <div class="rounded-lg border border-line bg-surface px-4 py-3"><dt class="text-xs text-muted">Status</dt><dd class="font-semibold">Diterima</dd></div>
      </dl>
      <div class="mt-8 flex flex-wrap gap-3">
        <a href="{{ route('siswa.riwayat') }}" class="btn inline-flex items-center bg-primary text-on hover:brightness-110">Lihat riwayat</a>
        <a href="{{ route('siswa.home') }}" class="btn inline-flex items-center border border-line bg-surface hover:bg-soft">Kembali ke Home</a>
      </div>
    </section>
  </main>
@endsection

@push('scripts')
  <script>
    $(function () {
      var step = 1, files = [], sent = false, dirty = false;
      var MAX_FILES = 5, MAX_MB = 25;
      var ALLOW_AUDIO = false;
      var KATEGORI_META = {
        'fisik': ['fa-hand-fist', 'Dipukul, didorong, atau disakiti'],
        'verbal': ['fa-bullhorn', 'Dihina, diejek, atau diancam'],
        'sosial': ['fa-user-slash', 'Dikucilkan atau digosipkan'],
        'siber': ['fa-mobile-screen-button', 'Lewat chat atau media sosial'],
        'pemalakan': ['fa-coins', 'Dipaksa memberi uang atau barang'],
        'pelecehan': ['fa-triangle-exclamation', 'Perlakuan atau ucapan tidak pantas']
      };
      var KATEGORI_DB = @json($kategoriList->pluck('nama')->values());

      $('#kategori-box').html($.map(KATEGORI_DB, function (nama) {
        var key = nama.toLowerCase().split(/[ \/ (]/)[0];
        var meta = KATEGORI_META[key] || ['fa-tag', 'Kategori perundungan'];
        return '<label class="card-opt"><input type="radio" name="kategori" value="' + $('<div>').text(nama).html() + '" /><span class="card-ico"><i class="fa-solid ' + meta[0] + '" aria-hidden="true"></i></span><b>' + $('<div>').text(nama).html() + '</b><small>' + meta[1] + '</small></label>';
      }).join(''));

      $('#bukti').attr('accept', 'image/*,video/*' + (ALLOW_AUDIO ? ',audio/*' : '') + ',.pdf,.doc,.docx');
      $('#dz-types').text(ALLOW_AUDIO ? 'Foto, video, audio, atau dokumen.' : 'Foto, video, atau dokumen.');

      function val(id) { return $.trim($('#' + id).val()); }
      function setErr(id, msg) {
        var $e = $('#' + id + '-error'), $i = $('#' + id);
        if (msg) { $e.text(msg).removeClass('hidden'); $i.addClass('is-invalid').attr('aria-invalid', 'true'); }
        else { $e.addClass('hidden').text(''); $i.removeClass('is-invalid').removeAttr('aria-invalid'); }
      }
      function today() { var d = new Date(); return d.getFullYear() + '-' + ('0' + (d.getMonth() + 1)).slice(-2) + '-' + ('0' + d.getDate()).slice(-2); }
      $('#tanggal').attr('max', today()).val(today());
      try { if (localStorage.getItem('rahasia') === '0') $('input[name=rahasia]').prop('checked', false); } catch (e) {}

      var validators = {
        1: function () {
          var errs = [], peran = $('input[name=peran]:checked').val();
          if (!peran) errs.push(['peran', 'Pilih salah satu: korban atau saksi.']);
          else setErr('peran', '');
          if (peran === 'Saksi') {
            errs.push(['korban_nama', val('korban_nama').length < 3 ? 'Nama korban wajib diisi (minimal 3 karakter).' : '']);
            errs.push(['korban_kelas', !val('korban_kelas') ? 'Kelas korban wajib diisi.' : '']);
          }
          return errs;
        },
        2: function () {
          var t = $('#tanggal').val(), m = '', errs;
          if (!t) m = 'Tanggal kejadian wajib diisi.'; else if (t > today()) m = 'Tanggal tidak boleh di masa depan.';
          errs = [['tanggal', m], ['lokasi', $('#lokasi').val() ? '' : 'Pilih lokasi kejadian.']];
          if ($('#lokasi').val() === 'Lainnya') errs.push(['lokasi_lain', val('lokasi_lain').length < 3 ? 'Tulis lokasi kejadian (minimal 3 karakter).' : '']);
          return errs;
        },
        3: function () {
          var errs = [['kategori', $('input[name=kategori]:checked').length ? '' : 'Pilih satu jenis perundungan.']];
          if (!$('#tidak-tahu').is(':checked')) {
            errs.push(['terlapor_nama', val('terlapor_nama').length < 3 ? 'Nama terlapor wajib diisi (minimal 3 karakter).' : '']);
            errs.push(['terlapor_kelas', !val('terlapor_kelas') ? 'Kelas terlapor wajib diisi.' : '']);
          }
          return errs;
        },
        4: function () {
          var n = val('kronologi').length;
          return [['bukti', files.length ? '' : 'Unggah minimal 1 bukti.'], ['kronologi', n < 20 ? 'Kronologi wajib diisi (minimal 20 karakter, sekarang ' + n + ').' : '']];
        }
      };
      function check(n) {
        var errs = validators[n](), first = null;
        $.each(errs, function (_, e) { setErr(e[0], e[1]); if (e[0] === 'bukti') $('#dz').toggleClass('is-invalid', !!e[1]); if (e[1] && !first) first = e[0]; });
        if (first) { var $f = first === 'peran' ? $('input[name=peran]').first() : first === 'kategori' ? $('input[name=kategori]').first() : first === 'bukti' ? $('#bukti') : $('#' + first); $f.trigger('focus'); return false; }
        return true;
      }

      function show(n) {
        step = n;
        $('.step').addClass('hidden').filter('[data-step="' + n + '"]').removeClass('hidden');
        $('#st-label').text('Langkah ' + n + ' dari 4');
        $('#bar span').each(function (i) { $(this).toggleClass('bg-primary', i < n).toggleClass('bg-line', i >= n); });
        $('#back').text(n === 1 ? 'Batal' : 'Kembali');
        $('#next').text(n === 4 ? 'Kirim laporan' : 'Lanjut');
        $('.step[data-step="' + n + '"] .step-h').trigger('focus');
        window.scrollTo(0, 0);
      }
      $('#form').on('submit', function (e) {
        if (sent) {
          e.preventDefault();
          return;
        }
        if (!check(step)) {
          e.preventDefault();
          return;
        }
        if (step < 4) {
          e.preventDefault();
          return show(step + 1);
        }
        sent = true;
        $('#next').prop('disabled', true).text('Mengirim...');
        $('#back').prop('disabled', true);
      });
      var homeUrl = @json(route('siswa.home'));
      $('#back').on('click', function () { if (step === 1) location.href = homeUrl; else show(step - 1); });

      $('input[name=peran]').on('change', function () { $('#korban-box').toggleClass('hidden', this.value !== 'Saksi'); setErr('peran', ''); });
      // Terapkan pilihan awal dari query ?peran=korban / ?peran=saksi
      var $initPeran = $('input[name=peran]:checked');
      if ($initPeran.length) { $('#korban-box').toggleClass('hidden', $initPeran.val() !== 'Saksi'); }
      $('#lokasi').on('change', function () { var lain = this.value === 'Lainnya'; $('#lokasi-lain-box').toggleClass('hidden', !lain); if (!lain) { $('#lokasi_lain').val(''); setErr('lokasi_lain', ''); } else $('#lokasi_lain').trigger('focus'); });
      $('#tidak-tahu').on('change', function () {
        var c = this.checked;
        $('#terlapor_nama, #terlapor_kelas').prop('disabled', c).each(function () { if (c) $(this).val(''); setErr(this.id, ''); });
      });
      $('input[name=kategori]').on('change', function () { setErr('kategori', ''); });
      $(document).on('input change', 'input.fld, textarea.fld, select.fld', function () { dirty = true; if ($(this).hasClass('is-invalid')) setErr(this.id, ''); });
      $('#kronologi').on('input', function () { $('#kronologi-count').text(this.value.length + '/2000'); });

      function sizeText(b) { return b >= 1048576 ? (b / 1048576).toFixed(1) + ' MB' : Math.max(1, Math.round(b / 1024)) + ' KB'; }
      function iconFor(f) { var t = f.type || ''; return t.indexOf('image') === 0 ? 'fa-image' : t.indexOf('video') === 0 ? 'fa-video' : t.indexOf('audio') === 0 ? 'fa-music' : 'fa-file-lines'; }
      function okType(f) { return /^(image|video)\//.test(f.type) || (ALLOW_AUDIO && /^audio\//.test(f.type)) || /\.(pdf|doc|docx)$/i.test(f.name); }
      function renderFiles() {
        $('#file-list').html($.map(files, function (f, i) {
          var nm = $('<div>').text(f.name).html();
          return '<li class="flex items-center gap-3 rounded-lg border border-line bg-surface px-3 py-2 text-sm"><i class="fa-solid ' + iconFor(f) + ' w-4 text-center text-primary" aria-hidden="true"></i>' +
            '<span class="min-w-0 flex-1 truncate">' + nm + '</span><span class="text-xs text-muted">' + sizeText(f.size) + '</span>' +
            '<button type="button" class="rm grid h-8 w-8 place-items-center rounded-md text-muted hover:text-text" data-i="' + i + '" aria-label="Hapus ' + nm + '"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button></li>';
        }).join(''));
      }
      function syncFileInput() {
        var dt = new DataTransfer();
        $.each(files, function (_, f) { dt.items.add(f); });
        document.getElementById('bukti').files = dt.files;
      }
      function addFiles(list) {
        var msgs = [];
        $.each(list, function (_, f) {
          if (!okType(f)) msgs.push(f.name + ': jenis file tidak didukung.');
          else if (f.size > MAX_MB * 1048576) msgs.push(f.name + ': ukuran lebih dari ' + MAX_MB + ' MB.');
          else if (files.length >= MAX_FILES) msgs.push('Maksimal ' + MAX_FILES + ' file.');
          else files.push(f);
        });
        syncFileInput();
        renderFiles(); dirty = true;
        setErr('bukti', msgs.length ? msgs.join(' ') : '');
        if (!msgs.length) $('#dz').removeClass('is-invalid');
      }
      $('#bukti').on('change', function () { addFiles(this.files); });
      $('#file-list').on('click', '.rm', function () { files.splice(+$(this).data('i'), 1); syncFileInput(); renderFiles(); });
      $('#dz').on('dragover dragenter', function (e) { e.preventDefault(); $(this).addClass('drag'); })
              .on('dragleave drop', function (e) { e.preventDefault(); $(this).removeClass('drag'); })
              .on('drop', function (e) { addFiles(e.originalEvent.dataTransfer.files); });

      $(window).on('beforeunload', function (e) { if (dirty && !sent) { e.preventDefault(); return ''; } });
    });
  </script>
@endpush
