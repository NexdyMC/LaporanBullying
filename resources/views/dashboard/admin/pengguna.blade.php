@extends('layouts.staff', ['pageTitle' => 'Kelola Pengguna', 'roleLabel' => 'Admin'])

@section('title', 'Kelola Pengguna | LaporBullying')

@php
  $roleLabels = [
    'siswa' => 'Siswa',
    'guru_bk' => 'Guru BK',
    'admin' => 'Admin',
  ];
  $roleClasses = [
    'guru_bk' => 's-diterima',
    'siswa' => 's-selesai',
    'admin' => 's-diproses',
  ];

  $sortUrl = function (string $col) use ($selectedRole, $selectedKelas, $search, $perPage, $sort, $dir): string {
    $nextDir = ($sort === $col && $dir === 'asc') ? 'desc' : 'asc';
    return route('admin.pengguna.index', array_filter([
      'role' => $selectedRole !== 'semua' ? $selectedRole : null,
      'kelas_id' => $selectedKelas,
      'q' => $search !== '' ? $search : null,
      'per_page' => $perPage !== 15 ? $perPage : null,
      'sort' => $col,
      'dir' => $nextDir,
    ]));
  };

  $sortIcon = function (string $col) use ($sort, $dir): string {
    if ($sort !== $col) {
      return 'fa-sort opacity-40';
    }
    return $dir === 'asc' ? 'fa-sort-up text-primary' : 'fa-sort-down text-primary';
  };
@endphp

