<!-- ================= NAVBAR SISWA (v2) ================= -->
<header class="sticky top-0 z-40 border-b border-line bg-bg/80 backdrop-blur">
  <nav class="mx-auto flex h-16 max-w-6xl items-center justify-between gap-4 px-4 sm:px-6" aria-label="Navigasi utama">
    <a href="{{ route('siswa.home') }}" class="flex items-center gap-2.5 font-heading text-lg font-semibold tracking-tight" aria-label="LaporBullying, Home">
      <span class="grid h-9 w-9 place-items-center rounded-xl bg-primary text-on"><i class="fa-solid fa-shield-heart" aria-hidden="true"></i></span>
      <span class="hidden sm:inline">Lapor<span class="text-primary">Bullying</span></span>
    </a>
    <ul id="nav-desktop" class="hidden items-center gap-1 md:flex">
      <li>
        <a wire:navigate href="{{ route('siswa.home') }}" class="flex items-center gap-2 rounded-lg px-3.5 py-2 nav-link font-heading text-sm font-medium transition {{ request()->routeIs('siswa.home') ? 'bg-soft text-primary' : 'text-muted hover:text-text' }}" @if(request()->routeIs('siswa.home')) aria-current="page" @endif>
          <i class="fa-solid fa-house" aria-hidden="true"></i>Home
        </a>
      </li>
      <li>
        <a wire:navigate href="{{ route('siswa.laporan.index') }}" class="flex items-center gap-2 rounded-lg px-3.5 py-2 nav-link font-heading text-sm font-medium transition {{ request()->routeIs('siswa.laporan.*') ? 'bg-soft text-primary' : 'text-muted hover:text-text' }}" @if(request()->routeIs('siswa.laporan.*')) aria-current="page" @endif>
          <i class="fa-solid fa-pen-to-square" aria-hidden="true"></i>Laporan
        </a>
      </li>
      <li>
        <a wire:navigate href="{{ route('siswa.riwayat') }}" class="flex items-center gap-2 rounded-lg px-3.5 py-2 nav-link font-heading text-sm font-medium transition {{ request()->routeIs('siswa.riwayat') ? 'bg-soft text-primary' : 'text-muted hover:text-text' }}" @if(request()->routeIs('siswa.riwayat')) aria-current="page" @endif>
          <i class="fa-solid fa-clock-rotate-left" aria-hidden="true"></i>Riwayat
        </a>
      </li>
      <li>
        <a wire:navigate href="{{ route('siswa.darurat') }}" class="flex items-center gap-2 rounded-lg px-3.5 py-2 nav-link font-heading text-sm font-medium transition {{ request()->routeIs('siswa.darurat') ? 'bg-soft text-primary' : 'text-muted hover:text-text' }}" @if(request()->routeIs('siswa.darurat')) aria-current="page" @endif>
          <i class="fa-solid fa-triangle-exclamation text-[rgb(var(--bad))]" aria-hidden="true"></i>Darurat
        </a>
      </li>
    </ul>

    <div class="flex items-center gap-2">
      <button type="button" class="theme-toggle grid h-10 w-10 place-items-center rounded-xl border border-line bg-surface text-muted transition hover:text-text" aria-label="Ganti ke mode terang" aria-pressed="true">
        <i class="fa-solid fa-sun" aria-hidden="true"></i>
      </button>

      <div class="relative">
        @php
          $navParts = preg_split('/\s+/', trim(auth()->user()->name ?? 'User'));
          $navIni = strtoupper(substr($navParts[0] ?? 'U', 0, 1) . substr($navParts[1] ?? '', 0, 1));
        @endphp
        <button id="user-btn" type="button" class="flex items-center gap-2 rounded-xl border border-line bg-surface py-1 pl-3 pr-1 transition hover:border-primary" aria-haspopup="menu" aria-expanded="false" aria-controls="user-menu">
          <span class="hidden text-sm font-medium sm:inline" id="user-name">{{ auth()->user()->name ?? 'Siswa' }}</span>
          <span class="ico-primary grid h-8 w-8 place-items-center rounded-lg font-heading text-xs font-semibold" id="user-ini" aria-hidden="true">{{ $navIni }}</span>
        </button>
        <ul id="user-menu" role="menu" class="absolute right-0 mt-2 hidden w-44 rounded-xl border border-line bg-surface p-1.5 text-sm shadow-xl">
          <li role="none"><a wire:navigate role="menuitem" href="{{ route('profil') }}" class="flex items-center gap-2.5 rounded-lg px-3 py-2 hover:bg-soft {{ request()->routeIs('profil') ? 'bg-soft text-primary font-semibold' : '' }}"><i class="fa-solid fa-user w-4 text-center text-muted" aria-hidden="true"></i>Profil</a></li>
          <li role="none"><a role="menuitem" href="{{ route('login') }}" class="flex items-center gap-2.5 rounded-lg px-3 py-2 hover:bg-soft"><i class="fa-solid fa-right-from-bracket w-4 text-center text-muted" aria-hidden="true"></i>Keluar</a></li>
        </ul>
      </div>

      <button id="menu-btn" type="button" class="grid h-10 w-10 place-items-center rounded-xl border border-line bg-surface md:hidden" aria-label="Buka menu" aria-expanded="false" aria-controls="mobile-panel">
        <i class="fa-solid fa-bars" aria-hidden="true"></i>
      </button>
    </div>
  </nav>
  <div id="mobile-panel" class="hidden border-t border-line md:hidden">
    <ul id="nav-mobile" class="space-y-1 p-3">
      <li><a href="{{ route('siswa.home') }}" class="flex items-center gap-3 rounded-xl px-4 py-3 font-heading text-sm font-medium transition {{ request()->routeIs('siswa.home') ? 'bg-soft text-primary' : 'text-muted hover:text-text' }}"><i class="fa-solid fa-house" aria-hidden="true"></i>Home</a></li>
      <li><a href="{{ route('siswa.laporan.index') }}" class="flex items-center gap-3 rounded-xl px-4 py-3 font-heading text-sm font-medium transition {{ request()->routeIs('siswa.laporan.*') ? 'bg-soft text-primary' : 'text-muted hover:text-text' }}"><i class="fa-solid fa-pen-to-square" aria-hidden="true"></i>Laporan</a></li>
      <li><a href="{{ route('siswa.riwayat') }}" class="flex items-center gap-3 rounded-xl px-4 py-3 font-heading text-sm font-medium transition {{ request()->routeIs('siswa.riwayat') ? 'bg-soft text-primary' : 'text-muted hover:text-text' }}"><i class="fa-solid fa-clock-rotate-left" aria-hidden="true"></i>Riwayat</a></li>
      <li><a href="{{ route('siswa.darurat') }}" class="flex items-center gap-3 rounded-xl px-4 py-3 font-heading text-sm font-medium transition {{ request()->routeIs('siswa.darurat') ? 'bg-soft text-primary' : 'text-muted hover:text-text' }}"><i class="fa-solid fa-triangle-exclamation text-[rgb(var(--bad))]" aria-hidden="true"></i>Darurat</a></li>
    </ul>
  </div>
</header>
