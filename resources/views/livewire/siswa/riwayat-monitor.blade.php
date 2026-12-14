<div wire:poll.10s class="rounded-2xl border border-line bg-surface p-4 text-xs">
  <div class="flex flex-wrap items-center justify-between gap-2">
    <span class="inline-flex items-center gap-2 font-semibold text-primary">
      <span class="h-2 w-2 rounded-full bg-primary animate-pulse" aria-hidden="true"></span>
      Pemantauan Live (tiap 10 detik)
    </span>
    <span class="text-muted">Sinkron terakhir: <b>{{ $syncedAt }}</b></span>
  </div>

  <div class="mt-3 flex flex-wrap gap-2">
    <span class="rounded-full border border-line bg-bg px-3 py-1">Total: <b>{{ $counts['total'] }}</b></span>
    <span class="rounded-full border border-line bg-bg px-3 py-1">Diterima: <b>{{ $counts['diterima'] }}</b></span>
    <span class="rounded-full border border-line bg-bg px-3 py-1">Ditinjau: <b>{{ $counts['ditinjau'] }}</b></span>
    <span class="rounded-full border border-line bg-bg px-3 py-1">Diproses: <b>{{ $counts['diproses'] }}</b></span>
    <span class="rounded-full border border-line bg-bg px-3 py-1">Selesai: <b>{{ $counts['selesai'] }}</b></span>
    <span class="rounded-full border border-line bg-bg px-3 py-1">Ditolak: <b>{{ $counts['ditolak'] }}</b></span>
  </div>
</div>
