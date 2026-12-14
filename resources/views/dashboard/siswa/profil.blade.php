@extends('layouts.app')

@section('title', 'Profil | LaporBullying')

@section('content')
<div id="app">
  <a href="#konten" class="sr-only focus:not-sr-only focus:fixed focus:left-3 focus:top-3 focus:z-[70] focus:rounded-lg focus:bg-primary focus:px-4 focus:py-2 focus:font-semibold focus:text-on">Lewati ke konten utama</a>

  @include('partials.siswa-navbar')

  <main id="konten" tabindex="-1" class="px-4 py-8 sm:px-6">
    <h1 class="sr-only">Profil</h1>
    @include('partials.profil-content')
  </main>

  @include('partials.siswa-footer')
</div>
@endsection

@push('scripts')
<script>
$(function () {
  $('#menu-btn').on('click', function () {
    var open = $('#mobile-panel').toggleClass('hidden').is(':visible');
    $(this).attr({ 'aria-expanded': open, 'aria-label': open ? 'Tutup menu' : 'Buka menu' }).find('i').attr('class', open ? 'fa-solid fa-xmark' : 'fa-solid fa-bars');
  });
  $('#user-btn').on('click', function (e) { e.stopPropagation(); $(this).attr('aria-expanded', $('#user-menu').toggleClass('hidden').is(':visible')); });
  $(document).on('click', function () { $('#user-menu').addClass('hidden'); $('#user-btn').attr('aria-expanded', false); });
  $(document).on('keydown', function (e) { if (e.key === 'Escape') { $('#user-menu').addClass('hidden'); $('#user-btn').attr('aria-expanded', false); } });
});
</script>
@endpush
