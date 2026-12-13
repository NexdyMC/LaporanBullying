<nav class="fixed inset-x-0 bottom-0 z-40 border-t border-f-line bg-f-bg/95 px-2 py-2 shadow-xl backdrop-blur-md lg:hidden" aria-label="Navigasi bawah">
  <ul class="mx-auto flex w-full max-w-lg items-center justify-around gap-1">
    <li class="min-w-0 flex-1">
      <a href="{{ route('admin.home') }}" class="flex flex-col items-center gap-1 rounded-lg px-1 py-2 text-[11px] font-semibold {{ request()->routeIs('admin.home') ? 'bg-f-accent/10 text-f-accent' : 'text-f-muted' }}">
        <i class="fa-solid fa-chart-pie text-base" aria-hidden="true"></i><span class="truncate">Dashboard</span>
      </a>
    </li>
    <li class="min-w-0 flex-1">
      <a href="{{ route('admin.pengguna.index') }}" class="flex flex-col items-center gap-1 rounded-lg px-1 py-2 text-[11px] font-semibold {{ request()->routeIs('admin.pengguna.*') ? 'bg-f-accent/10 text-f-accent' : 'text-f-muted' }}">
        <i class="fa-solid fa-users-gear text-base" aria-hidden="true"></i><span class="truncate">Pengguna</span>
      </a>
    </li>
    <li class="min-w-0 flex-1">
      <a href="{{ route('admin.kelas.index') }}" class="flex flex-col items-center gap-1 rounded-lg px-1 py-2 text-[11px] font-semibold {{ request()->routeIs('admin.kelas.*') ? 'bg-f-accent/10 text-f-accent' : 'text-f-muted' }}">
        <i class="fa-solid fa-school text-base" aria-hidden="true"></i><span class="truncate">Kelas</span>
      </a>
    </li>
    <li class="min-w-0 flex-1">
      <a href="{{ route('admin.kategori.index') }}" class="flex flex-col items-center gap-1 rounded-lg px-1 py-2 text-[11px] font-semibold {{ request()->routeIs('admin.kategori.*') ? 'bg-f-accent/10 text-f-accent' : 'text-f-muted' }}">
        <i class="fa-solid fa-tags text-base" aria-hidden="true"></i><span class="truncate">Kategori</span>
      </a>
    </li>
  </ul>
</nav>
