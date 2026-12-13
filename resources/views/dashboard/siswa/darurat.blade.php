@extends('layouts.app')

@section('title', 'Darurat SOS | LaporBullying')

@section('content')
  <p id="sr" class="sr-only" role="status" aria-live="assertive"></p>

  <main class="sos-bg flex flex-col px-6 text-center" style="padding-top: max(2.5rem, env(safe-area-inset-top)); padding-bottom: max(2rem, env(safe-area-inset-bottom));">

    <!-- Waktu dan tanggal -->
    <!-- <header>
      <p id="clock" class="font-heading text-6xl font-bold tracking-tight"></p>
      <p id="date" class="mt-1 text-sm opacity-80"></p>
    </header> -->

    <!-- Ikon + judul SOS (beranimasi) -->
    <section id="view" class="flex flex-1 flex-col items-center justify-center gap-5 py-6"></section>

    <!-- Lokasi dan telepon -->
    <div id="extras" class="mx-auto mb-6 w-full max-w-sm space-y-3">
      <button id="loc-btn" type="button" class="locbtn" aria-haspopup="dialog" aria-expanded="false" aria-controls="loc-sheet">
        <i class="fa-solid fa-location-dot left-4" aria-hidden="true"></i><span id="loc-text">Kamu di mana sekarang?</span><i class="fa-solid fa-chevron-down right-4 text-sm" aria-hidden="true"></i>
      </button>
      <a id="tel" href="#" class="btn btn-ghost w-full"><i class="fa-solid fa-phone" aria-hidden="true"></i>Telepon Guru BK piket</a>
    </div>

    <!-- Tombol geser -->
    <footer id="slider-wrap" class="mx-auto w-full max-w-sm">
      <div id="sl" class="sl">
        <div class="sl-fill"></div>
        <span id="sl-label" class="sl-label">Geser untuk membatalkan</span>
        <div id="sl-h" class="sl-h" role="slider" tabindex="0" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0" aria-label="Geser untuk membatalkan SOS"><i class="fa-solid fa-chevron-right" aria-hidden="true"></i></div>
      </div>
    </footer>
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
      var PIKET = { tel: '+62000000000' };
      var LOCS = [
        ['Kantin', 'sedang'], ['Toilet', 'sedang'],
        ['Ruang kelas', 'sering'], ['Koridor atau tangga', 'sering'], ['Lapangan', 'sering'], ['Parkiran', 'sering'],
        ['Kopsis', 'sering'], ['Gerbang sekolah', 'sering'], ['Belakang sekolah', 'sering'], ['Laboratorium', 'sering'],
        ['Gudang', 'kadang'], ['Perpustakaan', 'kadang'], ['Bengkel jurusan', 'kadang'], ['Mushola', 'kadang'], ['Ruang guru', 'kadang'],
        ['Ruang OSIS', 'kadang'], ['Aula', 'kadang'], ['Ruang ekskul', 'kadang'], ['Chat atau medsos', 'kadang'], ['Lainnya', 'kadang']
      ];

      var mode = 'count', n = 5, timer = null, wl = null, loc = '';
      function pad(x) { return ('0' + x).slice(-2); }
      function hm(d) { return pad(d.getHours()) + '.' + pad(d.getMinutes()); }
      function say(t) { $('#sr').text(''); setTimeout(function () { $('#sr').text(t); }, 50); }

      function tick() {
        var d = new Date();
        $('#clock').text(hm(d));
        $('#date').text(d.toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long' }));
      }
      tick(); setInterval(tick, 1000);

      if (PIKET && PIKET.tel) $('#tel').attr('href', 'tel:' + PIKET.tel); else $('#tel').addClass('hidden');
      var list = [];
      $.each(['sedang', 'sering', 'kadang'], function (_, k) { $.each(LOCS, function (_, l) { if (l[1] === k) list.push(l[0]); }); });
      $('#loc-opts').html('<div class="mt-4 grid grid-cols-2 gap-2" role="group" aria-label="Pilihan lokasi">' +
        $.map(list, function (nm) { return '<button type="button" class="opt" aria-pressed="false">' + nm + '</button>'; }).join('') + '</div>');
      function setLoc(v) {
        loc = v;
        $('#loc-text').text(v || 'Kamu di mana sekarang?');
        $('#loc-btn').toggleClass('on', !!v);
        $('#loc-opts .opt').each(function () { $(this).attr('aria-pressed', $(this).text() === v); });
      }
      function openSheet() { $('main').attr('inert', ''); $('#loc-sheet').removeClass('hidden').addClass('flex'); $('#loc-btn').attr('aria-expanded', true); $('#loc-close').trigger('focus'); }
      function closeSheet() { $('#loc-sheet').addClass('hidden').removeClass('flex'); $('main').removeAttr('inert'); $('#loc-btn').attr('aria-expanded', false).trigger('focus'); }
      $('#loc-btn').on('click', openSheet);
      $('#loc-close').on('click', closeSheet);
      $('#loc-sheet').on('click', function (e) { if (e.target === this) closeSheet(); });
      $('#loc-opts').on('click', '.opt', function () {
        var v = $(this).text();
        setLoc(loc === v ? '' : v); closeSheet();
        if (loc) say('Lokasi dikirim: ' + loc);
      });

      function lock() { try { if (navigator.wakeLock) navigator.wakeLock.request('screen').then(function (l) { wl = l; }).catch(function () {}); } catch (e) {} }
      function unlock() { try { if (wl) wl.release(); wl = null; } catch (e) {} }

      function alarm(status) {
        return '<div class="ringbox" aria-hidden="true"><span class="ring"></span><span class="ring r2"></span><i class="fa-solid fa-bell bell text-7xl text-[rgb(var(--bad))]"></i></div>' +
          '<h1 class="font-heading text-6xl font-extrabold tracking-[0.2em] text-[rgb(var(--bad))] sm:text-7xl">SOS</h1><p class="text-lg">' + status + '</p>';
      }
      function result(icon, t, text, btns) {
        return '<span class="ico-circle"><i class="fa-solid ' + icon + '" aria-hidden="true"></i></span><h1 class="font-heading text-4xl font-extrabold tracking-wide">' + t + '</h1>' +
          '<p class="max-w-xs opacity-80">' + text + '</p><div class="flex flex-wrap justify-center gap-3">' + btns + '</div>';
      }
      var homeUrl = @json(route('siswa.home'));
      var laporanUrl = @json(route('siswa.laporan.index'));
      var VIEWS = {
        count: function () { return alarm('Dikirim dalam <b id="sec">' + n + '</b> detik'); },
        sent: function () { return alarm('SOS terkirim ke Guru BK'); },
        cancel: function () { return result('fa-ban', 'SOS dibatalkan', 'Tidak ada sinyal yang dikirim.', '<a href="' + homeUrl + '" class="btn btn-ghost">Kembali ke Home</a><button type="button" id="again" class="btn btn-main">Kirim SOS lagi</button>'); },
        ended: function () { return result('fa-shield-heart', 'SOS diakhiri', 'Syukurlah kamu sudah aman. Guru BK sudah diberi tahu.', '<a href="' + laporanUrl + '" class="btn btn-main"><i class="fa-solid fa-pen-to-square" aria-hidden="true"></i>Buat laporan</a><a href="' + homeUrl + '" class="btn btn-ghost">Kembali ke Home</a>'); }
      };
      function render(m) {
        mode = m; $('#view').html(VIEWS[m]());
        var live = m === 'count' || m === 'sent';
        $('#extras').toggleClass('hidden', !live); $('#slider-wrap').toggleClass('hidden', !live);
        if (!live && !$('#loc-sheet').hasClass('hidden')) closeSheet();
      }

      var $sl = $('#sl'), $h = $('#sl-h'), $fill = $sl.find('.sl-fill'), $lab = $('#sl-label'), p = 0, drag = false, x0 = 0, busy = false, onDone = $.noop;
      function span() { return $sl.innerWidth() - $h.outerWidth() - 12; }
      function setP(v) {
        p = Math.max(0, Math.min(v, 1));
        var px = p * span();
        $h.css('transform', 'translateX(' + px + 'px)').attr('aria-valuenow', Math.round(p * 100));
        $fill.css('width', (px + $h.outerWidth() + 6) + 'px');
        $lab.css('opacity', Math.max(0, 1 - p * 1.5));
      }
      function finish() { if (busy) return; busy = true; setP(1); setTimeout(onDone, 150); }
      function armSlider(label, cb) { busy = false; onDone = cb; $lab.text(label); $h.attr('aria-label', label + ' (SOS)'); setP(0); }
      $h.on('pointerdown', function (e) { if (busy) return; var oe = e.originalEvent; drag = true; x0 = oe.clientX - p * span(); this.setPointerCapture(oe.pointerId); $sl.addClass('dragging'); e.preventDefault(); });
      $h.on('pointermove', function (e) { if (drag) setP((e.originalEvent.clientX - x0) / span()); });
      $h.on('pointerup pointercancel', function () { if (!drag) return; drag = false; $sl.removeClass('dragging'); if (p >= .85) finish(); else setP(0); });
      $h.on('keydown', function (e) {
        if (busy) return;
        if (e.key === 'ArrowRight') { setP(p + .25); if (p >= 1) finish(); e.preventDefault(); }
        else if (e.key === 'ArrowLeft') { setP(p - .25); e.preventDefault(); }
        else if (e.key === 'Enter' || e.key === ' ') { finish(); e.preventDefault(); }
      });
      $(window).on('resize', function () { if (!busy) setP(p); });

      function start() {
        clearInterval(timer);
        n = 5; setLoc('');
        render('count'); lock();
        armSlider('Geser untuk membatalkan', cancelSOS);
        say('SOS akan terkirim dalam 5 detik. Geser tombol di bawah atau tekan Enter pada tombol untuk membatalkan.');
        timer = setInterval(function () {
          n--;
          if (n <= 0) { clearInterval(timer); sendSOS(); } else { $('#sec').text(n); }
        }, 1000);
      }
      function cancelSOS() { clearInterval(timer); unlock(); render('cancel'); say('SOS dibatalkan. Tidak ada sinyal yang dikirim.'); }
      function sendSOS() {
        render('sent');
        armSlider('Geser jika kamu sudah aman', endSOS);
        say('SOS terkirim ke Guru BK.');
      }
      function endSOS() {
        unlock(); render('ended');
        say('SOS diakhiri. Syukurlah kamu sudah aman.');
      }

      $('#view').on('click', '#again', start);
      $(document).on('keydown', function (e) {
        if (e.key !== 'Escape') return;
        if (!$('#loc-sheet').hasClass('hidden')) closeSheet(); else if (mode === 'count') cancelSOS();
      });

      start();
    });
  </script>
@endpush
