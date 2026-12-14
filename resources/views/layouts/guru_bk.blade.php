@extends('layouts.app')

@section('content')
  <div class="flex min-h-screen w-full">
    @include('layouts.bk.sidebar')

    <div class="flex min-h-screen min-w-0 flex-1 flex-col">
      @include('layouts.bk.topbar')

      @include('layouts.bk.content')

      @include('partials.bk-mobile-nav')
    </div>
  </div>

  @include('layouts.bk.popup-bukti')

  <style>
    #bk-sos-overlay {
      position: fixed;
      inset: 0;
      z-index: 10050;
      display: none;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 24px;
      background: radial-gradient(circle at 50% 35%, rgba(220, 38, 38, 0.35), rgba(11, 15, 14, 0.97) 68%), #0b0f0e;
      color: #ffffff;
      text-align: center;
      backdrop-filter: blur(8px);
      -webkit-backdrop-filter: blur(8px);
      animation: bkSosFadeIn 0.25s ease;
    }
    #bk-sos-overlay.show {
      display: flex;
    }
    @keyframes bkSosFadeIn {
      from { opacity: 0; }
      to { opacity: 1; }
    }
    .bk-sos-ringbox {
      position: relative;
      width: 170px;
      height: 170px;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 24px;
    }
    .bk-sos-ring {
      position: absolute;
      inset: 0;
      border-radius: 9999px;
      border: 2px solid rgba(248, 113, 113, 0.55);
      animation: bkSosPulse 1.8s ease-out infinite;
    }
    .bk-sos-ring.r2 {
      animation-delay: 0.9s;
    }
    @keyframes bkSosPulse {
      0% { transform: scale(0.75); opacity: 0.9; }
      100% { transform: scale(1.38); opacity: 0; }
    }
    .bk-sos-bell {
      position: relative;
      z-index: 2;
      width: 120px;
      height: 120px;
      border-radius: 9999px;
      border: 3px solid #fca5a5;
      background: rgba(239, 68, 68, 0.22);
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 0 40px rgba(239, 68, 68, 0.45);
    }
    .bk-sos-bell i {
      font-size: 50px;
      color: #f87171;
      animation: bkSosShake 0.8s ease-in-out infinite;
      transform-origin: top center;
    }
    @keyframes bkSosShake {
      0%, 100% { transform: rotate(0deg); }
      20% { transform: rotate(-14deg); }
      40% { transform: rotate(12deg); }
      60% { transform: rotate(-10deg); }
      80% { transform: rotate(8deg); }
    }
    .bk-sos-title {
      font-family: 'Poppins', 'Inter', sans-serif;
      font-weight: 800;
      font-size: clamp(28px, 6vw, 44px);
      letter-spacing: 0.08em;
      color: #f87171;
      line-height: 1.1;
      margin-bottom: 14px;
    }
    .bk-sos-student {
      font-family: 'Poppins', 'Inter', sans-serif;
      font-weight: 700;
      font-size: clamp(18px, 3vw, 24px);
      color: #f8fafc;
      margin-bottom: 12px;
    }
    .bk-sos-loc {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 10px 18px;
      border-radius: 9999px;
      border: 1px solid rgba(248, 113, 113, 0.45);
      background: rgba(255, 255, 255, 0.06);
      color: #fecaca;
      font-size: 14px;
      font-weight: 600;
      margin-bottom: 34px;
      max-width: 90vw;
    }
    .bk-sl {
      position: relative;
      width: min(340px, 90vw);
      height: 60px;
      border-radius: 9999px;
      background: rgba(255, 255, 255, 0.1);
      border: 1px solid rgba(255, 255, 255, 0.22);
      overflow: hidden;
      user-select: none;
      touch-action: none;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .bk-sl-fill {
      position: absolute;
      left: 0;
      top: 0;
      bottom: 0;
      width: 60px;
      border-radius: 9999px;
      background: rgba(248, 113, 113, 0.35);
      pointer-events: none;
    }
    .bk-sl-label {
      position: relative;
      z-index: 1;
      font-size: 13px;
      font-weight: 700;
      color: #ffffff;
      letter-spacing: 0.01em;
      padding-left: 34px;
      pointer-events: none;
    }
    .bk-sl-handle {
      position: absolute;
      left: 4px;
      top: 4px;
      width: 52px;
      height: 52px;
      border-radius: 9999px;
      background: #f87171;
      color: #111827;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 18px;
      cursor: grab;
      z-index: 3;
      box-shadow: 0 4px 16px rgba(248, 113, 113, 0.5);
    }
    .bk-sl-handle:active {
      cursor: grabbing;
    }
  </style>

  <!-- Full-Screen Popup SOS Alarm Guru BK -->
  <div id="bk-sos-overlay" role="alertdialog" aria-modal="true" aria-labelledby="bk-sos-title">
    <!-- 1. [logo sos] -->
    <div class="bk-sos-ringbox">
      <div class="bk-sos-ring"></div>
      <div class="bk-sos-ring r2"></div>
      <div class="bk-sos-bell">
        <i class="fa-solid fa-bell" aria-hidden="true"></i>
      </div>
    </div>

    <!-- 2. [judul] -->
    <h2 id="bk-sos-title" class="bk-sos-title">DARURAT SOS AKTIF</h2>

    <!-- 3. [nama - kelas] -->
    <div id="bk-sos-student" class="bk-sos-student">-</div>

    <!-- 4. [tempat] -->
    <div class="bk-sos-loc">
      <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
      <span id="bk-sos-lokasi">-</span>
      <span id="bk-sos-waktu" style="opacity:.75;font-size:12px;"></span>
    </div>

    <!-- 5. [penutup mematikan alarm] -->
    <div id="bk-sl" class="bk-sl">
      <div id="bk-sl-fill" class="bk-sl-fill"></div>
      <span class="bk-sl-label">Geser untuk mematikan alarm</span>
      <div id="bk-sl-handle" class="bk-sl-handle" role="slider" aria-label="Geser ke kanan untuk mematikan alarm">
        <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
      </div>
    </div>
  </div>
@endsection

@push('scripts')
  <script>
    $(function () {
      function syncInert() {
        var mobile = !window.matchMedia('(min-width:1024px)').matches;
        $('#sidebar').attr('inert', mobile && $('#sidebar').hasClass('-translate-x-full') ? '' : null);
      }
      function sidebar(open) {
        $('#sidebar').toggleClass('-translate-x-full', !open);
        $('#sb-ov').toggleClass('hidden', !open);
        syncInert();
        if (open) $('#sb-close').trigger('focus'); else $('#sb-open').trigger('focus');
      }
      function sheet(open) {
        $('#sheet').toggleClass('translate-y-full', !open).attr('inert', open ? null : '');
        $('#sheet-ov').toggleClass('hidden', !open);
        if (open) $('#sheet-x').trigger('focus'); else $('#sheet-open').trigger('focus');
      }
      $('#sb-open').on('click', function () { sidebar(true); });
      $('#sb-close, #sb-ov').on('click', function () { sidebar(false); });
      $(document).on('click', '#sheet-open', function () { sheet(true); });
      $('#sheet-x, #sheet-ov').on('click', function () { sheet(false); });
      $(document).on('keydown', function (e) {
        if (e.key === 'Escape') {
          if (!$('#modal-bukti').hasClass('hidden')) closeBukti();
          else if (!$('#sheet').hasClass('translate-y-full')) sheet(false);
          else if (!$('#sidebar').hasClass('-translate-x-full')) sidebar(false);
        }
      });

      var buktiItems = [], buktiIdx = 0;
      function renderBukti() {
        var $img = $('#bukti-img').addClass('hidden').attr('src', '');
        var $vid = $('#bukti-video').addClass('hidden');
        if ($vid.length && $vid[0].pause) { $vid[0].pause(); }
        $vid.attr('src', '');
        var $empty = $('#bukti-empty').addClass('hidden').removeClass('flex');

        if (!buktiItems.length) {
          $empty.removeClass('hidden').addClass('flex');
          $('#bukti-prev, #bukti-next, #bukti-counter').addClass('hidden').removeClass('grid');
          return;
        }
        var cur = buktiItems[buktiIdx];
        if (String(cur.tipe || '').toLowerCase() === 'video') {
          $vid.attr('src', cur.url).removeClass('hidden');
        } else {
          $img.attr('src', cur.url).removeClass('hidden');
        }
        var multi = buktiItems.length > 1;
        $('#bukti-prev, #bukti-next').toggleClass('hidden', !multi).toggleClass('grid', multi);
        $('#bukti-counter').toggleClass('hidden', !multi).text((buktiIdx + 1) + ' / ' + buktiItems.length);
      }
      function openBukti(payload) {
        buktiItems = payload.files || [];
        buktiIdx = 0;
        var meta = (payload.nama || '-') + ' ' + (payload.kelas || '-') + ' - ' + (payload.tanggal || '-');
        $('#bukti-meta').text(meta);
        $('#bukti-desc').text(payload.deskripsi || '-');
        renderBukti();
        $('#modal-bukti').removeClass('hidden').addClass('flex');
        $('#bukti-close').trigger('focus');
      }
      function closeBukti() {
        var $vid = $('#bukti-video');
        if ($vid.length && $vid[0].pause) { $vid[0].pause(); }
        $('#modal-bukti').addClass('hidden').removeClass('flex');
      }
      $(document).on('click', '[data-bukti-open]', function () {
        var raw = $(this).attr('data-bukti');
        if (!raw) return;
        try { openBukti(JSON.parse(raw)); } catch (err) {}
      });
      $('#bukti-close').on('click', closeBukti);
      $('#modal-bukti').on('click', function (e) { if (e.target === this) closeBukti(); });
      $('#bukti-prev').on('click', function () {
        if (!buktiItems.length) return;
        buktiIdx = (buktiIdx - 1 + buktiItems.length) % buktiItems.length;
        renderBukti();
      });
      $('#bukti-next').on('click', function () {
        if (!buktiItems.length) return;
        buktiIdx = (buktiIdx + 1) % buktiItems.length;
        renderBukti();
      });
      $(window).on('resize', syncInert);
      syncInert();
    });

    (function () {
      var SOS_AKTIF_URL = @json(route('guru.bk.sos.aktif'));
      var SOS_CSRF = @json(csrf_token());
      var activeSosId = null;
      var isClosing = false;

      function getEls() {
        return {
          overlay: document.getElementById('bk-sos-overlay'),
          student: document.getElementById('bk-sos-student'),
          lokasi: document.getElementById('bk-sos-lokasi'),
          waktu: document.getElementById('bk-sos-waktu'),
          track: document.getElementById('bk-sl'),
          fill: document.getElementById('bk-sl-fill'),
          handle: document.getElementById('bk-sl-handle'),
        };
      }

      function resetSlider() {
        var els = getEls();
        if (!els.handle || !els.fill) return;
        els.handle.style.transition = 'transform 0.2s ease';
        els.fill.style.transition = 'width 0.2s ease';
        els.handle.style.transform = 'translateX(0px)';
        els.fill.style.width = '60px';
      }

      function showSos(sos) {
        var els = getEls();
        if (!els.overlay) return;
        activeSosId = sos.id;
        els.student.textContent = sos.nama + ' — ' + sos.kelas;
        els.lokasi.textContent = sos.lokasi || 'Lokasi belum dipilih';
        els.waktu.textContent = sos.waktu ? '(' + sos.waktu + ')' : '';
        els.overlay.classList.add('show');
        document.body.style.overflow = 'hidden';
      }

      function hideSos() {
        var els = getEls();
        activeSosId = null;
        if (els.overlay) els.overlay.classList.remove('show');
        document.body.style.overflow = '';
        resetSlider();
      }

      async function checkSosAktif() {
        if (isClosing) return;
        try {
          var res = await fetch(SOS_AKTIF_URL, {
            headers: { 'Accept': 'application/json' },
            credentials: 'same-origin',
            cache: 'no-store'
          });
          if (!res.ok) return;
          var data = await res.json();
          if (data && data.active && data.sos) {
            showSos(data.sos);
          } else {
            hideSos();
          }
        } catch (err) {
          // Abaikan gangguan jaringan sementara
        }
      }

      async function dismissSos() {
        if (!activeSosId || isClosing) return;
        isClosing = true;
        var targetId = activeSosId;
        hideSos();
        try {
          await fetch('/guru/bk/sos/' + targetId + '/selesai', {
            method: 'POST',
            headers: {
              'X-CSRF-TOKEN': SOS_CSRF,
              'Accept': 'application/json',
              'Content-Type': 'application/json'
            },
            credentials: 'same-origin'
          });
        } finally {
          isClosing = false;
        }
      }

      function bindSlider() {
        var els = getEls();
        if (!els.track || !els.fill || !els.handle || els.handle.dataset.bound === '1') return;
        els.handle.dataset.bound = '1';

        var dragging = false;
        var startX = 0;
        var maxDrag = 0;

        els.handle.addEventListener('pointerdown', function (e) {
          dragging = true;
          startX = e.clientX;
          maxDrag = Math.max(0, els.track.clientWidth - els.handle.offsetWidth - 8);
          els.handle.style.transition = 'none';
          els.fill.style.transition = 'none';
          if (els.handle.setPointerCapture) els.handle.setPointerCapture(e.pointerId);
        });

        els.handle.addEventListener('pointermove', function (e) {
          if (!dragging) return;
          var dx = Math.min(Math.max(0, e.clientX - startX), maxDrag);
          els.handle.style.transform = 'translateX(' + dx + 'px)';
          els.fill.style.width = (dx + 60) + 'px';
          if (maxDrag > 0 && dx >= maxDrag * 0.82) {
            dragging = false;
            els.handle.style.transform = 'translateX(' + maxDrag + 'px)';
            els.fill.style.width = '100%';
            dismissSos();
          }
        });

        function endDrag() {
          if (!dragging) return;
          dragging = false;
          resetSlider();
        }
        els.handle.addEventListener('pointerup', endDrag);
        els.handle.addEventListener('pointercancel', endDrag);
      }

      if (window.__bkSosInterval) {
        clearInterval(window.__bkSosInterval);
      }
      bindSlider();
      checkSosAktif();
      window.__bkSosInterval = setInterval(checkSosAktif, 3000);

      document.addEventListener('livewire:navigated', function () {
        bindSlider();
        checkSosAktif();
      });
    })();
  </script>
@endpush
