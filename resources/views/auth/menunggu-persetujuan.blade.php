@extends('layouts.app')

@section('title', 'Menunggu Persetujuan — LaporBullying (SafeVoice)')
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
    <div class="w-full max-w-md bg-surface border border-line rounded-2xl p-6 sm:p-8 shadow-sm text-center space-y-5">
      <div class="w-14 h-14 rounded-2xl bg-soft text-primary flex items-center justify-center mx-auto">
        <i class="fa-solid fa-hourglass-half text-2xl"></i>
      </div>

      <div class="space-y-2">
        <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold" style="background: rgb(var(--warn) / .15); color: rgb(var(--warn));">
          Status: Menunggu Persetujuan
        </span>
        <h1 class="font-heading text-2xl font-extrabold">Akun Sedang Diperiksa</h1>
        <p class="text-xs sm:text-sm text-muted leading-relaxed">
          Data diri kamu sudah dikirim ke Admin sekolah. Setelah disetujui, kamu dapat langsung masuk ke Beranda Siswa.
        </p>
      </div>

      @if (session('info'))
        <div class="p-3 rounded-xl border border-primary/50 bg-primary/10 text-xs font-medium text-primary">
          {{ session('info') }}
        </div>
      @endif

      <div class="flex flex-col sm:flex-row gap-2.5 pt-2">
        <a href="{{ route('lengkapi-data') }}" class="flex-1 py-2.5 px-4 border border-line rounded-xl text-xs font-semibold hover:border-primary transition">
          Perbaiki Data
        </a>
        <a href="{{ route('login') }}" class="flex-1 py-2.5 px-4 bg-primary text-on rounded-xl text-xs font-semibold hover:opacity-90 transition">
          Kembali ke Login
        </a>
      </div>
    </div>
  </main>
@endsection
