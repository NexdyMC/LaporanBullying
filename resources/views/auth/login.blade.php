@extends('layouts.app')

@section('title', 'Masuk | LaporBullying')

@section('content')
  <button type="button" class="theme-toggle fixed right-4 top-4 z-50 grid h-10 w-10 place-items-center rounded-xl border border-line bg-surface text-muted transition hover:text-text"
          aria-label="Ganti ke mode terang" aria-pressed="true">
    <i class="fa-solid fa-sun" aria-hidden="true"></i>
  </button>

  <main class="flex min-h-screen items-center justify-center px-4 py-16 w-full">
    <div class="w-full max-w-sm">

      <a href="{{ url('/') }}" class="mx-auto grid h-16 w-16 place-items-center rounded-full bg-primary text-2xl text-on" aria-label="LaporBullying, kembali ke beranda">
        <i class="fa-solid fa-shield-heart" aria-hidden="true"></i>
      </a>
      <h1 class="mt-2 text-center font-heading text-2xl font-semibold tracking-tight">Masuk ke LaporBullying</h1>

      @if (session('error') || $errors->any())
        <div id="alert" role="alert" class="mt-4 flex items-center justify-between gap-3 rounded-lg border px-4 py-3 text-sm" style="background: rgb(var(--bad) / .12); border-color: rgb(var(--bad) / .55); color: rgb(var(--bad));">
          <p class="flex-1 text-center">{{ session('error') ?? $errors->first() }}</p>
          <button id="alert-close" type="button" class="grid h-7 w-7 shrink-0 place-items-center rounded" aria-label="Tutup pesan">
            <i class="fa-solid fa-xmark" aria-hidden="true"></i>
          </button>
        </div>
      @endif

      <!-- <a href="{{ route('auth.google') }}" class="mt-4 flex h-11 w-full items-center justify-center gap-3 rounded-lg border border-line bg-surface text-sm font-semibold transition hover:bg-soft">
        <svg class="h-5 w-5" viewBox="0 0 48 48" aria-hidden="true">
          <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/>
          <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/>
          <path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/>
          <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/>
        </svg>
        Masuk dengan Google
      </a> -->

      <div class="my-5 flex items-center gap-3 text-sm text-muted" role="separator"><span class="h-px flex-1 bg-line"></span></div>

      <form id="login-form" action="{{ route('login.post') }}" method="post" onsubmit="const b=this.querySelector('button[type=submit]');if(b.dataset.sent)return false;b.dataset.sent=1;b.disabled=true;b.textContent='Memeriksa...';" class="space-y-5">
        @csrf

        <div>
          <label for="login" class="mb-1.5 block text-sm font-semibold">Email atau Nomor HP</label>
          <input id="login" name="login" type="text" value="{{ old('login') }}" autocomplete="username" required autofocus
                 class="h-11 w-full rounded-lg border border-line bg-surface px-3 text-sm text-text transition focus:border-primary" />
        </div>

        <div>
          <div class="mb-1.5 flex items-center justify-between">
            <label for="password" class="text-sm font-semibold">Password</label>
            <a href="{{ url('/forgot-password') }}" class="text-sm font-medium text-primary hover:underline">Lupa password?</a>
          </div>
          <div class="relative">
            <input id="password" name="password" type="password" autocomplete="current-password" required
                   class="h-11 w-full rounded-lg border border-line bg-surface pl-3 pr-11 text-sm text-text transition focus:border-primary" />
            <button id="pw-toggle" type="button" class="absolute right-1 top-1 grid h-9 w-9 place-items-center rounded-md text-muted hover:text-text"
                    aria-label="Tampilkan password" aria-pressed="false">
              <i class="fa-solid fa-eye" aria-hidden="true"></i>
            </button>
          </div>
        </div>

        <button type="submit" class="h-11 w-full rounded-lg bg-primary font-heading text-sm font-semibold text-on transition hover:brightness-110">
          Masuk
        </button>
      </form>

      <hr class="my-6 border-line" />

      <p class="text-center text-sm">
        Belum punya akun?
        <a href="{{ route('register') }}" class="font-semibold text-primary hover:underline">Daftar</a>
      </p>
      <p class="mt-4 text-center text-sm">
        <a href="{{ url('/') }}" class="text-muted transition hover:text-text"><i class="fa-solid fa-arrow-left mr-1.5" aria-hidden="true"></i>Kembali ke beranda</a>
      </p>
    </div>
  </main>
@endsection

@push('scripts')
  <script>
    $(function () {
      $('#alert-close').on('click', function () { $('#alert').addClass('hidden').removeClass('flex'); });
      $('#pw-toggle').on('click', function () {
        var show = $('#password').attr('type') === 'password';
        $('#password').attr('type', show ? 'text' : 'password');
        $(this).attr({ 'aria-pressed': show, 'aria-label': show ? 'Sembunyikan password' : 'Tampilkan password' })
               .find('i').attr('class', show ? 'fa-solid fa-eye-slash' : 'fa-solid fa-eye');
      });
    });
  </script>
@endpush
