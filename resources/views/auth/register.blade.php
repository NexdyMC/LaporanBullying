@extends('layouts.app')

@section('title', 'Daftar — LaporBullying (SafeVoice)')
@section('body_class', 'flex flex-col')

@section('content')
  <header class="max-w-5xl w-full mx-auto px-6 pt-6 flex items-center justify-between">
    <a href="{{ url('/') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-muted hover:text-primary transition">
      <i class="fa-solid fa-arrow-left"></i> Kembali ke Beranda
    </a>
    <button type="button" class="theme-toggle grid h-10 w-10 place-items-center rounded-xl border border-line bg-surface text-muted transition hover:text-text" aria-label="Ganti Tema">
      <i class="fa-solid fa-sun" aria-hidden="true"></i>
    </button>
  </header>

  <main class="flex-1 flex items-center justify-center px-4 py-8">
    <div class="w-full max-w-md bg-surface border border-line rounded-2xl p-6 sm:p-8 shadow-sm space-y-6">

      <div class="text-center space-y-2">
        <div class="w-12 h-12 rounded-2xl bg-primary text-on flex items-center justify-center mx-auto">
          <i class="fa-solid fa-shield-heart text-lg"></i>
        </div>
        <h1 class="font-heading text-2xl font-extrabold">Daftar ke SafeVoice</h1>
        <p class="text-xs text-muted">Lengkapi data diri berikut untuk membuat akun siswa.</p>
      </div>

      @if (session('info'))
        <div class="p-3 rounded-xl border border-primary/50 bg-primary/10 text-xs font-medium text-primary">
          <i class="fa-solid fa-circle-info mr-1.5"></i>{{ session('info') }}
        </div>
      @endif

      @if (session('error') || $errors->any())
        <div class="p-3 rounded-xl border text-xs font-medium" style="border-color: rgb(var(--bad)); color: rgb(var(--bad)); background: rgb(var(--bad) / .10);">
          {{ session('error') ?? $errors->first() }}
        </div>
      @endif

      <form method="POST" action="{{ route('register.post') }}" class="space-y-4">
        @csrf

        <div>
          <label for="name" class="block text-xs font-semibold mb-1.5">Nama Lengkap <span style="color: rgb(var(--bad));">*</span></label>
          <input id="name" name="name" type="text" value="{{ old('name', $googleData['name'] ?? '') }}" required autofocus
            placeholder="Febri Pratama"
            class="w-full border border-line focus:border-primary outline-none bg-bg text-text rounded-xl px-3.5 py-2.5 text-sm transition">
        </div>

        <div>
          <label for="email" class="block text-xs font-semibold mb-1.5">Email <span style="color: rgb(var(--bad));">*</span></label>
          <input id="email" name="email" type="email" value="{{ old('email', $googleData['email'] ?? '') }}" required autocomplete="email"
            @if (!empty($googleData['email'])) readonly @endif
            placeholder="nama@sekolah.sch.id"
            class="w-full border border-line focus:border-primary outline-none bg-bg text-text rounded-xl px-3.5 py-2.5 text-sm transition @if (!empty($googleData['email'])) opacity-80 @endif">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
          <div>
            <label for="kelas_id" class="block text-xs font-semibold mb-1.5">Kelas <span style="color: rgb(var(--bad));">*</span></label>
            <select id="kelas_id" name="kelas_id" required class="w-full border border-line focus:border-primary outline-none bg-bg text-text rounded-xl px-3 py-2.5 text-sm transition">
              <option value="">-- Pilih Kelas --</option>
              @foreach ($kelasList as $kelas)
                <option value="{{ $kelas->id }}" @selected(old('kelas_id') == $kelas->id)>{{ $kelas->nama_kelas }}</option>
              @endforeach
            </select>
          </div>
          <div>
            <label for="nomor_induk" class="block text-xs font-semibold mb-1.5">NIS</label>
            <input id="nomor_induk" name="nomor_induk" type="text" value="{{ old('nomor_induk') }}"
              placeholder="24251001"
              class="w-full border border-line focus:border-primary outline-none bg-bg text-text rounded-xl px-3.5 py-2.5 text-sm transition">
          </div>
        </div>

        <div>
          <label for="no_telepon" class="block text-xs font-semibold mb-1.5">Nomor HP / WhatsApp</label>
          <input id="no_telepon" name="no_telepon" type="tel" value="{{ old('no_telepon') }}"
            placeholder="081234567890"
            class="w-full border border-line focus:border-primary outline-none bg-bg text-text rounded-xl px-3.5 py-2.5 text-sm transition">
        </div>

        <div>
          <label for="password" class="block text-xs font-semibold mb-1.5">Password <span style="color: rgb(var(--bad));">*</span></label>
          <input id="password" name="password" type="password" required autocomplete="new-password"
            placeholder="Minimal 8 karakter"
            class="w-full border border-line focus:border-primary outline-none bg-bg text-text rounded-xl px-3.5 py-2.5 text-sm transition">
        </div>

        <div>
          <label for="password_confirmation" class="block text-xs font-semibold mb-1.5">Konfirmasi Password <span style="color: rgb(var(--bad));">*</span></label>
          <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"
            placeholder="Ulangi password"
            class="w-full border border-line focus:border-primary outline-none bg-bg text-text rounded-xl px-3.5 py-2.5 text-sm transition">
        </div>

        <button type="submit" class="w-full py-2.5 bg-primary text-on text-sm font-semibold rounded-xl hover:opacity-90 transition">
          Buat Akun
        </button>
      </form>

      @if (empty($googleData['email']))
        <div class="flex items-center gap-3 text-xs text-muted">
          <div class="flex-1 h-px bg-line"></div>
          <span>atau</span>
          <div class="flex-1 h-px bg-line"></div>
        </div>

        <a href="{{ route('auth.google') }}" class="w-full py-2.5 px-4 bg-bg border border-line hover:border-primary rounded-xl flex items-center justify-center gap-2.5 text-sm font-semibold transition">
          <svg class="w-4 h-4" viewBox="0 0 24 24" aria-hidden="true">
            <path fill="#EA4335" d="M12 10.2v3.9h5.5c-.2 1.3-1.5 3.9-5.5 3.9-3.3 0-6-2.7-6-6s2.7-6 6-6c1.9 0 3.1.8 3.8 1.5l2.6-2.5C16.7 3.4 14.6 2.5 12 2.5 6.8 2.5 2.5 6.8 2.5 12s4.3 9.5 9.5 9.5c5.5 0 9.1-3.9 9.1-9.3 0-.6-.1-1.1-.2-1.6H12z"/>
          </svg>
          <span>Lanjutkan dengan Google</span>
        </a>
      @endif

      <p class="text-center text-xs text-muted pt-1">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="font-semibold text-primary hover:underline">Masuk</a>
      </p>
    </div>
  </main>
@endsection
