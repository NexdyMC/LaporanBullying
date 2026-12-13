@extends('layouts.app')

@php
  $sidebarView = match ($roleLabel ?? '') {
    'Admin' => 'partials.admin-sidebar',
    'Kepala Sekolah' => 'partials.sekolah-sidebar',
    default => 'partials.bk-sidebar',
  };
  $mobileNavView = match ($roleLabel ?? '') {
    'Admin' => 'partials.admin-mobile-nav',
    'Kepala Sekolah' => 'partials.sekolah-mobile-nav',
    default => 'partials.bk-mobile-nav',
  };
@endphp

@section('content')
  <div class="flex min-h-screen w-full">
    @include($sidebarView)

    <div class="flex min-h-screen min-w-0 flex-1 flex-col">
      @include('partials.bk-topbar')

      <main id="konten" class="w-full space-y-6 p-4 pb-24 sm:p-8 lg:pb-8">
        @yield('staff_content')
      </main>

      @include($mobileNavView)
    </div>
  </div>
@endsection

@push('scripts')
  <script>
    $(function () {
      function syncInert() {
        var mobile = !window.matchMedia('(min-width:1024px)').matches;
        $('#sidebar').attr('inert', mobile && $('#sidebar').hasClass('-translate-x-full') ? '' : null);
      }
      function sidebar(open) {
        $('#sidebar').toggleClass('-translate-x-full', !open);
        $('#sb-ov').toggleClass('hidden', !open);
        syncInert();
        if (open) $('#sb-close').trigger('focus'); else $('#sb-open').trigger('focus');
      }
      function sheet(open) {
        $('#sheet').toggleClass('translate-y-full', !open).attr('inert', open ? null : '');
        $('#sheet-ov').toggleClass('hidden', !open);
        if (open) $('#sheet-x').trigger('focus'); else $('#sheet-open').trigger('focus');
      }
      $('#sb-open').on('click', function () { sidebar(true); });
      $('#sb-close, #sb-ov').on('click', function () { sidebar(false); });
      $(document).on('click', '#sheet-open', function () { sheet(true); });
      $('#sheet-x, #sheet-ov').on('click', function () { sheet(false); });
      $(document).on('keydown', function (e) {
        if (e.key === 'Escape') {
          if (!$('#sheet').hasClass('translate-y-full')) sheet(false);
          else if (!$('#sidebar').hasClass('-translate-x-full')) sidebar(false);
        }
      });
      $(window).on('resize', syncInert);
      syncInert();
    });
  </script>
@endpush