@section('staff_content')
  @if (session('success'))
    <div role="status" class="flex items-center gap-3 rounded-xl border border-[rgb(var(--ok)/.4)] bg-[rgb(var(--ok)/.1)] px-4 py-3 text-sm font-medium text-[rgb(var(--ok))]">
      <i class="fa-solid fa-circle-check shrink-0" aria-hidden="true"></i>
      <span>{{ session('success') }}</span>
    </div>
  @endif

  @if (session('error'))
    <div role="alert" class="box-bad flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium text-[rgb(var(--bad))]">
      <i class="fa-solid fa-circle-exclamation shrink-0" aria-hidden="true"></i>
      <span>{{ session('error') }}</span>
    </div>
  @endif

  @if ($errors->any())
    <div role="alert" class="box-bad rounded-xl px-4 py-3 text-sm text-[rgb(var(--bad))]">
      <p class="font-semibold"><i class="fa-solid fa-triangle-exclamation mr-1.5" aria-hidden="true"></i>Periksa kembali input Anda:</p>
      <ul class="mt-1 list-disc space-y-0.5 pl-5">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <!-- Header Card dengan 2 Kotak Ringkasan (mengikuti layout referensi) -->
  <section class="card flex flex-col justify-between gap-4 p-5 sm:flex-row sm:items-center">
    <div class="flex items-start gap-4">
      <span class="tile s-diproses"><i class="fa-solid fa-users-gear" aria-hidden="true"></i></span>
      <div>
        <h2 class="font-heading text-xl font-bold">Kelola Pengguna &amp; Role</h2>
        <p class="mt-0.5 text-xs text-muted sm:text-sm">Tambah, ubah data &amp; role, reset password, atau hapus akun Admin, Guru BK, dan Siswa.</p>
      </div>
    </div>
    <div class="flex shrink-0 items-center gap-2.5">
      <div class="min-w-[88px] rounded-xl border border-line bg-bg px-4 py-2.5 text-center">
        <p class="font-heading text-xl font-bold leading-tight text-primary">{{ $totalPengguna }}</p>
        <p class="text-[11px] text-muted">Pengguna</p>
      </div>
      <div class="min-w-[88px] rounded-xl border border-line bg-bg px-4 py-2.5 text-center">
        <p class="font-heading text-xl font-bold leading-tight">{{ $totalKelas }}</p>
        <p class="text-[11px] text-muted">Kelas</p>
      </div>
    </div>
  </section>

  <!-- Card Tabel Utama -->
  <section class="card overflow-hidden">
    <!-- Baris Judul + Tombol Aksi -->
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-line p-5 pb-4">
      <h3 class="font-heading text-lg font-bold">Daftar Pengguna</h3>
      <button type="button" id="btn-add-user" class="btn h-10 bg-primary px-4 text-xs text-on sm:text-sm">
        <i class="fa-solid fa-user-plus" aria-hidden="true"></i>Tambah Pengguna
      </button>
    </div>

    <!-- Baris Filter & Kontrol (1 Baris) -->
    <div class="space-y-3 border-b border-line p-5 pt-4">
      <form id="filter-pengguna" method="GET" action="{{ route('admin.pengguna.index') }}" class="flex flex-col gap-2.5 lg:flex-row lg:items-center">
        <input type="hidden" name="sort" value="{{ $sort }}" />
        <input type="hidden" name="dir" value="{{ $dir }}" />

        <select name="per_page" class="fld js-auto-submit w-full lg:w-32" aria-label="Jumlah baris per halaman">
          @foreach ([15, 30, 50] as $pp)
            <option value="{{ $pp }}" @selected($perPage === $pp)>{{ $pp }} baris</option>
          @endforeach
        </select>

        <div class="relative flex-1">
          <i class="fa-solid fa-magnifying-glass pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-xs text-muted" aria-hidden="true"></i>
          <input id="q-user" name="q" type="search" value="{{ $search }}" class="fld pl-9" placeholder="Cari nama, email, atau NIS/NIP..." />
        </div>

        <select name="kelas_id" class="fld js-auto-submit w-full lg:w-44" aria-label="Filter berdasarkan kelas">
          <option value="">Semua kelas</option>
          @foreach ($kelasList as $k)
            <option value="{{ $k->id }}" @selected($selectedKelas === $k->id)>{{ $k->nama_kelas }}</option>
          @endforeach
        </select>

        <select name="role" class="fld js-auto-submit w-full lg:w-40" aria-label="Filter berdasarkan role">
          <option value="semua" @selected($selectedRole === 'semua')>Semua role</option>
          @foreach ($roleLabels as $rKey => $rLabel)
            <option value="{{ $rKey }}" @selected($selectedRole === $rKey)>{{ $rLabel }}</option>
          @endforeach
        </select>

        <a href="{{ route('admin.pengguna.index') }}" class="btn btn-line h-10 shrink-0 px-4 text-xs">
          <i class="fa-solid fa-rotate-left" aria-hidden="true"></i>Reset
        </a>
      </form>

      <p class="text-xs text-muted">
        @if ($users->total() > 0)
          Menampilkan <strong class="text-text">{{ $users->firstItem() }}&ndash;{{ $users->lastItem() }}</strong> dari <strong class="text-text">{{ $users->total() }}</strong> pengguna
        @else
          Menampilkan <strong class="text-text">0</strong> pengguna
        @endif
      </p>
    </div>

    <!-- Tabel Data -->
    <div class="overflow-x-auto">
      <table class="w-full text-left text-sm">
        <thead class="border-b border-line bg-soft/60 text-xs font-bold uppercase tracking-wider text-muted">
          <tr>
            <th scope="col" class="px-5 py-3">
              <a href="{{ $sortUrl('nomor_induk') }}" class="inline-flex items-center gap-1.5 hover:text-text">
                NIS / NIP <i class="fa-solid {{ $sortIcon('nomor_induk') }}" aria-hidden="true"></i>
              </a>
            </th>
            <th scope="col" class="px-3 py-3">
              <a href="{{ $sortUrl('name') }}" class="inline-flex items-center gap-1.5 hover:text-text">
                Nama <i class="fa-solid {{ $sortIcon('name') }}" aria-hidden="true"></i>
              </a>
            </th>
            <th scope="col" class="px-3 py-3">
              <a href="{{ $sortUrl('email') }}" class="inline-flex items-center gap-1.5 hover:text-text">
                Email <i class="fa-solid {{ $sortIcon('email') }}" aria-hidden="true"></i>
              </a>
            </th>
            <th scope="col" class="px-3 py-3">Kelas</th>
            <th scope="col" class="px-3 py-3">
              <a href="{{ $sortUrl('role') }}" class="inline-flex items-center gap-1.5 hover:text-text">
                Role <i class="fa-solid {{ $sortIcon('role') }}" aria-hidden="true"></i>
              </a>
            </th>
            <th scope="col" class="px-3 py-3 text-center">Edit</th>
            <th scope="col" class="px-3 py-3 text-center">Password</th>
            <th scope="col" class="px-5 py-3 text-center">Hapus</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-line font-medium">
          @forelse ($users as $user)
            <tr class="hover:bg-soft/40">
              <td class="whitespace-nowrap px-5 py-3.5 text-xs font-semibold text-primary">{{ $user->nomor_induk ?? '-' }}</td>
              <td class="px-3 py-3.5 font-bold">
                {{ $user->name }}
                @if ($user->id === auth()->id())
                  <span class="ml-1.5 text-[11px] font-normal text-muted">(Anda)</span>
                @endif
              </td>
              <td class="px-3 py-3.5 text-xs text-muted">{{ $user->email }}</td>
              <td class="whitespace-nowrap px-3 py-3.5 text-xs text-muted">{{ $user->kelas?->nama_kelas ?? '-' }}</td>
              <td class="px-3 py-3.5">
                <span class="bd {{ $roleClasses[$user->role] ?? 's-diproses' }}">{{ $roleLabels[$user->role] ?? $user->role }}</span>
              </td>
              <td class="whitespace-nowrap px-3 py-3.5 text-center">
                <button type="button"
                        class="btn-edit btn btn-line h-9 px-3 text-xs"
                        data-url="{{ route('admin.pengguna.update', $user) }}"
                        data-name="{{ $user->name }}"
                        data-email="{{ $user->email }}"
                        data-telepon="{{ $user->no_telepon }}"
                        data-induk="{{ $user->nomor_induk }}"
                        data-role="{{ $user->role }}"
                        data-kelas="{{ $user->kelas_id }}">
                  <i class="fa-solid fa-pen" aria-hidden="true"></i>Edit
                </button>
              </td>
              <td class="whitespace-nowrap px-3 py-3.5 text-center">
                <button type="button"
                        class="btn-reset-pw btn btn-line h-9 px-3 text-xs"
                        data-url="{{ route('admin.pengguna.reset-password', $user) }}"
                        data-name="{{ $user->name }}">
                  <i class="fa-solid fa-key" aria-hidden="true"></i>Password
                </button>
              </td>
              <td class="whitespace-nowrap px-5 py-3.5 text-center">
                @if ($user->id !== auth()->id() && $user->role !== 'admin')
                  <form method="POST" action="{{ route('admin.pengguna.destroy', $user) }}" class="inline js-confirm-submit" data-confirm="Hapus akun &quot;{{ $user->name }}&quot;? Tindakan ini tidak dapat dibatalkan.">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-bad h-9 px-3 text-xs"><i class="fa-solid fa-trash" aria-hidden="true"></i>Hapus</button>
                  </form>
                @else
                  <span class="text-xs text-muted">-</span>
                @endif
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="8" class="px-5 py-10 text-center text-muted">Tidak ada pengguna ditemukan.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    @if ($users->hasPages())
      <div class="border-t border-line px-5 py-4">
        {{ $users->links() }}
      </div>
    @endif
  </section>

  <!-- Modal Tambah Pengguna -->
  <div id="modal-add-user" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 p-4" role="dialog" aria-modal="true" aria-labelledby="add-modal-title">
    <div class="max-h-[90vh] w-full max-w-lg space-y-4 overflow-y-auto rounded-2xl border border-line bg-surface p-6">
      <div class="flex items-center justify-between gap-3 border-b border-line pb-3">
        <h3 id="add-modal-title" class="font-heading text-lg font-bold">Tambah Pengguna Baru</h3>
        <button type="button" class="btn-close-modal rounded-lg p-1.5 text-muted hover:bg-soft hover:text-text" data-target="#modal-add-user" aria-label="Tutup"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button>
      </div>
      <form method="POST" action="{{ route('admin.pengguna.store') }}" class="js-prevent-double space-y-3">
        @csrf
        <div>
          <label for="add-name" class="lbl">Nama Lengkap</label>
          <input id="add-name" name="name" type="text" class="fld" value="{{ old('name') }}" required maxlength="255" />
        </div>
        <div>
          <label for="add-email" class="lbl">Email</label>
          <input id="add-email" name="email" type="email" class="fld" value="{{ old('email') }}" required maxlength="255" />
        </div>
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
          <div>
            <label for="add-induk" class="lbl">NIS / NIP <span class="font-normal text-muted">(opsional)</span></label>
            <input id="add-induk" name="nomor_induk" type="text" class="fld" value="{{ old('nomor_induk') }}" maxlength="30" />
          </div>
          <div>
            <label for="add-telepon" class="lbl">No. Telepon <span class="font-normal text-muted">(opsional)</span></label>
            <input id="add-telepon" name="no_telepon" type="text" class="fld" value="{{ old('no_telepon') }}" maxlength="20" />
          </div>
        </div>
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
          <div>
            <label for="add-role" class="lbl">Role</label>
            <select id="add-role" name="role" class="fld" required>
              @foreach ($roleLabels as $val => $lbl)
                <option value="{{ $val }}" @selected(old('role', 'siswa') === $val)>{{ $lbl }}</option>
              @endforeach
            </select>
          </div>
          <div id="add-kelas-wrap">
            <label for="add-kelas" class="lbl">Kelas <span class="font-normal text-muted">(opsional)</span></label>
            <select id="add-kelas" name="kelas_id" class="fld">
              <option value="">-- Pilih Kelas --</option>
              @foreach ($kelasList as $k)
                <option value="{{ $k->id }}" @selected(old('kelas_id') == $k->id)>{{ $k->nama_kelas }}</option>
              @endforeach
            </select>
          </div>
        </div>
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
          <div>
            <label for="add-pw" class="lbl">Password</label>
            <input id="add-pw" name="password" type="password" class="fld" required minlength="8" autocomplete="new-password" />
          </div>
          <div>
            <label for="add-pw-confirm" class="lbl">Konfirmasi Password</label>
            <input id="add-pw-confirm" name="password_confirmation" type="password" class="fld" required minlength="8" autocomplete="new-password" />
          </div>
        </div>
        <div class="flex gap-2 pt-2">
          <button type="button" class="btn-close-modal btn btn-line flex-1" data-target="#modal-add-user">Batal</button>
          <button type="submit" class="btn flex-1 bg-primary text-on" data-loading-text="Menyimpan...">Simpan Pengguna</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Modal Edit Pengguna -->
  <div id="modal-edit-user" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 p-4" role="dialog" aria-modal="true" aria-labelledby="edit-modal-title">
    <div class="max-h-[90vh] w-full max-w-lg space-y-4 overflow-y-auto rounded-2xl border border-line bg-surface p-6">
      <div class="flex items-center justify-between gap-3 border-b border-line pb-3">
        <h3 id="edit-modal-title" class="font-heading text-lg font-bold">Edit Pengguna &amp; Role</h3>
        <button type="button" class="btn-close-modal rounded-lg p-1.5 text-muted hover:bg-soft hover:text-text" data-target="#modal-edit-user" aria-label="Tutup"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button>
      </div>
      <form id="form-edit-user" method="POST" action="" class="js-prevent-double space-y-3">
        @csrf
        @method('PUT')
        <input type="hidden" name="role_filter" value="{{ $selectedRole }}" />
        <div>
          <label for="edit-name" class="lbl">Nama Lengkap</label>
          <input id="edit-name" name="name" type="text" class="fld" required maxlength="255" />
        </div>
        <div>
          <label for="edit-email" class="lbl">Email</label>
          <input id="edit-email" name="email" type="email" class="fld" required maxlength="255" />
        </div>
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
          <div>
            <label for="edit-induk" class="lbl">NIS / NIP <span class="font-normal text-muted">(opsional)</span></label>
            <input id="edit-induk" name="nomor_induk" type="text" class="fld" maxlength="30" />
          </div>
          <div>
            <label for="edit-telepon" class="lbl">No. Telepon <span class="font-normal text-muted">(opsional)</span></label>
            <input id="edit-telepon" name="no_telepon" type="text" class="fld" maxlength="20" />
          </div>
        </div>
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
          <div>
            <label for="edit-role" class="lbl">Role</label>
            <select id="edit-role" name="role" class="fld" required>
              @foreach ($roleLabels as $val => $lbl)
                <option value="{{ $val }}">{{ $lbl }}</option>
              @endforeach
            </select>
          </div>
          <div id="edit-kelas-wrap">
            <label for="edit-kelas" class="lbl">Kelas <span class="font-normal text-muted">(opsional)</span></label>
            <select id="edit-kelas" name="kelas_id" class="fld">
              <option value="">-- Pilih Kelas --</option>
              @foreach ($kelasList as $k)
                <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
              @endforeach
            </select>
          </div>
        </div>
        <div class="flex gap-2 pt-2">
          <button type="button" class="btn-close-modal btn btn-line flex-1" data-target="#modal-edit-user">Batal</button>
          <button type="submit" class="btn flex-1 bg-primary text-on" data-loading-text="Menyimpan...">Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Modal Reset Password -->
  <div id="modal-reset-pw" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 p-4" role="dialog" aria-modal="true" aria-labelledby="pw-modal-title">
    <div class="w-full max-w-md space-y-4 rounded-2xl border border-line bg-surface p-6">
      <div class="flex items-center justify-between gap-3 border-b border-line pb-3">
        <h3 id="pw-modal-title" class="font-heading text-lg font-bold">Reset Password</h3>
        <button type="button" class="btn-close-modal rounded-lg p-1.5 text-muted hover:bg-soft hover:text-text" data-target="#modal-reset-pw" aria-label="Tutup"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button>
      </div>
      <p class="text-sm text-muted">Atur password baru untuk akun <strong id="reset-pw-name" class="text-text"></strong>.</p>
      <form id="form-reset-pw" method="POST" action="" class="js-prevent-double space-y-3">
        @csrf
        @method('PUT')
        <div>
          <label for="reset-pw-input" class="lbl">Password Baru</label>
          <input id="reset-pw-input" name="password" type="password" class="fld" required minlength="8" autocomplete="new-password" />
        </div>
        <div>
          <label for="reset-pw-confirm" class="lbl">Konfirmasi Password Baru</label>
          <input id="reset-pw-confirm" name="password_confirmation" type="password" class="fld" required minlength="8" autocomplete="new-password" />
        </div>
        <div class="flex gap-2 pt-2">
          <button type="button" class="btn-close-modal btn btn-line flex-1" data-target="#modal-reset-pw">Batal</button>
          <button type="submit" class="btn flex-1 bg-primary text-on" data-loading-text="Mereset...">Reset Password</button>
        </div>
      </form>
    </div>
  </div>
