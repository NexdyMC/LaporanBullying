@extends('layouts.app')

@section('title', 'Profil | LaporBullying')

@section('content')
<div id="app">
  <a href="#konten" class="sr-only focus:not-sr-only focus:fixed focus:left-3 focus:top-3 focus:z-[70] focus:rounded-lg focus:bg-primary focus:px-4 focus:py-2 focus:font-semibold focus:text-on">Lewati ke konten utama</a>

  @include('partials.siswa-navbar')

  <main id="konten" tabindex="-1" class="mx-auto max-w-2xl space-y-5 px-4 py-8 sm:px-6">
    <h1 class="sr-only">Profil</h1>

    <!-- 1. Kartu profil -->
    <section class="overflow-hidden rounded-2xl border border-line bg-surface" aria-label="Profil siswa">
      <div class="hero-grad h-28"></div>
      <div class="px-5 pb-6 text-center">
        <div class="relative mx-auto -mt-14 h-28 w-28">
          <span id="ava" class="ico-primary grid h-28 w-28 place-items-center overflow-hidden rounded-full border-4 border-surface font-heading text-4xl font-bold"></span>
          <label for="foto" class="absolute bottom-0 right-0 grid h-9 w-9 cursor-pointer place-items-center rounded-full border-2 border-surface bg-primary text-sm text-on focus-within:outline focus-within:outline-2 focus-within:outline-primary" title="Ganti foto">
            <i class="fa-solid fa-camera" aria-hidden="true"></i><span class="sr-only">Ganti foto profil</span>
            <input id="foto" type="file" accept="image/jpeg,image/png" class="sr-only" />
          </label>
        </div>
        <h2 id="p-name" class="mt-3 font-heading text-2xl font-bold tracking-tight"></h2>
        <p id="p-kelas" class="text-sm text-muted"></p>
        <p class="mt-2"><span id="p-verif" class="bd" style="--c: var(--primary)"></span></p>
        <button id="foto-hapus" type="button" class="mt-2 hidden text-xs font-semibold text-primary hover:underline">Hapus foto</button>
        <p id="foto-error" class="err hidden" role="alert"></p>
        <p class="mt-2 text-xs text-muted">Foto JPG atau PNG, maksimal 2 MB.</p>
      </div>
    </section>

    <!-- 2. Informasi -->
    <section class="rounded-2xl border border-line bg-surface p-5 sm:p-6" aria-labelledby="t-info">
      <h2 id="t-info" class="font-heading text-lg font-semibold"><i class="fa-solid fa-id-card mr-2 text-primary" aria-hidden="true"></i>Informasi</h2>

      <p class="sec-h mt-5">Akun</p>
      <dl class="divide-y divide-line">
        <div class="flex items-center gap-3 py-3"><i class="fa-solid fa-at w-5 text-center text-muted" aria-hidden="true"></i><div class="min-w-0 flex-1"><dt class="text-xs text-muted">Username</dt><dd id="v-username" class="truncate font-medium"></dd></div><i class="fa-solid fa-lock text-xs text-muted" title="Tidak bisa diubah" aria-label="Tidak bisa diubah"></i></div>
        <div class="flex items-center gap-3 py-3"><i class="fa-solid fa-envelope w-5 text-center text-muted" aria-hidden="true"></i><div class="min-w-0 flex-1"><dt class="text-xs text-muted">Email</dt><dd id="v-email" class="truncate font-medium"></dd></div><i class="fa-solid fa-lock text-xs text-muted" title="Tidak bisa diubah" aria-label="Tidak bisa diubah"></i></div>
        <div class="flex items-center gap-3 py-3"><i class="fa-solid fa-phone w-5 text-center text-muted" aria-hidden="true"></i><div class="min-w-0 flex-1"><dt class="text-xs text-muted">Nomor HP</dt><dd class="flex flex-wrap items-center gap-2 font-medium"><span id="v-hp"></span><span id="hp-wait" class="bd hidden" style="--c: var(--warn)"><i class="fa-solid fa-hourglass-half" aria-hidden="true"></i>Menunggu verifikasi</span></dd></div><button type="button" class="btn btn-line" data-edit="ph-panel" aria-expanded="false" aria-controls="ph-panel">Ubah</button></div>
      </dl>
      <form id="ph-form" class="panel mb-2 hidden rounded-xl border border-line bg-bg p-4" novalidate>
        <label for="ph" class="lbl">Nomor HP baru</label>
        <input id="ph" type="tel" inputmode="tel" maxlength="16" class="fld" placeholder="081234567890" autocomplete="tel" aria-describedby="ph-error" />
        <p id="ph-error" class="err hidden"></p>
        <p class="mt-2 text-xs text-muted">Kode verifikasi akan dikirim ke nomor baru.</p>
        <div class="mt-3 flex gap-2"><button type="submit" class="btn bg-primary text-on">Simpan</button><button type="button" class="btn btn-line" data-cancel>Batal</button></div>
      </form>
      <dl class="divide-y divide-line border-t border-line">
        <div class="flex items-center gap-3 py-3"><i class="fa-solid fa-key w-5 text-center text-muted" aria-hidden="true"></i><div class="min-w-0 flex-1"><dt class="text-xs text-muted">Password</dt><dd class="font-medium tracking-widest">••••••••</dd></div><button type="button" class="btn btn-line" data-edit="pw-panel" aria-expanded="false" aria-controls="pw-panel">Ubah</button></div>
      </dl>
      <form id="pw-form" class="panel mb-2 hidden space-y-3 rounded-xl border border-line bg-bg p-4" novalidate>
        <div><label for="pw0" class="lbl">Password saat ini</label><input id="pw0" type="password" class="fld" autocomplete="current-password" aria-describedby="pw0-error" /><p id="pw0-error" class="err hidden"></p></div>
        <div><label for="pw1" class="lbl">Password baru</label><input id="pw1" type="password" class="fld" autocomplete="new-password" aria-describedby="pw1-error" /><p id="pw1-error" class="err hidden"></p><p class="mt-1.5 text-xs text-muted">Minimal 8 karakter, termasuk angka dan huruf kecil.</p></div>
        <div><label for="pw2" class="lbl">Konfirmasi password baru</label><input id="pw2" type="password" class="fld" autocomplete="new-password" aria-describedby="pw2-error" /><p id="pw2-error" class="err hidden"></p></div>
        <div class="flex gap-2"><button type="submit" class="btn bg-primary text-on">Simpan</button><button type="button" class="btn btn-line" data-cancel>Batal</button></div>
      </form>

      <p class="sec-h mt-6">Sekolah <span class="font-normal normal-case tracking-normal">(diubah oleh admin sekolah)</span></p>
      <dl class="divide-y divide-line">
        <div class="flex items-center gap-3 py-3"><i class="fa-solid fa-user-graduate w-5 text-center text-muted" aria-hidden="true"></i><div class="min-w-0 flex-1"><dt class="text-xs text-muted">Nama lengkap</dt><dd id="v-nama" class="font-medium"></dd></div><i class="fa-solid fa-lock text-xs text-muted" aria-label="Tidak bisa diubah"></i></div>
        <div class="flex items-center gap-3 py-3"><i class="fa-solid fa-school w-5 text-center text-muted" aria-hidden="true"></i><div class="min-w-0 flex-1"><dt class="text-xs text-muted">Kelas</dt><dd id="v-kelas" class="font-medium"></dd></div><i class="fa-solid fa-lock text-xs text-muted" aria-label="Tidak bisa diubah"></i></div>
        <div class="flex items-center gap-3 py-3"><i class="fa-solid fa-chalkboard-user w-5 text-center text-muted" aria-hidden="true"></i><div class="min-w-0 flex-1"><dt class="text-xs text-muted">Wali Kelas</dt><dd id="v-wali" class="font-medium"></dd></div><i class="fa-solid fa-lock text-xs text-muted" aria-label="Tidak bisa diubah"></i></div>
        <div class="flex items-center gap-3 py-3"><i class="fa-solid fa-calendar-check w-5 text-center text-muted" aria-hidden="true"></i><div class="min-w-0 flex-1"><dt class="text-xs text-muted">Bergabung</dt><dd id="v-join" class="font-medium"></dd></div></div>
      </dl>

      <p class="sec-h mt-6">Privasi</p>
      <div class="flex items-center gap-4 py-3">
        <div class="min-w-0 flex-1"><p id="sw-l" class="font-medium">Rahasiakan identitasku secara bawaan</p><p id="sw-d" class="mt-0.5 text-xs text-muted">Jadi pilihan awal di formulir laporan. Tetap bisa diubah di tiap laporan.</p></div>
        <button id="sw" type="button" class="sw" role="switch" aria-checked="true" aria-labelledby="sw-l" aria-describedby="sw-d"></button>
      </div>

      <button type="button" class="logout-open btn btn-bad mt-5 w-full"><i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i>Keluar</button>
    </section>

    <!-- 3. Info aplikasi -->
    <section class="rounded-2xl border border-line bg-surface p-6 text-center" aria-label="Info aplikasi">
      <span class="ico-primary mx-auto grid h-12 w-12 place-items-center rounded-xl text-xl"><i class="fa-solid fa-shield-heart" aria-hidden="true"></i></span>
      <p class="mt-3 font-heading text-lg font-semibold">Lapor<span class="text-primary">Bullying</span></p>
      <p class="mt-1 text-sm text-muted">Copyright &copy; 2026 Nexdy Experiment &middot; v1.5</p>
      <ul class="mt-4 flex flex-wrap justify-center gap-x-5 gap-y-2 text-sm font-semibold text-primary">
        <li><a href="#" class="hover:underline">Ketentuan Layanan</a></li>
        <li><a href="#" class="hover:underline">Kebijakan Privasi</a></li>
        <li><a href="mailto:laporbullying17@smk.sch.id" class="hover:underline">Hubungi admin sekolah</a></li>
      </ul>
    </section>
  </main>

  @include('partials.siswa-footer')
