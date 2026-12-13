@extends('layouts.staff', ['pageTitle' => 'Kelola Kategori', 'roleLabel' => 'Admin'])

@section('title', 'Kelola Kategori | LaporBullying')

@section('staff_content')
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
      <form id="form-kat" class="space-y-3">
        <div><label for="kat-nama" class="lbl">Nama Kategori</label><input id="kat-nama" type="text" class="fld" placeholder="Contoh: Siber" required /></div>
        <button type="submit" class="btn bg-primary text-on w-full"><i class="fa-solid fa-plus" aria-hidden="true"></i>Simpan Kategori</button>
      </form>
    </div>

    <div class="card overflow-hidden lg:col-span-2">
      <table class="w-full text-left text-sm">
        <thead class="border-b border-line bg-soft/60 text-xs font-bold uppercase tracking-wider text-muted">
          <tr><th scope="col" class="px-5 py-3">Kategori</th><th scope="col" class="px-5 py-3 text-right">Aksi</th></tr>
        </thead>
        <tbody id="tb-kat" class="divide-y divide-line font-medium"></tbody>
      </table>
    </div>
  </section>
@endsection

@push('scripts')
  <script>
  $(function () {
    var KAT = ['Fisik', 'Verbal', 'Sosial', 'Siber', 'Pemalakan', 'Pelecehan'];
    function render() {
      $('#tb-kat').html($.map(KAT, function (k, i) {
        return '<tr><td class="px-5 py-3.5 font-bold">' + k + '</td>' +
          '<td class="px-5 py-3.5 text-right"><button type="button" class="del-kat btn btn-bad" data-i="' + i + '">Hapus</button></td></tr>';
      }).join(''));
    }
    render();
    $('#form-kat').on('submit', function (e) {
      e.preventDefault();
      var v = $.trim($('#kat-nama').val());
      if (!v) return;
      KAT.unshift(v);
      $('#kat-nama').val('');
      render();
    });
    $(document).on('click', '.del-kat', function () { KAT.splice(+$(this).data('i'), 1); render(); });
  });
  </script>
@endpush
