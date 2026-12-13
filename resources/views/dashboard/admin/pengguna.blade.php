@extends('layouts.staff', ['pageTitle' => 'Kelola Pengguna', 'roleLabel' => 'Admin'])

@section('title', 'Kelola Pengguna | LaporBullying')

@section('staff_content')
  <section class="card flex flex-col justify-between gap-4 p-5 sm:flex-row sm:items-center">
    <div class="flex items-start gap-4">
      <span class="tile s-diproses"><i class="fa-solid fa-users-gear" aria-hidden="true"></i></span>
      <div>
        <h2 class="font-heading text-xl font-bold">Kelola Pengguna &amp; Role</h2>
        <p class="mt-0.5 text-xs text-muted sm:text-sm">Tambah, ubah role, reset password, atau hapus akun Guru BK, Siswa, Kepala Sekolah, dan Admin.</p>
      </div>
    </div>
    <button type="button" id="btn-add-user" class="btn bg-primary text-on shrink-0"><i class="fa-solid fa-user-plus" aria-hidden="true"></i>Tambah Pengguna</button>
  </section>

  <!-- Filter + Tabel Pengguna -->
  <section class="card overflow-hidden">
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-line p-5">
      <div class="flex flex-wrap gap-2">
        <button type="button" class="flt-role btn btn-line bg-primary text-on border-primary" data-role="semua">Semua</button>
        <button type="button" class="flt-role btn btn-line" data-role="guru_bk">Guru BK</button>
        <button type="button" class="flt-role btn btn-line" data-role="siswa">Siswa</button>
        <button type="button" class="flt-role btn btn-line" data-role="kepala_sekolah">Kepala Sekolah</button>
        <button type="button" class="flt-role btn btn-line" data-role="admin">Admin</button>
      </div>
      <input id="q-user" type="search" class="fld sm:w-64" placeholder="Cari nama, email, NIS/NIP..." />
    </div>

    <div class="overflow-x-auto">
      <table class="w-full text-left text-sm">
        <thead class="border-b border-line bg-soft/60 text-xs font-bold uppercase tracking-wider text-muted">
          <tr>
            <th scope="col" class="px-5 py-3">Nama</th>
            <th scope="col" class="px-3 py-3">Email</th>
            <th scope="col" class="px-3 py-3">NIS / NIP</th>
            <th scope="col" class="px-3 py-3">Role</th>
            <th scope="col" class="px-5 py-3 text-right">Aksi</th>
          </tr>
        </thead>
        <tbody id="tb-users" class="divide-y divide-line font-medium"></tbody>
      </table>
    </div>
  </section>

  <!-- Modal Tambah / Edit Pengguna -->
  <div id="user-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 p-4" role="dialog" aria-modal="true">
    <div class="w-full max-w-md rounded-2xl border border-line bg-surface p-6 space-y-4">
      <h3 id="modal-title" class="font-heading text-lg font-bold">Tambah Pengguna</h3>
      <form id="form-user" class="space-y-3">
        <input type="hidden" id="u-idx" value="-1" />
        <div><label for="u-name" class="lbl">Nama Lengkap</label><input id="u-name" type="text" class="fld" required /></div>
        <div><label for="u-email" class="lbl">Email</label><input id="u-email" type="email" class="fld" required /></div>
        <div class="grid grid-cols-2 gap-3">
          <div><label for="u-induk" class="lbl">NIS / NIP</label><input id="u-induk" type="text" class="fld" required /></div>
          <div>
            <label for="u-role" class="lbl">Role</label>
            <select id="u-role" class="fld" required>
              <option value="siswa">Siswa</option>
              <option value="guru_bk">Guru BK</option>
              <option value="kepala_sekolah">Kepala Sekolah</option>
              <option value="admin">Admin</option>
            </select>
          </div>
        </div>
        <div class="flex gap-2 pt-2">
          <button type="button" id="btn-cancel-user" class="btn btn-line flex-1">Batal</button>
          <button type="submit" class="btn bg-primary text-on flex-1">Simpan</button>
        </div>
      </form>
    </div>
  </div>

  <div id="toast" role="status" aria-live="polite" class="fixed bottom-5 left-1/2 z-[80] hidden max-w-[90vw] -translate-x-1/2 rounded-xl border border-line bg-surface px-4 py-3 text-sm shadow-xl"></div>
@endsection

