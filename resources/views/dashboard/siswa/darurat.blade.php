@extends('layouts.app')

@section('title', 'Darurat SOS | LaporBullying')

@section('content')
  <p id="sr" class="sr-only" role="status" aria-live="assertive"></p>

  <main class="sos-bg flex flex-col px-6 text-center" style="padding-top: max(2.5rem, env(safe-area-inset-top)); padding-bottom: max(2rem, env(safe-area-inset-bottom));">

    <!-- Waktu dan tanggal -->
    <header>
      <p id="clock" class="font-heading text-6xl font-bold tracking-tight"></p>
      <p id="date" class="mt-1 text-sm opacity-80"></p>
    </header>

    <!-- Ikon SOS (tahan 3 detik untuk mengaktifkan) -->
    <section id="view" class="flex flex-1 flex-col items-center justify-center gap-5 py-6"></section>

    <!-- Lokasi dan telepon -->
    <div id="extras" class="mx-auto mb-6 w-full max-w-sm space-y-3">
      <button id="loc-btn" type="button" class="locbtn" aria-haspopup="dialog" aria-expanded="false" aria-controls="loc-sheet">
        <i class="fa-solid fa-location-dot left-4" aria-hidden="true"></i><span id="loc-text">Kamu di mana sekarang?</span><i class="fa-solid fa-chevron-down right-4 text-sm" aria-hidden="true"></i>
      </button>
      <a id="tel" href="#" class="btn btn-ghost w-full"><i class="fa-solid fa-phone" aria-hidden="true"></i>Telepon Guru BK piket</a>
    </div>

    <!-- Tombol geser (muncul saat SOS aktif) / Kembali -->
    <footer id="slider-wrap" class="mx-auto w-full max-w-sm hidden">
      <div id="sl" class="sl">
        <div class="sl-fill"></div>
        <span id="sl-label" class="sl-label">Geser jika kamu sudah aman</span>
        <div id="sl-h" class="sl-h" role="slider" tabindex="0" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0" aria-label="Geser untuk mematikan SOS"><i class="fa-solid fa-chevron-right" aria-hidden="true"></i></div>
      </div>
    </footer>

    <div id="back-wrap" class="mx-auto w-full max-w-sm">
      <a href="{{ route('siswa.home') }}" class="btn btn-ghost w-full"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i>Kembali ke Beranda</a>
    </div>
  </main>

  <!-- Popup pilihan lokasi -->
  <div id="loc-sheet" class="fixed inset-0 z-50 hidden items-end justify-center bg-black/60 sm:items-center" role="dialog" aria-modal="true" aria-labelledby="loc-title">
    <div class="max-h-[90vh] w-full max-w-md overflow-y-auto rounded-t-3xl border p-5 sm:rounded-3xl" style="max-height: 90dvh; background: rgb(var(--s1)); border-color: rgb(var(--bad) / .5); padding-bottom: max(1.25rem, env(safe-area-inset-bottom));">
      <div class="flex items-center justify-between gap-3">
        <h2 id="loc-title" class="font-heading text-lg font-semibold">Kamu di mana sekarang?</h2>
        <button id="loc-close" type="button" class="grid h-10 w-10 shrink-0 place-items-center rounded-full border border-[rgb(var(--bad)/.6)]" aria-label="Tutup"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button>
      </div>
      <div id="loc-opts"></div>
    </div>
  </div>
@endsection

