<nav class="fixed inset-x-0 bottom-0 z-40 border-t border-f-line bg-f-bg/95 px-2 py-2 shadow-xl backdrop-blur-md lg:hidden" aria-label="Navigasi bawah">
  <ul class="mx-auto flex w-full max-w-lg items-center justify-around gap-1">
    <li class="min-w-0 flex-1">
      <a href="{{ route('sekolah.home') }}" class="flex flex-col items-center gap-1 rounded-lg px-1 py-2 text-[11px] font-semibold {{ request()->routeIs('sekolah.home') ? 'bg-f-accent/10 text-f-accent' : 'text-f-muted' }}">
        <i class="fa-solid fa-chart-pie text-base" aria-hidden="true"></i><span class="truncate">Dashboard</span>
      </a>
    </li>
    <li class="min-w-0 flex-1">
      <a href="{{ route('sekolah.laporan.index') }}" class="flex flex-col items-center gap-1 rounded-lg px-1 py-2 text-[11px] font-semibold {{ request()->routeIs('sekolah.laporan.*') ? 'bg-f-accent/10 text-f-accent' : 'text-f-muted' }}">
        <i class="fa-solid fa-file-lines text-base" aria-hidden="true"></i><span class="truncate">Rekap</span>
      </a>
    </li>
    <li class="min-w-0 flex-1">
      <a href="{{ route('profil') }}" class="flex flex-col items-center gap-1 rounded-lg px-1 py-2 text-[11px] font-semibold text-f-muted">
        <i class="fa-solid fa-user text-base" aria-hidden="true"></i><span class="truncate">Profil</span>
      </a>
    </li>
    <li class="min-w-0 flex-1">
      <a href="{{ route('login') }}" class="flex flex-col items-center gap-1 rounded-lg px-1 py-2 text-[11px] font-semibold text-[rgb(var(--bad))]">
        <i class="fa-solid fa-right-from-bracket text-base" aria-hidden="true"></i><span class="truncate">Logout</span>
      </a>
    </li>
  </ul>
</nav>
