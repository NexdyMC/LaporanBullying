<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>@yield('title', 'Dashboard Guru BK') — LaporBullying</title>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap">
<script>
tailwind.config = {
  darkMode: 'class',
  theme: {
    extend: {
      colors: {
        bg: 'var(--c-bg)', surface: 'var(--c-surface)', soft: 'var(--c-soft)',
        line: 'var(--c-line)', ink: 'var(--c-ink)', muted: 'var(--c-muted)',
        primary: 'var(--c-primary)', on: 'var(--c-on)', ok: 'var(--c-ok)', warn: 'var(--c-warn)', bad: 'var(--c-bad)'
      },
      fontFamily: { head: ['Plus Jakarta Sans', 'sans-serif'], body: ['Inter', 'sans-serif'] }
    }
  }
};
</script>
@livewireStyles
<style>
  #bk-sos-overlay {
    position: fixed;
    inset: 0;
    z-index: 9999;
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
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-weight: 800;
    font-size: clamp(28px, 6vw, 44px);
    letter-spacing: 0.08em;
    color: #f87171;
    line-height: 1.1;
    margin-bottom: 14px;
  }
  .bk-sos-student {
    font-family: 'Plus Jakarta Sans', sans-serif;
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
</head>
<body class="bg-bg text-ink font-body min-h-screen flex antialiased transition-colors duration-200">

  @php
    $menus = [
      ['route' => 'guru.bk.home', 'icon' => 'fa-gauge-high', 'label' => 'Dashboard'],
      ['route' => 'guru.bk.laporan.index', 'icon' => 'fa-inbox', 'label' => 'Laporan Masuk'],
      ['route' => 'guru.bk.kasus.index', 'icon' => 'fa-folder-open', 'label' => 'Manajemen Kasus'],
      ['route' => 'guru.bk.konseling.index', 'icon' => 'fa-comments', 'label' => 'Konseling'],
      ['route' => 'guru.bk.pemantauan.index', 'icon' => 'fa-clipboard-check', 'label' => 'Tugas Pemantauan'],
      ['route' => 'guru.bk.export.index', 'icon' => 'fa-file-export', 'label' => 'Export Data'],
      ['route' => 'guru.bk.pengaturan.index', 'icon' => 'fa-gear', 'label' => 'Pengaturan Website'],
    ];
  @endphp

  <!-- Sidebar Desktop -->
  <aside class="hidden lg:flex w-64 bg-surface border-r border-line p-5 flex-col justify-between shrink-0">
    <div class="space-y-6">
      <div class="flex items-center gap-3 px-1">
        <div class="w-9 h-9 rounded-xl bg-primary text-on flex items-center justify-center"><i class="fa-solid fa-shield-heart text-sm"></i></div>
        <div>
          <div class="font-head font-bold text-sm">LaporBullying</div>
          <div class="text-[11px] text-muted">Panel Guru BK</div>
        </div>
      </div>

      <nav class="space-y-1 text-xs font-medium">
        @foreach ($menus as $m)
          @php $active = request()->routeIs($m['route']); @endphp
          <a wire:navigate href="{{ route($m['route']) }}"
             class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl transition {{ $active ? 'bg-soft text-primary font-semibold' : 'text-muted hover:bg-bg hover:text-ink' }}">
            <i class="fa-solid {{ $m['icon'] }} w-4 text-center"></i>
            <span>{{ $m['label'] }}</span>
          </a>
        @endforeach
      </nav>
    </div>

    <div class="pt-4 border-t border-line text-xs space-y-2">
      <div>
        <p class="font-semibold text-ink">{{ auth()->user()->name ?? 'Guru BK' }}</p>
        <p class="text-muted">{{ auth()->user()->email ?? 'bk1@safevoice.sch.id' }}</p>
      </div>
      <a href="{{ url('/profil') }}" class="inline-block text-primary font-semibold hover:underline">Profil / Keluar</a>
    </div>
  </aside>

  <!-- Mobile Drawer -->
  <div id="mobile-drawer" class="hidden fixed inset-0 z-40 bg-black/40 lg:hidden">
    <div class="w-64 h-full bg-surface border-r border-line p-5 flex flex-col justify-between">
      <div class="space-y-5">
        <div class="flex items-center justify-between">
          <span class="font-head font-bold text-sm">Menu Guru BK</span>
          <button type="button" onclick="toggleDrawer(false)" class="w-8 h-8 rounded-lg border border-line text-xs"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <nav class="space-y-1 text-xs font-medium">
          @foreach ($menus as $m)
            @php $active = request()->routeIs($m['route']); @endphp
            <a wire:navigate href="{{ route($m['route']) }}"
               class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl {{ $active ? 'bg-soft text-primary font-semibold' : 'text-muted hover:bg-bg' }}">
              <i class="fa-solid {{ $m['icon'] }} w-4 text-center"></i>
              <span>{{ $m['label'] }}</span>
            </a>
          @endforeach
        </nav>
      </div>
      <a href="{{ url('/profil') }}" class="text-xs text-primary font-semibold">Profil / Keluar</a>
    </div>
  </div>

  <!-- Konten Kanan -->
  <div class="flex-1 flex flex-col min-w-0">
    <header class="h-16 bg-surface border-b border-line px-4 sm:px-6 flex items-center justify-between gap-3">
      <div class="flex items-center gap-3">
        <button type="button" onclick="toggleDrawer(true)" class="lg:hidden w-9 h-9 rounded-lg border border-line flex items-center justify-center text-sm" aria-label="Buka Menu">
          <i class="fa-solid fa-bars"></i>
        </button>
        <h1 class="font-head font-bold text-base sm:text-lg truncate">@yield('header', 'Dashboard Guru BK')</h1>
      </div>
      <div class="flex items-center gap-2.5">
        <button id="theme-toggle" type="button" class="px-2.5 py-1.5 text-xs font-semibold border border-line bg-bg text-ink rounded-lg hover:border-primary transition" aria-label="Ganti Tema">
          <i id="theme-icon" class="fa-solid fa-moon"></i>
        </button>
        <a href="{{ url('/profil') }}" class="w-8 h-8 rounded-full bg-soft text-primary flex items-center justify-center text-xs font-bold">BK</a>
      </div>
    </header>

    <main class="flex-1 p-4 sm:p-6 max-w-6xl w-full mx-auto space-y-6">
      @if (session('success'))
        <div class="p-3.5 rounded-xl border text-xs font-semibold" style="border-color: var(--c-ok); color: var(--c-ok); background: color-mix(in srgb, var(--c-ok) 10%, transparent);">
          {{ session('success') }}
        </div>
      @endif

      @yield('content')
    </main>
  </div>

  <!-- Full-Screen Popup SOS Alarm Guru BK -->
  <div id="bk-sos-overlay" role="alertdialog" aria-modal="true" aria-labelledby="bk-sos-title">
    <!-- 1. [logo sos] -->
    <div class="bk-sos-ringbox">
      <div class="bk-sos-ring"></div>
      <div class="bk-sos-ring r2"></div>
      <div class="bk-sos-bell">
        <i class="fa-solid fa-bell"></i>
      </div>
    </div>

    <!-- 2. [judul] -->
    <h2 id="bk-sos-title" class="bk-sos-title">DARURAT SOS AKTIF</h2>

    <!-- 3. [nama - kelas] -->
    <div id="bk-sos-student" class="bk-sos-student">-</div>

    <!-- 4. [tempat] -->
    <div class="bk-sos-loc">
      <i class="fa-solid fa-location-dot"></i>
      <span id="bk-sos-lokasi">-</span>
      <span id="bk-sos-waktu" style="opacity:.75;font-size:12px;"></span>
    </div>

    <!-- 5. [penutup mematikan alarm] -->
    <div id="bk-sl" class="bk-sl">
      <div id="bk-sl-fill" class="bk-sl-fill"></div>
      <span class="bk-sl-label">Geser untuk mematikan alarm</span>
      <div id="bk-sl-handle" class="bk-sl-handle" role="slider" aria-label="Geser ke kanan untuk mematikan alarm">
        <i class="fa-solid fa-chevron-right"></i>
      </div>
    </div>
  </div>

  <script>
    const THEMES = {
      light: { bg: '#f3f8f7', surface: '#ffffff', soft: '#dcf0ec', line: '#d3e2de', ink: '#12302c', muted: '#56706c', primary: '#0f766e', on: '#ffffff', ok: '#15803d', warn: '#b45309', bad: '#b91c1c' },
      dark:  { bg: '#0b1615', surface: '#12221f', soft: '#17342f', line: '#25413c', ink: '#e6f3f0', muted: '#92b2ab', primary: '#2dd4bf', on: '#042f2a', ok: '#4ade80', warn: '#fbbf24', bad: '#f87171' }
    };
    let mode = localStorage.getItem('lb_theme') || 'light';
    function applyMode(m) {
      mode = m; localStorage.setItem('lb_theme', m);
      Object.entries(THEMES[m]).forEach(([k, v]) => document.documentElement.style.setProperty('--c-' + k, v));
      document.documentElement.classList.toggle('dark', m === 'dark');
      const icon = document.getElementById('theme-icon');
      if (icon) icon.className = m === 'dark' ? 'fa-solid fa-sun' : 'fa-solid fa-moon';
    }
    const themeBtn = document.getElementById('theme-toggle');
    if (themeBtn) themeBtn.addEventListener('click', () => applyMode(mode === 'light' ? 'dark' : 'light'));
    applyMode(mode);
    document.addEventListener('livewire:navigated', () => applyMode(localStorage.getItem('lb_theme') || 'light'));

    function toggleDrawer(open) {
      document.getElementById('mobile-drawer')?.classList.toggle('hidden', !open);
    }

    (function () {
      const SOS_AKTIF_URL = @json(route('guru.bk.sos.aktif'));
      const SOS_CSRF = @json(csrf_token());
      let activeSosId = null;
      let isClosing = false;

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
        const { fill, handle } = getEls();
        if (!handle || !fill) return;
        handle.style.transition = 'transform 0.2s ease';
        fill.style.transition = 'width 0.2s ease';
        handle.style.transform = 'translateX(0px)';
        fill.style.width = '60px';
      }

      function showSos(sos) {
        const { overlay, student, lokasi, waktu } = getEls();
        if (!overlay) return;
        activeSosId = sos.id;
        student.textContent = `${sos.nama} — ${sos.kelas}`;
        lokasi.textContent = sos.lokasi || 'Lokasi belum dipilih';
        waktu.textContent = sos.waktu ? `(${sos.waktu})` : '';
        overlay.classList.add('show');
        document.body.style.overflow = 'hidden';
      }

      function hideSos() {
        const { overlay } = getEls();
        activeSosId = null;
        if (overlay) overlay.classList.remove('show');
        document.body.style.overflow = '';
        resetSlider();
      }

      async function checkSosAktif() {
        if (isClosing) return;
        try {
          const res = await fetch(SOS_AKTIF_URL, {
            headers: { 'Accept': 'application/json' },
            credentials: 'same-origin',
            cache: 'no-store'
          });
          if (!res.ok) return;
          const data = await res.json();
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
        const targetId = activeSosId;
        hideSos();
        try {
          await fetch(`/guru/bk/sos/${targetId}/selesai`, {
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
        const { track, fill, handle } = getEls();
        if (!track || !fill || !handle || handle.dataset.bound === '1') return;
        handle.dataset.bound = '1';

        let dragging = false;
        let startX = 0;
        let maxDrag = 0;

        handle.addEventListener('pointerdown', (e) => {
          dragging = true;
          startX = e.clientX;
          maxDrag = Math.max(0, track.clientWidth - handle.offsetWidth - 8);
          handle.style.transition = 'none';
          fill.style.transition = 'none';
          handle.setPointerCapture?.(e.pointerId);
        });

        handle.addEventListener('pointermove', (e) => {
          if (!dragging) return;
          const dx = Math.min(Math.max(0, e.clientX - startX), maxDrag);
          handle.style.transform = `translateX(${dx}px)`;
          fill.style.width = `${dx + 60}px`;
          if (maxDrag > 0 && dx >= maxDrag * 0.82) {
            dragging = false;
            handle.style.transform = `translateX(${maxDrag}px)`;
            fill.style.width = '100%';
            dismissSos();
          }
        });

        const endDrag = () => {
          if (!dragging) return;
          dragging = false;
          resetSlider();
        };
        handle.addEventListener('pointerup', endDrag);
        handle.addEventListener('pointercancel', endDrag);
      }

      if (window.__bkSosInterval) {
        clearInterval(window.__bkSosInterval);
      }
      bindSlider();
      checkSosAktif();
      window.__bkSosInterval = setInterval(checkSosAktif, 5000);

      document.addEventListener('livewire:navigated', () => {
        bindSlider();
        checkSosAktif();
      });
    })();
  </script>
  @livewireScripts
</body>
</html>
