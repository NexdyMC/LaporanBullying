@extends('layouts.app')

@section('title', 'Lengkapi Data — LaporBullying (SafeVoice)')
@section('body_class', 'flex flex-col')

@section('content')
  <header class="max-w-5xl w-full mx-auto px-6 pt-6 flex items-center justify-between">
    <a href="{{ route('login') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-muted hover:text-primary transition">
      <i class="fa-solid fa-arrow-left"></i> Kembali ke Login
    </a>
    <button type="button" class="theme-toggle grid h-10 w-10 place-items-center rounded-xl border border-line bg-surface text-muted transition hover:text-text" aria-label="Ganti Tema">
      <i class="fa-solid fa-sun" aria-hidden="true"></i>
    </button>
  </header>

  <main class="flex-1 flex items-center justify-center px-4 py-8">
    <div class="w-full max-w-md bg-surface border border-line rounded-2xl p-6 sm:p-8 shadow-sm space-y-6">

      <div class="text-center space-y-2">
        <div class="w-12 h-12 rounded-2xl bg-soft text-primary flex items-center justify-center mx-auto">
          <i class="fa-solid fa-id-card text-lg"></i>
        </div>
        <h1 class="font-heading text-2xl font-extrabold">Lengkapi Data Diri</h1>
        <p class="text-xs text-muted">Data ini diperlukan agar Admin sekolah dapat memverifikasi akunmu.</p>
      </div>

      @if ($errors->any())
        <div class="p-3 rounded-xl border text-xs font-medium" style="border-color: rgb(var(--bad)); color: rgb(var(--bad)); background: rgb(var(--bad) / .10);">
          {{ $errors->first() }}
        </div>
      @endif

      <form method="POST" action="{{ route('lengkapi-data.post') }}" class="space-y-4">
        @csrf

        <div>
          <label for="name" class="block text-xs font-semibold mb-1.5">Nama Lengkap <span style="color: rgb(var(--bad));">*</span></label>
          <input id="name" name="name" type="text" value="{{ old('name', $googleData['name'] ?? '') }}" required autofocus
            placeholder="Febri Pratama"
            class="w-full border border-line focus:border-primary outline-none bg-bg text-text rounded-xl px-3.5 py-2.5 text-sm transition">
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

        <button type="submit" class="w-full py-2.5 bg-primary text-on text-sm font-semibold rounded-xl hover:opacity-90 transition">
          Kirim untuk Verifikasi
        </button>
      </form>
    </div>
  </main>
@endsection
