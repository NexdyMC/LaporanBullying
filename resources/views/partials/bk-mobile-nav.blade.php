<!-- ===== Navigasi bawah (HP) ===== -->
<nav class="fixed inset-x-0 bottom-0 z-40 border-t border-f-line bg-f-bg/95 px-2 py-2 shadow-xl backdrop-blur-md lg:hidden" aria-label="Navigasi bawah">
  <ul class="mx-auto flex w-full max-w-lg items-center justify-around gap-1">
    <li class="min-w-0 flex-1">
      <a href="{{ route('guru.bk.home') }}" class="relative flex flex-col items-center gap-1 rounded-lg px-1 py-2 text-[11px] font-semibold {{ request()->routeIs('guru.bk.home') ? 'bg-f-accent/10 text-f-accent' : 'text-f-muted' }}">
        <i class="fa-solid fa-chart-pie text-base" aria-hidden="true"></i><span class="truncate">Dashboard</span>
      </a>
    </li>
    <li class="min-w-0 flex-1">
      <a href="{{ route('guru.bk.laporan.index') }}" class="relative flex flex-col items-center gap-1 rounded-lg px-1 py-2 text-[11px] font-semibold {{ request()->routeIs('guru.bk.laporan.*') ? 'bg-f-accent/10 text-f-accent' : 'text-f-muted' }}">
        <i class="fa-solid fa-inbox text-base" aria-hidden="true"></i><span class="truncate">Laporan</span>
      </a>
    </li>
    <li class="min-w-0 flex-1">
      <a href="{{ route('guru.bk.reopen.index') }}" class="relative flex flex-col items-center gap-1 rounded-lg px-1 py-2 text-[11px] font-semibold {{ request()->routeIs('guru.bk.reopen.*') ? 'bg-f-accent/10 text-f-accent' : 'text-f-muted' }}">
        <i class="fa-solid fa-folder-open text-base" aria-hidden="true"></i><span class="truncate">Kasus</span>
      </a>
    </li>
    <li class="min-w-0 flex-1">
      <a href="{{ route('guru.bk.pemantauan.index') }}" class="relative flex flex-col items-center gap-1 rounded-lg px-1 py-2 text-[11px] font-semibold {{ request()->routeIs('guru.bk.pemantauan.*') ? 'bg-f-accent/10 text-f-accent' : 'text-f-muted' }}">
        <i class="fa-solid fa-clipboard-check text-base" aria-hidden="true"></i><span class="truncate">Pantau</span>
      </a>
    </li>
    <li class="min-w-0 flex-1">
      <button type="button" id="sheet-open" class="flex w-full flex-col items-center gap-1 rounded-lg px-1 py-2 text-[11px] font-semibold text-f-muted" aria-haspopup="dialog" aria-controls="sheet">
        <i class="fa-solid fa-bars text-base" aria-hidden="true"></i><span>Menu</span>
      </button>
    </li>
  </ul>
</nav>

<!-- ===== Lembar menu (HP) ===== -->
<div id="sheet-ov" class="fixed inset-0 z-50 hidden bg-black/60 backdrop-blur-sm lg:hidden"></div>
<div id="sheet" inert class="fixed inset-x-0 bottom-0 z-50 translate-y-full rounded-t-3xl border-t border-line bg-surface p-4 shadow-2xl transition-transform duration-300 ease-out lg:hidden" role="dialog" aria-modal="true" aria-labelledby="sheet-t">
  <div class="mx-auto mb-4 h-1.5 w-12 rounded-full bg-line"></div>
  <div class="mb-4 flex items-center gap-3 border-b border-line pb-4">
    <span class="grid h-12 w-12 shrink-0 place-items-center rounded-2xl bg-soft font-heading font-semibold text-primary">{{ mb_substr(auth()->user()->name ?? 'BK', 0, 2) }}</span>
    <div class="min-w-0 flex-1"><h2 id="sheet-t" class="truncate text-base font-bold leading-tight">{{ auth()->user()->name ?? 'Guru BK' }}</h2><p class="text-xs text-muted">{{ $roleLabel ?? 'Guru BK' }}</p></div>
    <button type="button" id="sheet-x" class="rounded-full p-2 text-muted hover:bg-soft" aria-label="Tutup menu"><i class="fa-solid fa-xmark text-lg" aria-hidden="true"></i></button>
  </div>
  <ul class="space-y-2.5">
    <li><a href="{{ route('guru.bk.sos.index') }}" class="flex items-center gap-3.5 rounded-2xl border border-line bg-soft/50 p-3.5 hover:bg-soft"><span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl border border-line bg-surface"><i class="fa-solid fa-comments text-lg" aria-hidden="true"></i></span><span class="min-w-0 flex-1"><span class="block text-sm font-bold">Konseling &amp; SOS</span><span class="block truncate text-xs text-muted">Jadwal konseling dan piket SOS</span></span><i class="fa-solid fa-chevron-right text-xs opacity-60" aria-hidden="true"></i></a></li>
    <li><a href="{{ route('profil') }}" class="flex items-center gap-3.5 rounded-2xl border border-line bg-soft/50 p-3.5 hover:bg-soft"><span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl border border-line bg-surface"><i class="fa-solid fa-user text-lg" aria-hidden="true"></i></span><span class="min-w-0 flex-1"><span class="block text-sm font-bold">Profil</span><span class="block truncate text-xs text-muted">Ubah email dan nomor WhatsApp</span></span><i class="fa-solid fa-chevron-right text-xs opacity-60" aria-hidden="true"></i></a></li>
    <li><a href="{{ route('login') }}" class="flex items-center gap-3.5 rounded-2xl border border-[rgb(var(--bad)/.4)] bg-[rgb(var(--bad)/.08)] p-3.5 text-[rgb(var(--bad))]"><span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl border border-line bg-surface"><i class="fa-solid fa-right-from-bracket text-lg" aria-hidden="true"></i></span><span class="min-w-0 flex-1"><span class="block text-sm font-bold">Logout</span><span class="block truncate text-xs opacity-80">Akhiri sesi</span></span><i class="fa-solid fa-chevron-right text-xs opacity-60" aria-hidden="true"></i></a></li>
  </ul>
</div>