@push('scripts')
  <script>
  $(function () {
    function esc(s) { return $('<div>').text(s == null ? '' : s).html(); }

    var USERS = [
      { name: 'Bu Ratna Sari, S.Pd.', email: 'ratna.bk@sekolah.sch.id', induk: '198504122010012001', role: 'guru_bk' },
      { name: 'Bapak Hendra Wijaya, S.Psi.', email: 'hendra.bk@sekolah.sch.id', induk: '198807152012011002', role: 'guru_bk' },
      { name: 'Febri Pratama', email: 'febri@febri.xyz', induk: '24251001', role: 'siswa' },
      { name: 'Drs. H. Ahmad Fauzi, M.Pd.', email: 'kepsek@sekolah.sch.id', induk: '197001011995011001', role: 'kepala_sekolah' },
      { name: 'Admin Sekolah', email: 'admin@sekolah.sch.id', induk: 'ADM-001', role: 'admin' }
    ];

    var ROLE_LABEL = { guru_bk: 'Guru BK', siswa: 'Siswa', kepala_sekolah: 'Kepala Sekolah', admin: 'Admin' };
    var ROLE_CLS = { guru_bk: 's-diterima', siswa: 's-selesai', kepala_sekolah: 's-ditinjau', admin: 's-diproses' };
    var state = { role: 'semua', q: '' };

    function render() {
      var q = state.q.toLowerCase();
      var list = $.grep(USERS, function (u) {
        if (state.role !== 'semua' && u.role !== state.role) return false;
        return !q || (u.name + ' ' + u.email + ' ' + u.induk).toLowerCase().indexOf(q) > -1;
      });

      $('#tb-users').html($.map(list, function (u) {
        var idx = USERS.indexOf(u);
        return '<tr class="hover:bg-soft/40">' +
          '<td class="px-5 py-3.5 font-bold">' + esc(u.name) + '</td>' +
          '<td class="px-3 py-3.5 text-muted">' + esc(u.email) + '</td>' +
          '<td class="px-3 py-3.5 text-xs">' + esc(u.induk) + '</td>' +
          '<td class="px-3 py-3.5"><span class="bd ' + ROLE_CLS[u.role] + '">' + ROLE_LABEL[u.role] + '</span></td>' +
          '<td class="px-5 py-3.5 text-right space-x-1">' +
            '<button type="button" class="btn-edit btn btn-line" data-idx="' + idx + '">Edit</button>' +
            '<button type="button" class="btn-del btn btn-bad" data-idx="' + idx + '">Hapus</button>' +
          '</td></tr>';
      }).join('') || '<tr><td colspan="5" class="px-5 py-8 text-center text-muted">Tidak ada pengguna ditemukan.</td></tr>');
    }
    render();

    $('.flt-role').on('click', function () {
      state.role = $(this).data('role');
      $('.flt-role').removeClass('bg-primary text-on border-primary');
      $(this).addClass('bg-primary text-on border-primary');
      render();
    });
    $('#q-user').on('input', function () { state.q = $.trim(this.value); render(); });

    $('#btn-add-user').on('click', function () {
      $('#modal-title').text('Tambah Pengguna');
      $('#u-idx').val(-1);
      $('#form-user')[0].reset();
      $('#user-modal').removeClass('hidden').addClass('flex');
    });
    $('#btn-cancel-user').on('click', function () { $('#user-modal').addClass('hidden').removeClass('flex'); });

    $(document).on('click', '.btn-edit', function () {
      var idx = +$(this).data('idx'), u = USERS[idx];
      $('#modal-title').text('Edit Pengguna & Role');
      $('#u-idx').val(idx);
      $('#u-name').val(u.name); $('#u-email').val(u.email); $('#u-induk').val(u.induk); $('#u-role').val(u.role);
      $('#user-modal').removeClass('hidden').addClass('flex');
    });

    $(document).on('click', '.btn-del', function () {
      var idx = +$(this).data('idx');
      if (!confirm('Hapus pengguna "' + USERS[idx].name + '"?')) return;
      USERS.splice(idx, 1);
      render();
      toast('Pengguna berhasil dihapus (demo).');
    });

    $('#form-user').on('submit', function (e) {
      e.preventDefault();
      var idx = +$('#u-idx').val();
      var data = { name: $('#u-name').val(), email: $('#u-email').val(), induk: $('#u-induk').val(), role: $('#u-role').val() };
      if (idx >= 0) USERS[idx] = data; else USERS.unshift(data);
      $('#user-modal').addClass('hidden').removeClass('flex');
      render();
      toast(idx >= 0 ? 'Data pengguna & role diperbarui (demo).' : 'Pengguna baru ditambahkan (demo).');
    });

    var tt;
    function toast(msg) { $('#toast').text(msg).removeClass('hidden'); clearTimeout(tt); tt = setTimeout(function () { $('#toast').addClass('hidden'); }, 3500); }
  });
  </script>
@endpush
