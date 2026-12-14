<!DOCTYPE html>
<html lang="id" class="dark">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>@yield('title', 'LaporBullying')</title>
  <script>
    (function () {
      var r = document.documentElement;
      r.classList.add('js');
      try {
        var saved = localStorage.getItem('theme');
        if (saved === 'light') r.classList.remove('dark');
        else if (saved === 'dark') r.classList.add('dark');
      } catch (e) {}
    })();
  </script>

  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />

  @vite(['resources/css/app.css', 'resources/js/app.js'])
  @livewireStyles
  <style>
    #lb-progress {
      position: fixed;
      top: 0;
      left: 0;
      height: 3px;
      width: 0;
      z-index: 9999;
      background: rgb(var(--primary));
      box-shadow: 0 0 10px rgb(var(--primary) / .75);
      opacity: 0;
      pointer-events: none;
      transition: width .25s ease, opacity .25s ease;
    }
  </style>
  @stack('styles')
</head>
<body class="font-sans antialiased @yield('body_class')">
  <div id="lb-progress" aria-hidden="true"></div>

  @yield('content')

  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script>
    $(function () {
      var $html = $('html');
      function applyTheme(dark) {
        $html.toggleClass('dark', dark);
        $('.theme-toggle').each(function () {
          $(this).find('i').first().attr('class', dark ? 'fa-solid fa-sun' : 'fa-solid fa-moon');
        });
        $('.theme-toggle').attr({
          'aria-pressed': dark,
          'aria-label': dark ? 'Ganti ke mode terang' : 'Ganti ke mode gelap'
        });
        try { localStorage.setItem('theme', dark ? 'dark' : 'light'); } catch (e) {}
      }
      var saved = null;
      try { saved = localStorage.getItem('theme'); } catch (e) {}
      applyTheme(saved ? saved === 'dark' : $html.hasClass('dark'));
      $('.theme-toggle').on('click', function () { applyTheme(!$html.hasClass('dark')); });

      /* ===== Top Loading Bar (gaya GitHub) ===== */
      var $bar = $('#lb-progress'), barTimer = null;
      function startBar() {
        clearInterval(barTimer);
        var w = 12;
        $bar.css({ opacity: 1, width: w + '%' });
        barTimer = setInterval(function () {
          w = w + (90 - w) * 0.14;
          $bar.css('width', w.toFixed(1) + '%');
        }, 120);
      }
      function doneBar() {
        clearInterval(barTimer);
        $bar.css({ width: '100%', opacity: 1 });
        setTimeout(function () {
          $bar.css('opacity', 0);
          setTimeout(function () { $bar.css('width', '0%'); }, 260);
        }, 180);
      }
      $(document).on('click', 'a[href]', function (e) {
        var href = $(this).attr('href') || '';
        if (
          e.ctrlKey || e.metaKey || e.shiftKey || e.altKey ||
          $(this).attr('target') === '_blank' ||
          href.startsWith('#') || href.startsWith('javascript:') || href.startsWith('mailto:') || href.startsWith('tel:')
        ) { return; }
        if (e.isDefaultPrevented() || $(this).is('[data-no-bar], [download]')) { return; }
        startBar();
      });
      /* Hanya tampilkan bar jika form benar-benar submit (bukan langkah wizard / AJAX / validasi JS) */
      $(document).on('submit', 'form', function (e) {
        if (e.isDefaultPrevented() || $(this).is('[data-no-bar]')) { return; }
        startBar();
      });
      $(window).on('load pageshow', doneBar);
      document.addEventListener('livewire:navigate', startBar);
      document.addEventListener('livewire:navigated', function () {
        doneBar();
        var s = null;
        try { s = localStorage.getItem('theme'); } catch (e) {}
        applyTheme(s ? s === 'dark' : $html.hasClass('dark'));
      });
      if (document.readyState === 'complete') doneBar();
    });
  </script>
  @livewireScripts
  @stack('scripts')
</body>
</html>
