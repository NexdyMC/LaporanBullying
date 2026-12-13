@extends('layouts.staff', ['pageTitle' => 'Dashboard Admin', 'roleLabel' => 'Admin'])

@section('title', 'Dashboard Admin | LaporBullying')

@section('staff_content')
  <section class="card flex flex-col justify-between gap-4 p-5 sm:flex-row sm:items-center">
    <div class="flex items-start gap-4">
      <span class="tile s-diproses"><i class="fa-solid fa-user-shield" aria-hidden="true"></i></span>
      <div>
        <h2 class="font-heading text-xl font-bold">Panel Administrator</h2>
        <p class="mt-0.5 text-xs text-muted sm:text-sm">Kelola akun pengguna (Guru BK, Siswa, Kepala Sekolah, Admin), data kelas, dan kategori perundungan.</p>
      </div>
    </div>
    <a href="{{ route('admin.pengguna.index') }}" class="btn bg-primary text-on shrink-0"><i class="fa-solid fa-user-plus" aria-hidden="true"></i>Tambah Pengguna</a>
  </section>

  <section class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">
    <a href="{{ route('admin.pengguna.index') }}" class="card s-diproses block p-6 transition hover:shadow-md">
      <div class="flex items-start justify-between gap-3">
        <div><p class="text-xs font-semibold uppercase tracking-wider text-muted">Total Pengguna</p><p class="mt-2 font-heading text-4xl font-extrabold" style="color:rgb(var(--c))">128</p><p class="mt-1 text-xs text-muted">Siswa, Guru BK, Kepsek, Admin</p></div>
        <span class="tile"><i class="fa-solid fa-users" aria-hidden="true"></i></span>
      </div>
    </a>
    <a href="{{ route('admin.pengguna.index') }}" class="card s-diterima block p-6 transition hover:shadow-md">
      <div class="flex items-start justify-between gap-3">
        <div><p class="text-xs font-semibold uppercase tracking-wider text-muted">Guru BK</p><p class="mt-2 font-heading text-4xl font-extrabold" style="color:rgb(var(--c))">4</p><p class="mt-1 text-xs text-muted">Aktif menangani kasus</p></div>
        <span class="tile"><i class="fa-solid fa-user-tie" aria-hidden="true"></i></span>
      </div>
    </a>
    <a href="{{ route('admin.kelas.index') }}" class="card s-selesai block p-6 transition hover:shadow-md">
      <div class="flex items-start justify-between gap-3">
        <div><p class="text-xs font-semibold uppercase tracking-wider text-muted">Data Kelas</p><p class="mt-2 font-heading text-4xl font-extrabold" style="color:rgb(var(--c))">18</p><p class="mt-1 text-xs text-muted">X, XI, XII</p></div>
        <span class="tile"><i class="fa-solid fa-school" aria-hidden="true"></i></span>
      </div>
    </a>
    <a href="{{ route('admin.kategori.index') }}" class="card s-ditinjau block p-6 transition hover:shadow-md">
      <div class="flex items-start justify-between gap-3">
        <div><p class="text-xs font-semibold uppercase tracking-wider text-muted">Kategori</p><p class="mt-2 font-heading text-4xl font-extrabold" style="color:rgb(var(--c))">6</p><p class="mt-1 text-xs text-muted">Jenis perundungan</p></div>
        <span class="tile"><i class="fa-solid fa-tags" aria-hidden="true"></i></span>
      </div>
    </a>
  </section>
@endsection
