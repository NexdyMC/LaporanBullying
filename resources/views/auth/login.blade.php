<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Masuk — LaporBullying (SafeVoice)</title>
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
    <a href="{{ url('/') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-muted hover:text-primary transition">
      <i class="fa-solid fa-arrow-left"></i> Kembali ke Beranda
    </a>
    <button id="theme-toggle" type="button" class="px-3 py-1.5 text-xs font-semibold border border-line bg-surface text-ink rounded-lg hover:border-primary transition" aria-label="Ganti Tema">
      <i id="theme-icon" class="fa-solid fa-moon mr-1.5"></i><span id="theme-label">Tema Gelap</span>
    </button>
  </header>

  <!-- Centered Card Login -->
  <main class="flex-1 flex items-center justify-center px-4 py-8">
    <div class="w-full max-w-md bg-surface border border-line rounded-2xl p-6 sm:p-8 shadow-sm space-y-6">

      <!-- Header Card -->
      <div class="text-center space-y-2">
        <div class="w-12 h-12 rounded-2xl bg-primary text-on flex items-center justify-center mx-auto">
          <i class="fa-solid fa-shield-heart text-lg"></i>
        </div>
        <h1 class="font-head text-2xl font-extrabold">Masuk ke SafeVoice</h1>
        <p class="text-xs text-muted">Identitasmu dijaga aman oleh pihak Guru BK sekolah.</p>
      </div>

      <!-- Pesan Error (Jika Login Gagal) -->
      @if (session('error') || $errors->any())
        <div class="p-3 rounded-xl border text-xs font-medium" style="border-color: var(--c-bad); color: var(--c-bad); background: color-mix(in srgb, var(--c-bad) 10%, transparent);">
          {{ session('error') ?? $errors->first() }}
        </div>
      @endif

      <!-- Form Login -->
      <form method="POST" action="{{ url('/login') }}" class="space-y-4">
        @csrf

        <div>
          <label for="login" class="block text-xs font-semibold mb-1.5">Email atau Nomor Telepon</label>
          <input id="login" name="login" type="text" value="{{ old('login') }}" required autofocus
            placeholder="nama@sekolah.sch.id atau 0812..."
            class="w-full border border-line focus:border-primary outline-none bg-bg text-ink rounded-xl px-3.5 py-2.5 text-sm transition">
        </div>

        <div>
          <label for="password" class="block text-xs font-semibold mb-1.5">Password</label>
          <div class="relative">
            <input id="password" name="password" type="password" required
              placeholder="Masukkan password"
              class="w-full border border-line focus:border-primary outline-none bg-bg text-ink rounded-xl px-3.5 py-2.5 pr-10 text-sm transition">
            <button type="button" id="toggle-pw" class="absolute inset-y-0 right-3 flex items-center text-muted hover:text-ink" aria-label="Lihat Password">
              <i id="pw-icon" class="fa-regular fa-eye text-sm"></i>
            </button>
          </div>
        </div>

        <!-- Baris Ingat Saya & Lupa Password -->
        <div class="flex items-center justify-between text-xs">
          <label class="inline-flex items-center gap-2 cursor-pointer text-muted">
            <input type="checkbox" name="remember" class="rounded border-line">
            <span>Ingat saya</span>
          </label>
          <a href="{{ url('/forgot-password') }}" class="font-semibold text-primary hover:underline">
            Lupa password?
          </a>
        </div>

        <button type="submit" class="w-full py-2.5 bg-primary text-on text-sm font-semibold rounded-xl hover:opacity-90 transition">
          Masuk
        </button>
      </form>

      <!-- Pembatas -->
      <div class="flex items-center gap-3 text-xs text-muted">
        <div class="flex-1 h-px bg-line"></div>
        <span>atau</span>
        <div class="flex-1 h-px bg-line"></div>
      </div>

      <!-- Tombol Masuk dengan Google -->
      <a href="{{ url('/auth/google') }}" class="w-full py-2.5 px-4 bg-bg border border-line hover:border-primary rounded-xl flex items-center justify-center gap-2.5 text-sm font-semibold transition">
        <svg class="w-4 h-4" viewBox="0 0 24 24" aria-hidden="true">
          <path fill="#EA4335" d="M12 10.2v3.9h5.5c-.2 1.3-1.5 3.9-5.5 3.9-3.3 0-6-2.7-6-6s2.7-6 6-6c1.9 0 3.1.8 3.8 1.5l2.6-2.5C16.7 3.4 14.6 2.5 12 2.5 6.8 2.5 2.5 6.8 2.5 12s4.3 9.5 9.5 9.5c5.5 0 9.1-3.9 9.1-9.3 0-.6-.1-1.1-.2-1.6H12z"/>
        </svg>
        <span>Masuk dengan Google</span>
      </a>

      <!-- Footer Card -->
      <p class="text-center text-xs text-muted pt-1">
        Kendala akun? Hubungi <strong>Wali Kelas</strong> atau <strong>Admin Sekolah</strong>.
      </p>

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

    // Show / Hide Password
    document.getElementById('toggle-pw').addEventListener('click', () => {
      const pw = document.getElementById('password');
      const icon = document.getElementById('pw-icon');
      const show = pw.type === 'password';
      pw.type = show ? 'text' : 'password';
      icon.className = show ? 'fa-regular fa-eye-slash text-sm' : 'fa-regular fa-eye text-sm';
    });
  </script>
</body>
</html>
