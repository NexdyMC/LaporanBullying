@extends('layouts.staff', ['pageTitle' => 'Kelola Kelas', 'roleLabel' => 'Admin'])

@section('title', 'Kelola Kelas | LaporBullying')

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

  <section class="card flex flex-col justify-between gap-4 p-5 sm:flex-row sm:items-center">
    <div class="flex items-start gap-4">
      <span class="tile s-selesai"><i class="fa-solid fa-school" aria-hidden="true"></i></span>
      <div>
        <h2 class="font-heading text-xl font-bold">Kelola Data Kelas</h2>
        <p class="mt-0.5 text-xs text-muted sm:text-sm">Tambah, ubah, atau hapus daftar kelas yang digunakan pada akun siswa dan pelaporan.</p>
      </div>
    </div>
  </section>

  <section class="grid grid-cols-1 gap-6">
    <div class="card p-5 space-y-4">
      <h3 class="font-heading text-lg font-bold border-b border-line pb-3">Tambah Kelas</h3>
      <form method="POST" action="{{ route('admin.kelas.store') }}" class="js-prevent-double grid grid-cols-1 sm:grid-cols-2 gap-2 justify-between items-end">
        @csrf
        <div>
          <label for="k-nama" class="lbl ">Nama Kelas</label>
          <input id="k-nama" name="nama_kelas" type="text" value="{{ old('nama_kelas') }}" class="fld @error('nama_kelas') is-invalid @enderror" placeholder="Contoh: X RPL 1" required maxlength="255" />
        </div>
        <button type="submit" class="btn bg-primary text-on text-sm w-full" data-loading-text="Menyimpan...">
          <i class="fa-solid fa-plus" aria-hidden="true"></i>Simpan Kelas
        </button>
      </form>
    </div>

    <div class="card overflow-hidden lg:col-span-2">
      <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
          <thead class="border-b border-line bg-soft/60 text-xs font-bold uppercase tracking-wider text-muted">
            <tr>
              <th scope="col" class="px-5 py-3">Nama Kelas</th>
              <th scope="col" class="px-3 py-3">Jumlah Pengguna</th>
              <th scope="col" class="px-5 py-3 text-right">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-line font-medium">
            @forelse ($kelasList as $kelas)
              <tr class="hover:bg-soft/40">
                <td class="px-5 py-3.5 font-bold">{{ $kelas->nama_kelas }}</td>
                <td class="px-3 py-3.5 text-muted">{{ $kelas->users_count }} akun</td>
                <td class="px-5 py-3.5 text-right whitespace-nowrap">
                  <div class="inline-flex gap-1.5">
                    <button type="button"
                            class="btn-edit-kelas btn btn-line h-9 px-3 text-xs"
                            data-url="{{ route('admin.kelas.update', $kelas) }}"
                            data-nama="{{ $kelas->nama_kelas }}">
                      <i class="fa-solid fa-pen" aria-hidden="true"></i>Edit
                    </button>
                    <form method="POST" action="{{ route('admin.kelas.destroy', $kelas) }}" class="inline js-confirm-submit" data-confirm="Hapus kelas &quot;{{ $kelas->nama_kelas }}&quot;? Siswa di kelas ini akan dikosongkan kolom kelasnya.">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-bad h-9 px-3 text-xs"><i class="fa-solid fa-trash" aria-hidden="true"></i>Hapus</button>
                    </form>
                  </div>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="3" class="px-5 py-10 text-center text-muted">Belum ada data kelas.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </section>

  <!-- Modal Edit Kelas -->
  <div id="modal-edit-kelas" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 p-4" role="dialog" aria-modal="true" aria-labelledby="edit-kelas-title">
    <div class="w-full max-w-md rounded-2xl border border-line bg-surface p-6 space-y-4">
      <div class="flex items-center justify-between gap-3 border-b border-line pb-3">
        <h3 id="edit-kelas-title" class="font-heading text-lg font-bold">Edit Nama Kelas</h3>
        <button type="button" class="btn-close-modal rounded-lg p-1.5 text-muted hover:bg-soft hover:text-text" data-target="#modal-edit-kelas" aria-label="Tutup"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button>
      </div>
      <form id="form-edit-kelas" method="POST" action="" class="js-prevent-double space-y-3">
        @csrf
        @method('PUT')
        <div>
          <label for="edit-k-nama" class="lbl">Nama Kelas</label>
          <input id="edit-k-nama" name="nama_kelas" type="text" class="fld" required maxlength="255" />
        </div>
        <div class="flex gap-2 pt-2">
          <button type="button" class="btn-close-modal btn btn-line flex-1" data-target="#modal-edit-kelas">Batal</button>
          <button type="submit" class="btn bg-primary text-on flex-1" data-loading-text="Menyimpan...">Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>
@endsection

@push('scripts')
  <script>
  $(function () {
    function openModal(sel) { $(sel).removeClass('hidden').addClass('flex'); }
    function closeModal(sel) { $(sel).addClass('hidden').removeClass('flex'); }

    $('.btn-edit-kelas').on('click', function () {
      $('#form-edit-kelas').attr('action', $(this).data('url'));
      $('#edit-k-nama').val($(this).data('nama'));
      openModal('#modal-edit-kelas');
    });

    $('.btn-close-modal').on('click', function () { closeModal($(this).data('target')); });

    $('.js-confirm-submit').on('submit', function (e) {
      if (!confirm($(this).data('confirm') || 'Yakin menghapus data ini?')) {
        e.preventDefault();
        return;
      }
      $(this).find('button[type="submit"]').prop('disabled', true).addClass('opacity-60 cursor-not-allowed');
    });

    $('.js-prevent-double').on('submit', function () {
      var btn = $(this).find('button[type="submit"]');
      if (btn.prop('disabled')) return false;
      var txt = btn.data('loading-text') || 'Memproses...';
      btn.prop('disabled', true).addClass('opacity-60 cursor-not-allowed').text(txt);
    });

    $(document).on('keydown', function (e) {
      if (e.key === 'Escape') closeModal('#modal-edit-kelas');
    });
  });
  </script>
@endpush
