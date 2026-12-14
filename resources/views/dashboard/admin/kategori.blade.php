@extends('layouts.staff', ['pageTitle' => 'Kelola Kategori', 'roleLabel' => 'Admin'])

@section('title', 'Kelola Kategori | LaporBullying')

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
      <span class="tile s-ditinjau"><i class="fa-solid fa-tags" aria-hidden="true"></i></span>
      <div>
        <h2 class="font-heading text-xl font-bold">Kelola Kategori Perundungan</h2>
        <p class="mt-0.5 text-xs text-muted sm:text-sm">Atur daftar kategori perundungan yang bisa dipilih siswa saat membuat laporan.</p>
      </div>
    </div>
  </section>

  <section class="grid grid-cols-1 gap-6 lg:grid-cols-3">
    <div class="card p-5 space-y-4">
      <h3 class="font-heading text-lg font-bold border-b border-line pb-3">Tambah Kategori</h3>
      <form method="POST" action="{{ route('admin.kategori.store') }}" class="js-prevent-double space-y-3">
        @csrf
        <div>
          <label for="kat-nama" class="lbl">Nama Kategori</label>
          <input id="kat-nama" name="nama" type="text" value="{{ old('nama') }}" class="fld @error('nama') is-invalid @enderror" placeholder="Contoh: Siber" required maxlength="100" />
        </div>
        <button type="submit" class="btn bg-primary text-on w-full" data-loading-text="Menyimpan...">
          <i class="fa-solid fa-plus" aria-hidden="true"></i>Simpan Kategori
        </button>
      </form>
    </div>

    <div class="card overflow-hidden lg:col-span-2">
      <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
          <thead class="border-b border-line bg-soft/60 text-xs font-bold uppercase tracking-wider text-muted">
            <tr>
              <th scope="col" class="px-5 py-3">Kategori</th>
              <th scope="col" class="px-3 py-3">Dipakai di Laporan</th>
              <th scope="col" class="px-5 py-3 text-right">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-line font-medium">
            @forelse ($kategoriList as $kat)
              <tr class="hover:bg-soft/40">
                <td class="px-5 py-3.5 font-bold">{{ $kat->nama }}</td>
                <td class="px-3 py-3.5 text-muted">{{ $kat->laporan_count }} laporan</td>
                <td class="px-5 py-3.5 text-right whitespace-nowrap">
                  <div class="inline-flex gap-1.5">
                    <button type="button"
                            class="btn-edit-kat btn btn-line h-9 px-3 text-xs"
                            data-url="{{ route('admin.kategori.update', $kat) }}"
                            data-nama="{{ $kat->nama }}">
                      <i class="fa-solid fa-pen" aria-hidden="true"></i>Edit
                    </button>
                    <form method="POST" action="{{ route('admin.kategori.destroy', $kat) }}" class="inline js-confirm-submit" data-confirm="Hapus kategori &quot;{{ $kat->nama }}&quot;?">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-bad h-9 px-3 text-xs"><i class="fa-solid fa-trash" aria-hidden="true"></i>Hapus</button>
                    </form>
                  </div>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="3" class="px-5 py-10 text-center text-muted">Belum ada data kategori.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </section>

  <!-- Modal Edit Kategori -->
  <div id="modal-edit-kat" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 p-4" role="dialog" aria-modal="true" aria-labelledby="edit-kat-title">
    <div class="w-full max-w-md rounded-2xl border border-line bg-surface p-6 space-y-4">
      <div class="flex items-center justify-between gap-3 border-b border-line pb-3">
        <h3 id="edit-kat-title" class="font-heading text-lg font-bold">Edit Kategori</h3>
        <button type="button" class="btn-close-modal rounded-lg p-1.5 text-muted hover:bg-soft hover:text-text" data-target="#modal-edit-kat" aria-label="Tutup"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button>
      </div>
      <form id="form-edit-kat" method="POST" action="" class="js-prevent-double space-y-3">
        @csrf
        @method('PUT')
        <div>
          <label for="edit-kat-nama" class="lbl">Nama Kategori</label>
          <input id="edit-kat-nama" name="nama" type="text" class="fld" required maxlength="100" />
        </div>
        <div class="flex gap-2 pt-2">
          <button type="button" class="btn-close-modal btn btn-line flex-1" data-target="#modal-edit-kat">Batal</button>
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

    $('.btn-edit-kat').on('click', function () {
      $('#form-edit-kat').attr('action', $(this).data('url'));
      $('#edit-kat-nama').val($(this).data('nama'));
      openModal('#modal-edit-kat');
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
      if (e.key === 'Escape') closeModal('#modal-edit-kat');
    });
  });
  </script>
@endpush
