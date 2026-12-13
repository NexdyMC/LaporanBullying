<!DOCTYPE html>
<html lang="id" class="dark">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>@yield('title', 'LaporBullying')</title>
  <script>document.documentElement.classList.add('js')</script>

  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />

  @vite(['resources/css/app.css', 'resources/js/app.js'])
  @stack('styles')
</head>
<body class="font-sans antialiased @yield('body_class')">

  @yield('content')

  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script>
    $(function () {
      var $html = $('html');
      function applyTheme(dark) {
        $html.toggleClass('dark', dark);
        $('.theme-toggle i').attr('class', dark ? 'fa-solid fa-sun' : 'fa-solid fa-moon');
        $('.theme-toggle').attr({
          'aria-pressed': dark,
          'aria-label': dark ? 'Ganti ke mode terang' : 'Ganti ke mode gelap'
        });
        try { localStorage.setItem('theme', dark ? 'dark' : 'light'); } catch (e) {}
      }
      var saved = null;
      try { saved = localStorage.getItem('theme'); } catch (e) {}
      applyTheme(saved ? saved === 'dark' : true);
      $('.theme-toggle').on('click', function () { applyTheme(!$html.hasClass('dark')); });
    });
  </script>
  @stack('scripts')
</body>
</html>
