<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Buat Password Baru — LaporBullying (SafeVoice)</title>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap">
<script>
tailwind.config = {
  darkMode: 'class',
  theme: {
    extend: {
      colors: {
        bg: 'var(--c-bg)',
        surface: 'var(--c-surface)',
        soft: 'var(--c-soft)',
        line: 'var(--c-line)',
        ink: 'var(--c-ink)',
        muted: 'var(--c-muted)',
        primary: 'var(--c-primary)',
        on: 'var(--c-on)',
        bad: 'var(--c-bad)'
      },
      fontFamily: {
        head: ['Plus Jakarta Sans', 'sans-serif'],
        body: ['Inter', 'sans-serif']
      }
    }
  }
};
</script>
</head>
<body class="bg-bg text-ink font-body min-h-screen flex flex-col antialiased transition-colors duration-200">

  <!-- Bar Atas Minimal -->
  <header class="max-w-5xl w-full mx-auto px-6 pt-6 flex items-center justify-between">
    <a href="{{ url('/login') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-muted hover:text-primary transition">
      <i class="fa-solid fa-arrow-left"></i> Kembali ke Login
    </a>
    <button id="theme-toggle" type="button" class="px-3 py-1.5 text-xs font-semibold border border-line bg-surface text-ink rounded-lg hover:border-primary transition" aria-label="Ganti Tema">
      <i id="theme-icon" class="fa-solid fa-moon mr-1.5"></i><span id="theme-label">Tema Gelap</span>
    </button>
  </header>

  <!-- Centered Card Reset Password -->
  <main class="flex-1 flex items-center justify-center px-4 py-8">
    <div class="w-full max-w-md bg-surface border border-line rounded-2xl p-6 sm:p-8 shadow-sm space-y-6">

      <div class="text-center space-y-2">
        <div class="w-12 h-12 rounded-2xl bg-soft text-primary flex items-center justify-center mx-auto">
          <i class="fa-solid fa-lock text-lg"></i>
        </div>
        <h1 class="font-head text-2xl font-extrabold">Buat Password Baru</h1>
        <p class="text-xs text-muted">Masukkan password baru Anda (minimal 8 karakter).</p>
      </div>

      @if ($errors->any())
        <div class="p-3 rounded-xl border text-xs font-medium" style="border-color: var(--c-bad); color: var(--c-bad); background: color-mix(in srgb, var(--c-bad) 10%, transparent);">
          {{ $errors->first() }}
        </div>
      @endif

      <form method="POST" action="{{ url('/reset-password') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="token" value="{{ $token ?? '' }}">
        <input type="hidden" name="email" value="{{ $email ?? old('email') }}">

        <div>
          <label for="password" class="block text-xs font-semibold mb-1.5">Password Baru</label>
          <div class="relative">
            <input id="password" name="password" type="password" required minlength="8"
              placeholder="Minimal 8 karakter"
              class="w-full border border-line focus:border-primary outline-none bg-bg text-ink rounded-xl px-3.5 py-2.5 pr-10 text-sm transition">
            <button type="button" data-target="password" class="pw-toggle absolute inset-y-0 right-3 flex items-center text-muted hover:text-ink" aria-label="Lihat Password">
              <i class="fa-regular fa-eye text-sm"></i>
            </button>
          </div>
        </div>

        <div>
          <label for="password_confirmation" class="block text-xs font-semibold mb-1.5">Konfirmasi Password Baru</label>
          <div class="relative">
            <input id="password_confirmation" name="password_confirmation" type="password" required minlength="8"
              placeholder="Ulangi password baru"
              class="w-full border border-line focus:border-primary outline-none bg-bg text-ink rounded-xl px-3.5 py-2.5 pr-10 text-sm transition">
            <button type="button" data-target="password_confirmation" class="pw-toggle absolute inset-y-0 right-3 flex items-center text-muted hover:text-ink" aria-label="Lihat Konfirmasi Password">
              <i class="fa-regular fa-eye text-sm"></i>
            </button>
          </div>
        </div>

        <button type="submit" class="w-full py-2.5 bg-primary text-on text-sm font-semibold rounded-xl hover:opacity-90 transition">
          Simpan Password Baru
        </button>
      </form>

    </div>
  </main>

  <script>
    const THEMES = {
      light: { bg: '#f3f8f7', surface: '#ffffff', soft: '#dcf0ec', line: '#d3e2de', ink: '#12302c', muted: '#56706c', primary: '#0f766e', on: '#ffffff', bad: '#b91c1c' },
      dark:  { bg: '#0b1615', surface: '#12221f', soft: '#17342f', line: '#25413c', ink: '#e6f3f0', muted: '#92b2ab', primary: '#2dd4bf', on: '#042f2a', bad: '#f87171' }
    };
    let mode = 'light';

    function applyMode(m) {
      mode = m;
      const root = document.documentElement.style;
      Object.entries(THEMES[m]).forEach(([k, v]) => root.setProperty('--c-' + k, v));
      document.documentElement.classList.toggle('dark', m === 'dark');
      document.getElementById('theme-icon').className = m === 'dark' ? 'fa-solid fa-sun mr-1.5' : 'fa-solid fa-moon mr-1.5';
      document.getElementById('theme-label').textContent = m === 'dark' ? 'Tema Terang' : 'Tema Gelap';
    }

    document.getElementById('theme-toggle').addEventListener('click', () => applyMode(mode === 'light' ? 'dark' : 'light'));
    applyMode('light');

    // Show / Hide Password untuk kedua input
    document.querySelectorAll('.pw-toggle').forEach(btn => {
      btn.addEventListener('click', () => {
        const input = document.getElementById(btn.dataset.target);
        const icon = btn.querySelector('i');
        const show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        icon.className = show ? 'fa-regular fa-eye-slash text-sm' : 'fa-regular fa-eye text-sm';
      });
    });
  </script>
</body>
</html>