@push('scripts')
  <script>
    $(function () {
      var CSRF = @json(csrf_token());
      var PIKET_TEL = @json($guruBkPhone ?: '+62000000000');
      var ACTIVE_SOS = @json($activeSos ? ['id' => $activeSos->id, 'lokasi' => $activeSos->lokasi] : null);

      var LOCS = [
        'Kantin', 'Toilet', 'Ruang kelas', 'Koridor atau tangga', 'Lapangan', 'Parkiran',
        'Kopsis', 'Gerbang sekolah', 'Belakang sekolah', 'Laboratorium', 'Perpustakaan', 'Mushola',
        'Ruang guru', 'Ruang OSIS', 'Aula', 'Lainnya'
      ];

      var sosId = ACTIVE_SOS ? ACTIVE_SOS.id : null;
      var loc = ACTIVE_SOS && ACTIVE_SOS.lokasi ? ACTIVE_SOS.lokasi : '';
      var holdTimer = null, holdStart = 0, HOLD_MS = 3000;
      var homeUrl = @json(route('siswa.home'));
      var laporanUrl = @json(route('siswa.laporan.index'));

      function pad(x) { return ('0' + x).slice(-2); }
      function tick() {
        var d = new Date();
        $('#clock').text(pad(d.getHours()) + '.' + pad(d.getMinutes()));
        $('#date').text(d.toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long' }));
      }
      tick(); setInterval(tick, 1000);

      if (PIKET_TEL) $('#tel').attr('href', 'tel:' + PIKET_TEL); else $('#tel').addClass('hidden');

      $('#loc-opts').html('<div class="mt-4 grid grid-cols-2 gap-2" role="group" aria-label="Pilihan lokasi">' +
        $.map(LOCS, function (nm) { return '<button type="button" class="opt" aria-pressed="false">' + nm + '</button>'; }).join('') + '</div>');

      function setLoc(v) {
        loc = v;
        $('#loc-text').text(v || 'Kamu di mana sekarang?');
        $('#loc-btn').toggleClass('on', !!v);
        $('#loc-opts .opt').each(function () { $(this).attr('aria-pressed', $(this).text() === v); });
      }
      if (loc) setLoc(loc);

      function openSheet() { $('main').attr('inert', ''); $('#loc-sheet').removeClass('hidden').addClass('flex'); $('#loc-btn').attr('aria-expanded', true); }
      function closeSheet() { $('#loc-sheet').addClass('hidden').removeClass('flex'); $('main').removeAttr('inert'); $('#loc-btn').attr('aria-expanded', false); }
      $('#loc-btn').on('click', openSheet);
      $('#loc-close').on('click', closeSheet);
      $('#loc-sheet').on('click', function (e) { if (e.target === this) closeSheet(); });
      $('#loc-opts').on('click', '.opt', function () {
        var v = $(this).text();
        setLoc(loc === v ? '' : v);
        closeSheet();
        if (sosId) {
          $.post('/siswa/darurat/' + sosId + '/lokasi', { _token: CSRF, lokasi: loc });
        }
      });

      function renderIdle() {
        $('#extras, #back-wrap').removeClass('hidden');
        $('#slider-wrap').addClass('hidden');
        $('#view').html(
          '<button type="button" id="sos-hold-btn" class="ringbox cursor-pointer select-none focus:outline-none" style="touch-action:none" aria-label="Tekan dan tahan 3 detik untuk mengaktifkan SOS">' +
            '<span class="ring"></span><span class="ring r2"></span>' +
            '<i class="fa-solid fa-bell bell text-7xl text-[rgb(var(--bad))]" aria-hidden="true"></i>' +
          '</button>' +
          '<h1 class="font-heading text-6xl font-extrabold tracking-[0.2em] text-[rgb(var(--bad))] sm:text-7xl">SOS</h1>' +
          '<p id="hold-status" class="text-base font-medium">Tekan &amp; tahan logo SOS selama <b>3 detik</b></p>'
        );
        bindHold();
      }

      function renderActive() {
        $('#extras').removeClass('hidden');
        $('#back-wrap').addClass('hidden');
        $('#slider-wrap').removeClass('hidden');
        $('#view').html(
          '<div class="ringbox" aria-hidden="true"><span class="ring"></span><span class="ring r2"></span><i class="fa-solid fa-bell bell text-7xl text-[rgb(var(--bad))]"></i></div>' +
          '<h1 class="font-heading text-6xl font-extrabold tracking-[0.2em] text-[rgb(var(--bad))] sm:text-7xl">SOS</h1>' +
          '<p class="text-lg font-semibold">SOS terkirim ke Guru BK!</p>'
        );
        armSlider('Geser jika kamu sudah aman', endSOS);
      }

      var redirectTimer = null;

      function renderEnded() {
        $('#extras, #slider-wrap, #back-wrap').addClass('hidden');
        var sec = 5;
        $('#view').html(
          '<span class="ico-circle"><i class="fa-solid fa-shield-heart" aria-hidden="true"></i></span>' +
          '<h1 class="font-heading text-4xl font-extrabold tracking-wide">SOS diakhiri</h1>' +
          '<p class="text-sm opacity-75">Kembali ke beranda dalam <b id="sos-countdown">' + sec + '</b> detik...</p>' +
          '<div class="flex flex-wrap justify-center gap-3">' +
            '<a href="' + laporanUrl + '" id="btn-buat-laporan" class="btn btn-main"><i class="fa-solid fa-pen-to-square" aria-hidden="true"></i>Buat laporan</a>' +
            '<a href="' + homeUrl + '" id="btn-kembali-home" class="btn btn-ghost">Kembali ke Home</a>' +
          '</div>'
        );

        if (redirectTimer) { clearInterval(redirectTimer); redirectTimer = null; }
        redirectTimer = setInterval(function () {
          sec--;
          if (sec <= 0) {
            clearInterval(redirectTimer);
            redirectTimer = null;
            window.location.href = homeUrl;
          } else {
            $('#sos-countdown').text(sec);
          }
        }, 1000);

        $('#btn-buat-laporan, #btn-kembali-home').on('click', function () {
          if (redirectTimer) { clearInterval(redirectTimer); redirectTimer = null; }
        });
      }

      function bindHold() {
        var $btn = $('#sos-hold-btn');
        function cancelHold() {
          if (holdTimer) { clearInterval(holdTimer); holdTimer = null; }
          $('#hold-status').html('Tekan &amp; tahan logo SOS selama <b>3 detik</b>');
        }
        $btn.on('pointerdown', function (e) {
          e.preventDefault();
          cancelHold();
          holdStart = Date.now();
          holdTimer = setInterval(function () {
            var left = Math.max(0, Math.ceil((HOLD_MS - (Date.now() - holdStart)) / 1000));
            if (Date.now() - holdStart >= HOLD_MS) {
              clearInterval(holdTimer);
              holdTimer = null;
              activateSOS();
            } else {
              $('#hold-status').html('Tahan terus... <b>' + left + ' detik</b>');
            }
          }, 100);
        });
        $btn.on('pointerup pointerleave pointercancel', cancelHold);
      }

      function activateSOS() {
        $('#hold-status').text('Mengirim peringatan darurat...');
        $.post('/siswa/darurat', { _token: CSRF, lokasi: loc })
          .done(function (res) {
            sosId = res.sos_id;
            renderActive();
          })
          .fail(function () {
            $('#hold-status').text('Gagal mengirim SOS. Coba tahan lagi.');
          });
      }

      function endSOS() {
        if (!sosId) { renderEnded(); return; }
        $.post('/siswa/darurat/' + sosId + '/selesai', { _token: CSRF })
          .always(function () {
            sosId = null;
            renderEnded();
          });
      }

      /* ===== Slider geser kiri ke kanan ===== */
      var $sl = $('#sl'), $h = $('#sl-h'), $fill = $sl.find('.sl-fill'), $lab = $('#sl-label'), p = 0, drag = false, x0 = 0, busy = false, onDone = $.noop;
      function span() { return Math.max(1, $sl.innerWidth() - $h.outerWidth() - 12); }
      function setP(v) {
        p = Math.max(0, Math.min(v, 1));
        var px = p * span();
        $h.css('transform', 'translateX(' + px + 'px)').attr('aria-valuenow', Math.round(p * 100));
        $fill.css('width', (px + $h.outerWidth() + 6) + 'px');
        $lab.css('opacity', Math.max(0, 1 - p * 1.5));
      }
      function finish() { if (busy) return; busy = true; setP(1); setTimeout(onDone, 150); }
      function armSlider(label, cb) { busy = false; onDone = cb; $lab.text(label); setP(0); }
      $h.on('pointerdown', function (e) { if (busy) return; var oe = e.originalEvent; drag = true; x0 = oe.clientX - p * span(); this.setPointerCapture(oe.pointerId); $sl.addClass('dragging'); e.preventDefault(); });
      $h.on('pointermove', function (e) { if (drag) setP((e.originalEvent.clientX - x0) / span()); });
      $h.on('pointerup pointercancel', function () { if (!drag) return; drag = false; $sl.removeClass('dragging'); if (p >= .82) finish(); else setP(0); });
      $(window).on('resize', function () { if (!busy) setP(p); });

      if (sosId) renderActive(); else renderIdle();
    });
  </script>
@endpush
