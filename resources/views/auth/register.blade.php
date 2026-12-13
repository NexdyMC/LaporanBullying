@extends('layouts.app')

@section('title', 'Daftar — LaporBullying (SafeVoice)')
@section('body_class', 'flex flex-col')

@section('content')
  <!-- Bar Atas Minimal -->
  <header class="max-w-5xl w-full mx-auto px-6 pt-6 flex items-center justify-between">
    <a href="{{ url('/') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-muted hover:text-primary transition">
      <i class="fa-solid fa-arrow-left"></i> Kembali ke Beranda
    </a>
    <button id="theme-toggle" type="button" class="px-3 py-1.5 text-xs font-semibold border border-line bg-surface text-ink rounded-lg hover:border-primary transition" aria-label="Ganti Tema">
      <i id="theme-icon" class="fa-solid fa-moon mr-1.5"></i><span id="theme-label">Tema Gelap</span>
    </button>
  </header>

  <!-- Centered Card Register -->
  <main class="flex-1 flex items-center justify-center px-4 py-8">
    <div class="w-full max-w-md bg-surface border border-line rounded-2xl p-6 sm:p-8 shadow-sm space-y-6">

      <!-- Header Card -->
      <div class="text-center space-y-2">
        <div class="w-12 h-12 rounded-2xl bg-primary text-on flex items-center justify-center mx-auto">
          <i class="fa-solid fa-shield-heart text-lg"></i>
        </div>
        <h1 class="font-head text-2xl font-extrabold">Daftar ke SafeVoice</h1>
        <p class="text-xs text-muted">Buat akun untuk melaporkan atau memantau laporan dengan aman.</p>
      </div>

      <!-- Pesan Error Validasi -->
      @if (session('error') || $errors->any())
        <div class="p-3 rounded-xl border text-xs font-medium" style="border-color: var(--c-bad); color: var(--c-bad); background: color-mix(in srgb, var(--c-bad) 10%, transparent);">
          {{ session('error') ?? $errors->first() }}
        </div>
      @endif

      <!-- Form Daftar -->
      <form method="POST" action="{{ url('/register') }}" class="space-y-4">
        @csrf

        <div>
          <label for="email" class="block text-xs font-semibold mb-1.5">Email <span class="text-bad">*</span></label>
          <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" autofocus
            placeholder="nama@sekolah.sch.id"
            class="w-full border border-line focus:border-primary outline-none bg-bg text-ink rounded-xl px-3.5 py-2.5 text-sm transition">
        </div>

        <div>
          <label for="username" class="block text-xs font-semibold mb-1.5">Username <span class="text-bad">*</span></label>
          <input id="username" name="username" type="text" value="{{ old('username') }}" required autocomplete="username"
            placeholder="febri-pratama"
            class="w-full border border-line focus:border-primary outline-none bg-bg text-ink rounded-xl px-3.5 py-2.5 text-sm transition">
          <p class="mt-1 text-[11px] text-muted">Hanya huruf, angka, atau tanda hubung tunggal.</p>
        </div>

        <div>
          <label for="password" class="block text-xs font-semibold mb-1.5">Password <span class="text-bad">*</span></label>
          <div class="relative">
            <input id="password" name="password" type="password" required autocomplete="new-password"
              placeholder="Minimal 8 karakter"
              class="w-full border border-line focus:border-primary outline-none bg-bg text-ink rounded-xl px-3.5 py-2.5 pr-10 text-sm transition">
            <button type="button" id="toggle-pw" class="absolute inset-y-0 right-3 flex items-center text-muted hover:text-ink" aria-label="Lihat Password">
              <i id="pw-icon" class="fa-regular fa-eye text-sm"></i>
            </button>
          </div>
          <p class="mt-1 text-[11px] text-muted">Minimal 8 karakter, termasuk angka dan huruf kecil.</p>
        </div>

        <button type="submit" class="w-full py-2.5 bg-primary text-on text-sm font-semibold rounded-xl hover:opacity-90 transition">
          Buat Akun
        </button>
      </form>

      <!-- Pembatas -->
      <div class="flex items-center gap-3 text-xs text-muted">
        <div class="flex-1 h-px bg-line"></div>
        <span>atau</span>
        <div class="flex-1 h-px bg-line"></div>
      </div>

      <!-- Tombol Daftar dengan Google -->
      <a href="{{ url('/auth/google') }}" class="w-full py-2.5 px-4 bg-bg border border-line hover:border-primary rounded-xl flex items-center justify-center gap-2.5 text-sm font-semibold transition">
        <svg class="w-4 h-4" viewBox="0 0 24 24" aria-hidden="true">
          <path fill="#EA4335" d="M12 10.2v3.9h5.5c-.2 1.3-1.5 3.9-5.5 3.9-3.3 0-6-2.7-6-6s2.7-6 6-6c1.9 0 3.1.8 3.8 1.5l2.6-2.5C16.7 3.4 14.6 2.5 12 2.5 6.8 2.5 2.5 6.8 2.5 12s4.3 9.5 9.5 9.5c5.5 0 9.1-3.9 9.1-9.3 0-.6-.1-1.1-.2-1.6H12z"/>
        </svg>
        <span>Lanjutkan dengan Google</span>
      </a>

      <!-- Footer Card -->
      <p class="text-center text-xs text-muted pt-1">
        Sudah punya akun?
        <a href="{{ url('/login') }}" class="font-semibold text-primary hover:underline">Masuk</a>
      </p>

    </div>
  </main>
@endsection

@push('scripts')
  <script>
    document.getElementById('toggle-pw').addEventListener('click', () => {
      const pw = document.getElementById('password');
      const icon = document.getElementById('pw-icon');
      const show = pw.type === 'password';
      pw.type = show ? 'text' : 'password';
      icon.className = show ? 'fa-regular fa-eye-slash text-sm' : 'fa-regular fa-eye text-sm';
    });
  </script>
@endpush
