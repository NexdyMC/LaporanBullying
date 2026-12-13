@extends('layouts.staff', ['pageTitle' => 'Kelola Kelas', 'roleLabel' => 'Admin'])

@section('title', 'Kelola Kelas | LaporBullying')

@section('staff_content')
  <section class="card flex flex-col justify-between gap-4 p-5 sm:flex-row sm:items-center">
    <div class="flex items-start gap-4">
      <span class="tile s-selesai"><i class="fa-solid fa-school" aria-hidden="true"></i></span>
      <div>
        <h2 class="font-heading text-xl font-bold">Kelola Data Kelas</h2>
        <p class="mt-0.5 text-xs text-muted sm:text-sm">Tambah, ubah, atau hapus daftar kelas yang digunakan pada akun siswa dan pelaporan.</p>
      </div>
    </div>
  </section>

  <section class="grid grid-cols-1 gap-6 lg:grid-cols-3">
    <div class="card p-5 space-y-4">
      <h3 class="font-heading text-lg font-bold border-b border-line pb-3">Tambah Kelas</h3>
      <form id="form-kelas" class="space-y-3">
        <div><label for="k-nama" class="lbl">Nama Kelas</label><input id="k-nama" type="text" class="fld" placeholder="Contoh: X RPL 1" required /></div>
        <button type="submit" class="btn bg-primary text-on w-full"><i class="fa-solid fa-plus" aria-hidden="true"></i>Simpan Kelas</button>
      </form>
    </div>

    <div class="card overflow-hidden lg:col-span-2">
      <table class="w-full text-left text-sm">
        <thead class="border-b border-line bg-soft/60 text-xs font-bold uppercase tracking-wider text-muted">
          <tr><th scope="col" class="px-5 py-3">Nama Kelas</th><th scope="col" class="px-5 py-3 text-right">Aksi</th></tr>
        </thead>
        <tbody id="tb-kelas" class="divide-y divide-line font-medium"></tbody>
      </table>
    </div>
  </section>
@endsection

@push('scripts')
  <script>
  $(function () {
    var KELAS = ['X RPL 1', 'X RPL 2', 'X TKJ 1', 'XI RPL 1', 'XI DKV 1', 'XII AKL 2'];
    function render() {
      $('#tb-kelas').html($.map(KELAS, function (k, i) {
        return '<tr><td class="px-5 py-3.5 font-bold">' + k + '</td>' +
          '<td class="px-5 py-3.5 text-right"><button type="button" class="del-k btn btn-bad" data-i="' + i + '">Hapus</button></td></tr>';
      }).join(''));
    }
    render();
    $('#form-kelas').on('submit', function (e) {
      e.preventDefault();
      var v = $.trim($('#k-nama').val());
      if (!v) return;
      KELAS.unshift(v);
      $('#k-nama').val('');
      render();
    });
    $(document).on('click', '.del-k', function () { KELAS.splice(+$(this).data('i'), 1); render(); });
  });
  </script>
@endpush
