<!-- Lapisan gelap saat sidebar terbuka di HP -->
<div id="sb-ov" class="fixed inset-0 z-40 hidden bg-black/60 backdrop-blur-sm lg:hidden"></div>

<!-- ================= SIDEBAR STAFF ================= -->
<aside id="sidebar" class="thin-scroll fixed inset-y-0 left-0 z-50 flex h-full w-64 shrink-0 -translate-x-full flex-col overflow-y-auto border-r border-f-line bg-f-bg text-f-text shadow-2xl transition-transform duration-300 ease-in-out lg:static lg:sticky lg:top-0 lg:z-auto lg:h-screen lg:translate-x-0 lg:shadow-none" aria-label="Navigasi samping">
  <div class="flex h-20 shrink-0 items-center justify-between gap-3 border-b border-f-line px-6">
    <div class="flex min-w-0 items-center gap-3">
      <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-f-accent text-f-on"><i class="fa-solid fa-shield-heart" aria-hidden="true"></i></span>
      <div class="min-w-0">
        <p class="truncate font-heading text-sm font-semibold leading-tight">Lapor<span class="text-f-accent">Bullying</span></p>
        <p class="truncate text-[11px] text-f-muted">{{ $roleLabel ?? 'Guru BK' }}</p>
      </div>
    </div>
    <button type="button" id="sb-close" class="-mr-2 rounded-lg p-2 text-f-muted hover:bg-f-line/50 hover:text-f-text lg:hidden" aria-label="Tutup navigasi"><i class="fa-solid fa-xmark text-lg" aria-hidden="true"></i></button>
  </div>

  <nav class="flex-1 space-y-1.5 px-3 py-6" aria-label="Menu utama">
    <p class="mb-2 px-3 text-[11px] font-semibold uppercase tracking-widest text-f-muted">Menu Utama</p>
    <ul class="space-y-1.5">
      <li>
        <a wire:navigate href="{{ route('guru.bk.home') }}" class="flex items-center gap-3 rounded-xl border-l-4 px-3 py-2.5 text-sm font-medium {{ request()->routeIs('guru.bk.home') ? 'border-f-accent bg-f-accent/10 text-f-accent' : 'border-transparent text-f-muted hover:bg-f-line/40 hover:text-f-text' }}" @if(request()->routeIs('guru.bk.home')) aria-current="page" @endif>
          <i class="fa-solid fa-chart-pie fa-lg w-5 text-center" aria-hidden="true"></i>Dashboard
        </a>
      </li>
      <li>
        <a wire:navigate href="{{ route('guru.bk.laporan.index') }}" class="flex items-center gap-3 rounded-xl border-l-4 px-3 py-2.5 text-sm font-medium {{ request()->routeIs('guru.bk.laporan.*') ? 'border-f-accent bg-f-accent/10 text-f-accent' : 'border-transparent text-f-muted hover:bg-f-line/40 hover:text-f-text' }}" @if(request()->routeIs('guru.bk.laporan.*')) aria-current="page" @endif>
          <i class="fa-solid fa-inbox fa-lg w-5 text-center" aria-hidden="true"></i>Laporan Masuk
        </a>
      </li>
      <li>
        <a wire:navigate href="{{ route('guru.bk.reopen.index') }}" class="flex items-center gap-3 rounded-xl border-l-4 px-3 py-2.5 text-sm font-medium {{ request()->routeIs('guru.bk.reopen.*') ? 'border-f-accent bg-f-accent/10 text-f-accent' : 'border-transparent text-f-muted hover:bg-f-line/40 hover:text-f-text' }}" @if(request()->routeIs('guru.bk.reopen.*')) aria-current="page" @endif>
          <i class="fa-solid fa-folder-open fa-lg w-5 text-center" aria-hidden="true"></i>Manajemen Kasus
        </a>
      </li>
      <li>
        <a wire:navigate href="{{ route('guru.bk.pemantauan.index') }}" class="flex items-center gap-3 rounded-xl border-l-4 px-3 py-2.5 text-sm font-medium {{ request()->routeIs('guru.bk.pemantauan.*') ? 'border-f-accent bg-f-accent/10 text-f-accent' : 'border-transparent text-f-muted hover:bg-f-line/40 hover:text-f-text' }}" @if(request()->routeIs('guru.bk.pemantauan.*')) aria-current="page" @endif>
          <i class="fa-solid fa-clipboard-check fa-lg w-5 text-center" aria-hidden="true"></i>Tugas Pemantauan
        </a>
      </li>
      <li>
        <a wire:navigate href="{{ route('guru.bk.sos.index') }}" class="flex items-center gap-3 rounded-xl border-l-4 px-3 py-2.5 text-sm font-medium {{ request()->routeIs('guru.bk.sos.*') ? 'border-f-accent bg-f-accent/10 text-f-accent' : 'border-transparent text-f-muted hover:bg-f-line/40 hover:text-f-text' }}" @if(request()->routeIs('guru.bk.sos.*')) aria-current="page" @endif>
          <i class="fa-solid fa-comments fa-lg w-5 text-center" aria-hidden="true"></i>Konseling &amp; SOS
        </a>
      </li>
      <li>
        <a wire:navigate href="{{ route('guru.bk.export.index') }}" class="flex items-center gap-3 rounded-xl border-l-4 px-3 py-2.5 text-sm font-medium {{ request()->routeIs('guru.bk.export.*') ? 'border-f-accent bg-f-accent/10 text-f-accent' : 'border-transparent text-f-muted hover:bg-f-line/40 hover:text-f-text' }}" @if(request()->routeIs('guru.bk.export.*')) aria-current="page" @endif>
          <i class="fa-solid fa-file-export fa-lg w-5 text-center" aria-hidden="true"></i>Export Data
        </a>
      </li>
      <li>
        <a wire:navigate href="{{ route('guru.bk.settings.index') }}" class="flex items-center gap-3 rounded-xl border-l-4 px-3 py-2.5 text-sm font-medium {{ request()->routeIs('guru.bk.settings.*') ? 'border-f-accent bg-f-accent/10 text-f-accent' : 'border-transparent text-f-muted hover:bg-f-line/40 hover:text-f-text' }}" @if(request()->routeIs('guru.bk.settings.*')) aria-current="page" @endif>
          <i class="fa-solid fa-gear fa-lg w-5 text-center" aria-hidden="true"></i>Pengaturan
        </a>
      </li>
    </ul>
  </nav>

  <div class="shrink-0 space-y-1.5 border-t border-f-line px-3 py-5">
    <a href="{{ route('profil') }}" class="flex items-center gap-3 rounded-xl border-l-4 border-transparent px-3 py-2.5 text-sm font-medium text-f-muted hover:bg-f-line/40 hover:text-f-text"><i class="fa-solid fa-user fa-lg w-5 text-center" aria-hidden="true"></i>Profil</a>
    <a href="{{ route('login') }}" class="flex items-center gap-3 rounded-xl border-l-4 border-transparent px-3 py-2.5 text-sm font-medium text-f-muted hover:border-[rgb(var(--bad))] hover:bg-[rgb(var(--bad)/.18)] hover:text-[rgb(var(--bad))]"><i class="fa-solid fa-right-from-bracket fa-lg w-5 text-center" aria-hidden="true"></i>Logout</a>
  </div>
</aside>