@endsection

@push('scripts')
  <script>
  $(function () {
    $('.js-auto-submit').on('change', function () {
      $('#filter-pengguna').trigger('submit');
    });

    function openModal(sel) { $(sel).removeClass('hidden').addClass('flex'); }
    function closeModal(sel) { $(sel).addClass('hidden').removeClass('flex'); }

    function toggleKelas(roleSel, wrapSel) {
      var isSiswa = $(roleSel).val() === 'siswa';
      $(wrapSel).toggleClass('hidden', !isSiswa);
    }

    $('#add-role').on('change', function () { toggleKelas('#add-role', '#add-kelas-wrap'); });
    $('#edit-role').on('change', function () { toggleKelas('#edit-role', '#edit-kelas-wrap'); });
    toggleKelas('#add-role', '#add-kelas-wrap');

    $('#btn-add-user').on('click', function () { openModal('#modal-add-user'); });
    $('.btn-close-modal').on('click', function () { closeModal($(this).data('target')); });

    $('.btn-edit').on('click', function () {
      var b = $(this);
      $('#form-edit-user').attr('action', b.data('url'));
      $('#edit-name').val(b.data('name'));
      $('#edit-email').val(b.data('email'));
      $('#edit-telepon').val(b.data('telepon') || '');
      $('#edit-induk').val(b.data('induk') || '');
      $('#edit-role').val(b.data('role'));
      $('#edit-kelas').val(b.data('kelas') || '');
      toggleKelas('#edit-role', '#edit-kelas-wrap');
      openModal('#modal-edit-user');
    });

    $('.btn-reset-pw').on('click', function () {
      var b = $(this);
      $('#form-reset-pw').attr('action', b.data('url'));
      $('#reset-pw-name').text(b.data('name'));
      $('#form-reset-pw')[0].reset();
      openModal('#modal-reset-pw');
    });

    $('.js-confirm-submit').on('submit', function (e) {
      var msg = $(this).data('confirm') || 'Yakin melanjutkan tindakan ini?';
      if (!confirm(msg)) {
        e.preventDefault();
        return;
      }
      var btn = $(this).find('button[type="submit"]');
      btn.prop('disabled', true).addClass('opacity-60 cursor-not-allowed');
    });

    $('.js-prevent-double').on('submit', function () {
      var btn = $(this).find('button[type="submit"]');
      if (btn.prop('disabled')) return false;
      var txt = btn.data('loading-text') || 'Memproses...';
      btn.prop('disabled', true).addClass('opacity-60 cursor-not-allowed').text(txt);
    });

    $(document).on('keydown', function (e) {
      if (e.key === 'Escape') {
        closeModal('#modal-add-user');
        closeModal('#modal-edit-user');
        closeModal('#modal-reset-pw');
      }
    });
  });
  </script>
@endpush
