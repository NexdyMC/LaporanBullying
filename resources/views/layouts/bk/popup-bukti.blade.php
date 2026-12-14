<!-- ================= POPUP BUKTI LAPORAN ================= -->
<div id="modal-bukti" class="fixed inset-0 z-[90] hidden items-center justify-center bg-black/75 p-4 backdrop-blur-sm" role="dialog" aria-modal="true" aria-labelledby="bukti-meta">
  <div class="relative w-full max-w-2xl overflow-hidden rounded-2xl border border-line bg-surface shadow-2xl">
    <!-- Tombol Cancel / Close di pojok kanan atas -->
    <button type="button" id="bukti-close" class="absolute right-3 top-3 z-20 grid h-9 w-9 place-items-center rounded-full border border-line bg-surface/90 text-text shadow-md transition hover:border-primary hover:text-primary" aria-label="Tutup popup bukti">
      <i class="fa-solid fa-xmark text-base" aria-hidden="true"></i>
    </button>

    <!-- Area Gambar / Video Bukti -->
    <div class="relative flex min-h-[240px] max-h-[60vh] items-center justify-center bg-bg">
      <img id="bukti-img" src="" alt="Bukti laporan" class="hidden max-h-[60vh] w-full object-contain" />
      <video id="bukti-video" controls class="hidden max-h-[60vh] w-full bg-black"></video>
      <div id="bukti-empty" class="hidden flex-col items-center gap-2 p-10 text-center text-muted">
        <i class="fa-regular fa-image text-3xl opacity-60" aria-hidden="true"></i>
        <p class="text-xs sm:text-sm">Belum ada file bukti terlampir pada laporan ini.</p>
      </div>

      <!-- Navigasi jika bukti lebih dari 1 -->
      <button type="button" id="bukti-prev" class="absolute left-3 top-1/2 hidden h-9 w-9 -translate-y-1/2 place-items-center rounded-full border border-line bg-surface/90 text-text shadow hover:border-primary" aria-label="Bukti sebelumnya">
        <i class="fa-solid fa-chevron-left text-xs" aria-hidden="true"></i>
      </button>
      <button type="button" id="bukti-next" class="absolute right-3 top-1/2 hidden h-9 w-9 -translate-y-1/2 place-items-center rounded-full border border-line bg-surface/90 text-text shadow hover:border-primary" aria-label="Bukti berikutnya">
        <i class="fa-solid fa-chevron-right text-xs" aria-hidden="true"></i>
      </button>
      <span id="bukti-counter" class="absolute bottom-3 right-3 hidden rounded-full bg-black/70 px-2.5 py-0.5 text-[11px] font-semibold text-white"></span>
    </div>

    <!-- Meta: [nama siswa] [kelas] - [tanggal] & [deskripsi] -->
    <div class="space-y-2 border-t border-line p-5">
      <p id="bukti-meta" class="font-heading text-sm font-bold text-primary sm:text-base">-</p>
      <p id="bukti-desc" class="text-xs leading-relaxed text-text sm:text-sm">-</p>
    </div>
  </div>
</div>
