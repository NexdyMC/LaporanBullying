// Utilitas bersama untuk semua halaman prototipe Dashboard Staf LaporBullying.
// Menggunakan Palet A (Teduh / Teal) dan font Poppins + Inter agar seragam dengan home-siswa.html.

const TEMA = {
  light: {
    bg: '#f3f8f7', surface: '#ffffff', line: '#d3e2de', text: '#12302c', muted: '#56706c',
    primary: '#0f766e', on: '#ffffff', soft: '#dcf0ec', ok: '#15803d', warn: '#b45309', bad: '#b91c1c'
  },
  dark: {
    bg: '#0b1615', surface: '#12221f', line: '#25413c', text: '#e6f3f0', muted: '#92b2ab',
    primary: '#2dd4bf', on: '#042f2a', soft: '#17342f', ok: '#4ade80', warn: '#fbbf24', bad: '#f87171'
  }
};

tailwind.config = {
  darkMode: 'class',
  theme: {
    extend: {
      colors: Object.fromEntries(Object.keys(TEMA.light).map(k => [k, 'var(--c-' + k + ')'])),
      fontFamily: { head: ['Poppins', 'sans-serif'], body: ['Inter', 'sans-serif'] }
    }
  }
};

function setTema(m) {
  const r = document.documentElement;
  Object.entries(TEMA[m]).forEach(([k, v]) => r.style.setProperty('--c-' + k, v));
  r.classList.toggle('dark', m === 'dark');
  r.dataset.tema = m;
}

