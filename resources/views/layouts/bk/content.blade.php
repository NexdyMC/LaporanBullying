<!-- ================= CONTENT GURU BK ================= -->
<main id="konten" class="w-full space-y-6 p-4 pb-24 sm:p-8 lg:pb-8">
  @if (session('success'))
    <div role="status" class="flex items-center gap-3 rounded-xl border border-[rgb(var(--ok)/.4)] bg-[rgb(var(--ok)/.12)] px-4 py-3 text-sm font-medium text-[rgb(var(--ok))]">
      <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
      <span>{{ session('success') }}</span>
    </div>
  @endif

  @if (session('error'))
    <div role="alert" class="flex items-center gap-3 rounded-xl border border-[rgb(var(--bad)/.4)] bg-[rgb(var(--bad)/.12)] px-4 py-3 text-sm font-medium text-[rgb(var(--bad))]">
      <i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i>
      <span>{{ session('error') }}</span>
    </div>
  @endif

  @yield('bk_content')
</main>
