<!-- ================= TOPBAR GURU BK ================= -->
@php
  $staffName = auth()->user()->name ?? 'Bu Ratna Sari, S.Pd.';
  $staffParts = preg_split('/\s+/', trim(preg_replace('/^(Bu|Pak)\s+/i', '', $staffName)));
  $staffIni = collect($staffParts)->take(2)->map(fn ($w) => mb_substr($w, 0, 1))->implode('');
@endphp
<header class="sticky top-0 z-30 w-full border-b border-line bg-bg/85 backdrop-blur-md">
  <div class="flex h-20 items-center justify-between gap-4 px-4 sm:px-8">
    <div class="flex min-w-0 items-center gap-3">
      <button type="button" id="sb-open" class="grid h-10 w-10 shrink-0 place-items-center rounded-xl border border-line bg-surface transition hover:border-primary active:scale-95 lg:hidden" aria-label="Buka menu navigasi" aria-controls="sidebar"><i class="fa-solid fa-bars" aria-hidden="true"></i></button>
      <div class="min-w-0">
        <h1 class="truncate font-heading text-lg font-semibold sm:text-xl">{{ $pageTitle ?? 'Dashboard' }}</h1>
        <p class="mt-0.5 flex items-center gap-1.5 truncate text-xs text-muted">
          <span>{{ $roleLabel ?? 'Guru BK' }}</span>
          <i class="fa-solid fa-chevron-right text-[9px]" aria-hidden="true"></i>
          <span class="font-medium text-primary">{{ $pageTitle ?? 'Dashboard' }}</span>
        </p>
      </div>
    </div>
    <div class="flex shrink-0 items-center gap-3">
      <button type="button" class="theme-toggle grid h-10 w-10 place-items-center rounded-xl border border-line bg-surface text-muted transition hover:text-text" aria-label="Ganti ke mode terang" aria-pressed="true">
        <i class="fa-solid fa-sun" aria-hidden="true"></i>
      </button>
      <a href="{{ route('profil') }}" class="flex items-center gap-3" aria-label="Profil">
        <span class="grid h-10 w-10 place-items-center rounded-full border-2 border-primary/40 bg-soft font-heading text-sm font-semibold text-primary">{{ $staffIni ?: 'BK' }}</span>
        <span class="hidden text-right sm:block">
          <span class="block text-sm font-semibold leading-tight">{{ $staffName }}</span>
          <span class="block text-xs text-muted">{{ $roleLabel ?? 'Guru BK' }}</span>
        </span>
      </a>
    </div>
  </div>
</header>