(function initTema() {
  let tersimpan = null;
  try { tersimpan = localStorage.getItem('tema'); } catch (e) {}
  setTema(tersimpan || (matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light'));
})();

const STAFF_ROLES = {
  gurubk: {
    panel: 'Panel Guru BK',
    user: 'Ibu Ratna Dewi, S.Pd.',
    sub: 'NIP 19850101 • Guru BK',
    initials: 'RD',
    menu: [
      { id: 'home', label: 'Dashboard', icon: 'fa-house', href: 'dashboard-home-gurubk.html' },
      { id: 'laporan', label: 'Semua Laporan', icon: 'fa-inbox', href: 'dashboard-laporan-gurubk.html', badge: '10' },
      { id: 'reopen', label: 'Kasus Reopen', icon: 'fa-rotate-left', href: 'dashboard-reopen-gurubk.html', badge: '1', badgeTone: 'bad' },
      { id: 'sos', label: 'Piket SOS', icon: 'fa-phone-volume', href: 'dashboard-sos-gurubk.html' }
    ]
  },
  wali: {
    panel: 'Panel Guru Wali',
    user: 'Bapak Agus Santoso, S.Kom.',
    sub: 'Wali Kelas X RPL 1',
    initials: 'AS',
    menu: [
      { id: 'home', label: 'Dashboard', icon: 'fa-house', href: 'dashboard-home-wali.html' },
      { id: 'laporan', label: 'Laporan Kelas Saya', icon: 'fa-folder-open', href: 'dashboard-laporan-wali.html', badge: '3' },
      { id: 'siswa', label: 'Daftar Siswa Kelas', icon: 'fa-users', href: 'dashboard-siswa-wali.html' }
    ]
  },
  admin: {
    panel: 'Panel Admin Sekolah',
    user: 'Administrator',
    sub: 'ADM001 • Pengelola Sistem',
    initials: 'AD',
    menu: [
      { id: 'home', label: 'Dashboard', icon: 'fa-house', href: 'dashboard-home-admin.html' },
      { id: 'pengguna', label: 'Data Pengguna', icon: 'fa-user-gear', href: 'dashboard-pengguna-admin.html' },
      { id: 'kelas', label: 'Data Kelas & Wali', icon: 'fa-chalkboard-user', href: 'dashboard-kelas-admin.html' },
      { id: 'kategori', label: 'Kategori Bullying', icon: 'fa-tags', href: 'dashboard-kategori-admin.html' }
    ]
  }
};

function badgeHtml(text, tone = 'primary') {
  return `<span class="text-xs font-semibold px-2.5 py-1 rounded-md inline-flex items-center gap-1" style="color:var(--c-${tone});background:color-mix(in srgb,var(--c-${tone}) 14%,transparent)">${text}</span>`;
}

function showToast(msg, tone = 'ok') {
  let $box = $('#toast-container');
  if (!$box.length) {
    $box = $('<div id="toast-container" class="fixed bottom-4 right-4 z-50 space-y-2 max-w-sm"></div>').appendTo('body');
  }
  const icon = tone === 'bad' ? 'fa-circle-exclamation' : tone === 'warn' ? 'fa-triangle-exclamation' : 'fa-circle-check';
  const $t = $(`
    <div class="bg-surface border border-line shadow-lg rounded-xl px-4 py-3 flex items-center gap-2.5 text-xs font-medium">
      <i class="fa-solid ${icon} text-sm" style="color:var(--c-${tone})"></i>
      <span class="flex-1">${msg}</span>
    </div>
  `).appendTo($box);
  setTimeout(() => $t.fadeOut(200, () => $t.remove()), 2800);
}

function initStaffShell({ role, activeMenu, pageTitle, headerRightHtml = '' }) {
  const cfg = STAFF_ROLES[role];
  const darkPanelStyle = Object.entries(TEMA.dark).map(([k, v]) => `--c-${k}:${v}`).join(';');
  const navHtml = cfg.menu.map(m => {
    const active = m.id === activeMenu;
    const cls = active
      ? 'bg-soft text-primary font-semibold'
      : 'text-muted hover:text-text hover:bg-soft/50';
    const bdg = m.badge
      ? `<span class="ml-auto text-[11px] font-bold px-2 py-0.5 rounded-full" style="color:var(--c-${m.badgeTone || 'primary'});background:color-mix(in srgb,var(--c-${m.badgeTone || 'primary'}) 15%,transparent)">${m.badge}</span>`
      : '';
    return `<a href="${m.href}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm transition ${cls}">
      <i class="fa-solid ${m.icon} w-4 text-center"></i>
      <span>${m.label}</span>${bdg}
    </a>`;
  }).join('');

  const shellHtml = `
    <div class="min-h-screen flex">
      <!-- Sidebar Desktop (selalu tema gelap) -->
      <aside style="${darkPanelStyle}" class="hidden lg:flex w-64 bg-surface text-text border-r border-line p-5 flex-col justify-between shrink-0 sticky top-0 h-screen">
        <div class="space-y-6">
          <a href="${cfg.menu[0].href}" class="flex items-center gap-2.5 px-1">
            <span class="w-9 h-9 rounded-full bg-primary text-on flex items-center justify-center"><i class="fa-solid fa-shield-heart text-sm"></i></span>
            <div>
              <div class="font-head font-bold text-base leading-tight">LaporBullying</div>
              <div class="text-[11px] text-muted">${cfg.panel}</div>
            </div>
          </a>
          <nav class="space-y-1">${navHtml}</nav>
        </div>
        <div class="pt-4 border-t border-line space-y-3">
          <div class="flex items-center gap-2.5 px-1">
            <div class="w-9 h-9 rounded-full bg-soft text-primary text-xs font-bold flex items-center justify-center shrink-0">${cfg.initials}</div>
            <div class="min-w-0">
              <p class="text-xs font-semibold truncate">${cfg.user}</p>
              <p class="text-[11px] text-muted truncate">${cfg.sub}</p>
            </div>
          </div>
          <div class="flex items-center justify-between text-xs px-1">
            <span class="text-muted">Scope: Internal Sekolah</span>
            <a href="home-siswa.html" class="text-primary font-semibold hover:underline">Keluar</a>
          </div>
        </div>
      </aside>

      <!-- Mobile Drawer (selalu tema gelap) -->
      <div id="mobile-drawer" class="hidden fixed inset-0 z-40 bg-black/40 lg:hidden">
        <div style="${darkPanelStyle}" class="w-64 h-full bg-surface text-text border-r border-line p-5 flex flex-col justify-between">
          <div class="space-y-6">
            <div class="flex items-center justify-between">
              <span class="font-head font-bold text-sm">${cfg.panel}</span>
              <button id="drawer-close" class="w-8 h-8 rounded-lg border border-line text-muted hover:text-text" aria-label="Tutup menu"><i class="fa-solid fa-xmark"></i></button>
            </div>
            <nav class="space-y-1">${navHtml}</nav>
          </div>
          <div class="pt-4 border-t border-line text-xs">
            <p class="font-semibold">${cfg.user}</p>
            <p class="text-muted">${cfg.sub}</p>
          </div>
        </div>
      </div>

      <!-- Area Utama -->
      <div class="flex-1 flex flex-col min-w-0">
        <header class="sticky top-0 z-20 h-16 bg-surface/95 backdrop-blur border-b border-line px-4 sm:px-6 flex items-center justify-between gap-3">
          <div class="flex items-center gap-3 min-w-0">
            <button id="drawer-open" class="lg:hidden w-9 h-9 rounded-lg border border-line flex items-center justify-center text-sm" aria-label="Buka menu">
              <i class="fa-solid fa-bars"></i>
            </button>
            <h1 class="font-head font-bold text-base sm:text-lg truncate">${pageTitle}</h1>
          </div>
          <div class="flex items-center gap-2 shrink-0">
            ${headerRightHtml}
            <button id="btn-tema" class="w-9 h-9 rounded-lg border border-line text-muted hover:text-text" aria-label="Ganti tema terang atau gelap">
              <i class="fa-solid fa-moon"></i>
            </button>
          </div>
        </header>
        <main id="staff-main" class="flex-1 p-4 sm:p-6 max-w-6xl w-full mx-auto space-y-6"></main>
      </div>
    </div>
  `;

  const $content = $('#page-content').detach();
  $('body').prepend(shellHtml);
  $('#staff-main').append($content.removeClass('hidden'));

  const syncIcon = () => $('#btn-tema i').attr('class', 'fa-solid ' + (document.documentElement.dataset.tema === 'dark' ? 'fa-sun' : 'fa-moon'));
  syncIcon();
  $('#btn-tema').on('click', () => {
    const m = document.documentElement.dataset.tema === 'dark' ? 'light' : 'dark';
    setTema(m); syncIcon();
    try { localStorage.setItem('tema', m); } catch (e) {}
  });

  $('#drawer-open').on('click', () => $('#mobile-drawer').removeClass('hidden'));
  $('#drawer-close, #mobile-drawer').on('click', function (e) {
    if (e.target === this || e.currentTarget.id === 'drawer-close') $('#mobile-drawer').addClass('hidden');
  });
}