</div>

<div id="out-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 p-4" role="dialog" aria-modal="true" aria-labelledby="out-title">
  <div class="w-full max-w-sm rounded-2xl border border-line bg-surface p-6 text-center">
    <span class="mx-auto grid h-12 w-12 place-items-center rounded-full bg-soft text-xl text-primary"><i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i></span>
    <h2 id="out-title" class="mt-4 font-heading text-lg font-semibold">Keluar dari akun?</h2>
    <p class="mt-2 text-sm text-muted">Kamu perlu masuk lagi untuk membuat laporan atau melihat riwayat.</p>
    <div class="mt-6 grid grid-cols-2 gap-3"><button id="out-cancel" type="button" class="btn btn-line h-11">Batal</button><a id="out-go" href="{{ route('login') }}" class="btn bg-primary text-on h-11">Keluar</a></div>
  </div>
</div>
<div id="toast" role="status" aria-live="polite" class="fixed bottom-5 left-1/2 z-[80] hidden max-w-[90vw] -translate-x-1/2 rounded-xl border border-line bg-surface px-4 py-3 text-sm shadow-xl"></div>
@endsection

@push('scripts')
<script>
$(function () {
  function ago(n) { var d = new Date(); d.setDate(d.getDate() - n); return d; }

  var USER = {
    name: @json(auth()->user()->name ?? 'Febri Pratama'),
    kelas: 'X RPL 1',
    username: 'febri.pratama',
    email: @json(auth()->user()->email ?? 'febri.pratama@gmail.com'),
    hp: @json(auth()->user()->no_telepon ?? '081234567890'),
    wali: 'Pak Dedi Kurniawan, S.Kom.',
    joined: ago(120),
    verified: true,
    foto: ''
  };
  function ini(n) { return $.map(n.split(' ').slice(0, 2), function (w) { return w.charAt(0); }).join(''); }
  function fmtHp(v) { return /^0/.test(v) ? v.replace(/(\d{4})(?=\d)/g, '$1 ') : v; }

  $('#menu-btn').on('click', function () {
    var open = $('#mobile-panel').toggleClass('hidden').is(':visible');
    $(this).attr({ 'aria-expanded': open, 'aria-label': open ? 'Tutup menu' : 'Buka menu' }).find('i').attr('class', open ? 'fa-solid fa-xmark' : 'fa-solid fa-bars');
  });
  $('#user-btn').on('click', function (e) { e.stopPropagation(); $(this).attr('aria-expanded', $('#user-menu').toggleClass('hidden').is(':visible')); });
  $(document).on('click', function () { $('#user-menu').addClass('hidden'); $('#user-btn').attr('aria-expanded', false); });

  function paintPhoto() {
    var inner = USER.foto ? '<img src="' + USER.foto + '" alt="" class="h-full w-full object-cover" />' : ini(USER.name);
    $('#ava, #user-ini').html(inner);
    $('#foto-hapus').toggleClass('hidden', !USER.foto);
  }
  $('#user-name').text(USER.name); $('#p-name').text(USER.name); $('#p-kelas').text('Kelas ' + USER.kelas);
  $('#p-verif').html(USER.verified ? '<i class="fa-solid fa-circle-check" aria-hidden="true"></i>Terverifikasi' : '<i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i>Belum diverifikasi').css('--c', USER.verified ? 'var(--primary)' : 'var(--warn)');
  $('#v-username').text(USER.username); $('#v-email').text(USER.email); $('#v-hp').text(fmtHp(USER.hp));
  $('#v-nama').text(USER.name); $('#v-kelas').text(USER.kelas); $('#v-wali').text(USER.wali);
  $('#v-join').text(USER.joined.toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' }));
  paintPhoto();

  function fotoErr(m) { $('#foto-error').text(m).toggleClass('hidden', !m); }
  $('#foto').on('change', function () {
    var f = this.files[0]; this.value = ''; fotoErr('');
    if (!f) return;
    if (!/^image\/(jpeg|png)$/.test(f.type)) return fotoErr('Foto harus berformat JPG atau PNG.');
    if (f.size > 2 * 1048576) return fotoErr('Ukuran foto maksimal 2 MB.');
    var r = new FileReader();
    r.onload = function () {
      var img = new Image();
      img.onload = function () {
        var s = Math.min(img.width, img.height), c = document.createElement('canvas'); c.width = c.height = 256;
        c.getContext('2d').drawImage(img, (img.width - s) / 2, (img.height - s) / 2, s, s, 0, 0, 256, 256);
        USER.foto = c.toDataURL('image/jpeg', .85); paintPhoto(); toast('Foto profil diperbarui (demo).');
      };
      img.onerror = function () { fotoErr('File gambar tidak bisa dibaca.'); };
      img.src = r.result;
    };
    r.readAsDataURL(f);
  });
  $('#foto-hapus').on('click', function () { USER.foto = ''; paintPhoto(); toast('Foto profil dihapus (demo).'); });

  function closePanels() { $('.panel').addClass('hidden'); $('[data-edit]').attr('aria-expanded', false); }
  $('[data-edit]').on('click', function () {
    var $p = $('#' + $(this).data('edit')), open = $p.hasClass('hidden');
    closePanels();
    if (open) { $p.removeClass('hidden').find('input').first().trigger('focus'); $(this).attr('aria-expanded', true); }
  });
  $('[data-cancel]').on('click', function () { var id = $(this).closest('.panel').attr('id'); closePanels(); $('[data-edit="' + id + '"]').trigger('focus'); });
  function setErr(id, m) {
    var $i = $('#' + id);
    $('#' + id + '-error').text(m).toggleClass('hidden', !m);
    $i.toggleClass('is-invalid', !!m); if (m) $i.attr('aria-invalid', 'true'); else $i.removeAttr('aria-invalid');
  }
  $('.panel input').on('input', function () { if ($(this).hasClass('is-invalid')) setErr(this.id, ''); });

  $('#ph-form').on('submit', function (e) {
    e.preventDefault();
    var v = $.trim($('#ph').val()).replace(/[\s-]/g, '');
    if (!v) return setErr('ph', 'Nomor HP wajib diisi.');
    if (!/^(\+62|62|0)8[1-9][0-9]{7,11}$/.test(v)) return setErr('ph', 'Nomor HP tidak valid. Contoh: 081234567890.');
    if (v === USER.hp) return setErr('ph', 'Nomor ini sama dengan nomor saat ini.');
    setErr('ph', '');
    USER.hp = v; $('#v-hp').text(fmtHp(v)); $('#hp-wait').removeClass('hidden'); $('#ph').val('');
    closePanels(); $('[data-edit="ph-panel"]').trigger('focus'); toast('Kode verifikasi dikirim ke nomor baru (demo).');
  });

  $('#pw-form').on('submit', function (e) {
    e.preventDefault();
    var a = $('#pw0').val(), b = $('#pw1').val(), c = $('#pw2').val(), bad = null;
    var m0 = a ? '' : 'Password saat ini wajib diisi.';
    var m1 = !b ? 'Password baru wajib diisi.' : /\s/.test(b) ? 'Password tidak boleh mengandung spasi.' : (b.length < 8 || !/\d/.test(b) || !/[a-z]/.test(b)) ? 'Password minimal 8 karakter, termasuk angka dan huruf kecil.' : b === a ? 'Password baru tidak boleh sama dengan yang lama.' : '';
    var m2 = !c ? 'Konfirmasi password wajib diisi.' : c !== b ? 'Password tidak sama.' : '';
    $.each([['pw0', m0], ['pw1', m1], ['pw2', m2]], function (_, x) { setErr(x[0], x[1]); if (x[1] && !bad) bad = x[0]; });
    if (bad) { $('#' + bad).trigger('focus'); return; }
    this.reset(); closePanels(); $('[data-edit="pw-panel"]').trigger('focus'); toast('Password berhasil diubah (demo).');
  });

  var rahasia = true;
  try { rahasia = localStorage.getItem('rahasia') !== '0'; } catch (e) {}
  $('#sw').attr('aria-checked', rahasia).on('click', function () {
    rahasia = !rahasia; $(this).attr('aria-checked', rahasia);
    try { localStorage.setItem('rahasia', rahasia ? '1' : '0'); } catch (e) {}
    toast(rahasia ? 'Identitasmu dirahasiakan secara bawaan.' : 'Identitasmu tidak dirahasiakan secara bawaan.');
  });

  var tt, $op = null;
  function toast(m) { $('#toast').text(m).removeClass('hidden'); clearTimeout(tt); tt = setTimeout(function () { $('#toast').addClass('hidden'); }, 4000); }
  function openOut(el) { $op = el; $('#app').attr('inert', ''); $('#out-modal').removeClass('hidden').addClass('flex'); $('#out-cancel').trigger('focus'); }
  function closeOut() { $('#out-modal').addClass('hidden').removeClass('flex'); $('#app').removeAttr('inert'); if ($op) $op.trigger('focus'); }
  $(document).on('click', '.logout-open', function () { openOut($(this)); });
  $('#out-cancel').on('click', closeOut);
  $('#out-modal').on('click', function (e) { if (e.target === this) closeOut(); });
  $(document).on('keydown', function (e) { if (e.key === 'Escape') { if (!$('#out-modal').hasClass('hidden')) closeOut(); $('#user-menu').addClass('hidden'); } });
});
</script>
@endpush
