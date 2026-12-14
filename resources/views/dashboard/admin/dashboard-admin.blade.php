@extends('layouts.staff', ['pageTitle' => 'Dashboard Admin', 'roleLabel' => 'Admin'])

@section('title', 'Dashboard Admin | LaporBullying')

@section('staff_content')
  <section class="card flex flex-col justify-between gap-4 p-5 sm:flex-row sm:items-center">
    <div class="flex items-start gap-4">
      <span class="tile s-diproses"><i class="fa-solid fa-user-shield" aria-hidden="true"></i></span>
      <div>
        <h2 class="font-heading text-xl font-bold">Panel Administrator</h2>
        <p class="mt-0.5 text-xs text-muted sm:text-sm">Kelola akun pengguna (Admin, Guru BK, Siswa), data kelas, dan kategori perundungan.</p>
      </div>
    </div>
    <a href="{{ route('admin.pengguna.index') }}" class="btn bg-primary text-on shrink-0"><i class="fa-solid fa-user-plus" aria-hidden="true"></i>Kelola Pengguna</a>
  </section>

  <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
    <a href="{{ route('admin.pengguna.index') }}" class="card s-diproses block p-5 transition hover:shadow-md">
      <div class="flex items-start justify-between gap-3">
        <div class="min-w-0">
          <p class="text-xs font-semibold uppercase tracking-wider text-muted">Total Pengguna</p>
          <p class="mt-2 font-heading text-3xl font-extrabold" style="color:rgb(var(--c))">{{ $stats['total_pengguna'] }}</p>
          <p class="mt-1 text-xs text-muted">Admin: {{ $stats['total_admin'] }}</p>
        </div>
        <span class="tile shrink-0"><i class="fa-solid fa-users" aria-hidden="true"></i></span>
      </div>
    </a>

    <a href="{{ route('admin.pengguna.index', ['role' => 'guru_bk']) }}" class="card s-diterima block p-5 transition hover:shadow-md">
      <div class="flex items-start justify-between gap-3">
        <div class="min-w-0">
          <p class="text-xs font-semibold uppercase tracking-wider text-muted">Guru BK</p>
          <p class="mt-2 font-heading text-3xl font-extrabold" style="color:rgb(var(--c))">{{ $stats['total_guru_bk'] }}</p>
          <p class="mt-1 text-xs text-muted">Akun penanganan kasus</p>
        </div>
        <span class="tile shrink-0"><i class="fa-solid fa-user-tie" aria-hidden="true"></i></span>
      </div>
    </a>

    <a href="{{ route('admin.pengguna.index', ['role' => 'siswa']) }}" class="card s-selesai block p-5 transition hover:shadow-md">
      <div class="flex items-start justify-between gap-3">
        <div class="min-w-0">
          <p class="text-xs font-semibold uppercase tracking-wider text-muted">Siswa</p>
          <p class="mt-2 font-heading text-3xl font-extrabold" style="color:rgb(var(--c))">{{ $stats['total_siswa'] }}</p>
          <p class="mt-1 text-xs text-muted">Akun pelapor terdaftar</p>
        </div>
        <span class="tile shrink-0"><i class="fa-solid fa-user-graduate" aria-hidden="true"></i></span>
      </div>
    </a>

    <a href="{{ route('admin.kelas.index') }}" class="card s-selesai block p-5 transition hover:shadow-md">
      <div class="flex items-start justify-between gap-3">
        <div class="min-w-0">
          <p class="text-xs font-semibold uppercase tracking-wider text-muted">Data Kelas</p>
          <p class="mt-2 font-heading text-3xl font-extrabold" style="color:rgb(var(--c))">{{ $stats['total_kelas'] }}</p>
          <p class="mt-1 text-xs text-muted">Rombongan belajar aktif</p>
        </div>
        <span class="tile shrink-0"><i class="fa-solid fa-school" aria-hidden="true"></i></span>
      </div>
    </a>

    <a href="{{ route('admin.kategori.index') }}" class="card s-ditinjau block p-5 transition hover:shadow-md lg:col-span-2">
      <div class="flex items-start justify-between gap-3">
        <div class="min-w-0">
          <p class="text-xs font-semibold uppercase tracking-wider text-muted">Kategori</p>
          <p class="mt-2 font-heading text-3xl font-extrabold" style="color:rgb(var(--c))">{{ $stats['total_kategori'] }}</p>
          <p class="mt-1 text-xs text-muted">Jenis perundungan</p>
        </div>
        <span class="tile shrink-0"><i class="fa-solid fa-tags" aria-hidden="true"></i></span>
      </div>
    </a>

    <div class="card s-ditolak block p-5 lg:col-span-2">
      <div class="flex items-start justify-between gap-3">
        <div class="min-w-0">
          <p class="text-xs font-semibold uppercase tracking-wider text-muted">Total Laporan</p>
          <p class="mt-2 font-heading text-3xl font-extrabold" style="color:rgb(var(--c))">{{ $stats['total_laporan'] }}</p>
          <p class="mt-1 text-xs text-muted">Laporan masuk di sistem</p>
        </div>
        <span class="tile shrink-0"><i class="fa-solid fa-file-shield" aria-hidden="true"></i></span>
      </div>
    </div>
  </section>

  <!-- Log Aktivitas Terbaru (Non-Sensitif) -->
  <section class="card overflow-hidden">
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-line p-5">
      <div>
        <h3 class="font-heading text-lg font-bold">Log Aktivitas Terbaru</h3>
        <p class="mt-0.5 text-xs text-muted">Riwayat sistem tanpa menampilkan isi kronologi maupun catatan konseling rahasia.</p>
      </div>
      <span class="text-xs font-semibold text-primary">{{ $logs->count() }} aktivitas</span>
    </div>

    <div class="hidden overflow-x-auto md:block">
      <table class="w-full text-left text-sm">
        <thead class="border-b border-line bg-soft/60 text-xs font-bold uppercase tracking-wider text-muted">
          <tr>
            <th scope="col" class="px-5 py-3">Waktu</th>
            <th scope="col" class="px-3 py-3">Aktivitas / Tahap</th>
            <th scope="col" class="px-3 py-3">Kode</th>
            <th scope="col" class="px-3 py-3">Oleh</th>
            <th scope="col" class="px-5 py-3">Role</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-line font-medium">
          @forelse ($logs as $log)
            <tr class="hover:bg-soft/40">
              <td class="whitespace-nowrap px-5 py-3.5 text-xs text-muted">{{ $log['waktu'] }}</td>
              <td class="px-3 py-3.5">
                <span class="bd {{ $log['badge'] }}">{{ $log['aktivitas'] }}</span>
              </td>
              <td class="whitespace-nowrap px-3 py-3.5 font-bold">{{ $log['kode'] }}</td>
              <td class="px-3 py-3.5 text-xs">{{ $log['oleh'] }}</td>
              <td class="whitespace-nowrap px-5 py-3.5 text-xs capitalize text-muted">{{ str_replace('_', ' ', $log['role']) }}</td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="px-5 py-8 text-center text-xs text-muted">Belum ada log aktivitas di sistem.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <ul class="divide-y divide-line md:hidden">
      @forelse ($logs as $log)
        <li class="space-y-1.5 p-4">
          <div class="flex items-center justify-between gap-2">
            <span class="font-heading text-sm font-bold">{{ $log['kode'] }}</span>
            <span class="bd {{ $log['badge'] }}">{{ $log['aktivitas'] }}</span>
          </div>
          <p class="text-xs text-muted">{{ $log['oleh'] }} ({{ str_replace('_', ' ', $log['role']) }}) &bull; {{ $log['waktu'] }}</p>
        </li>
      @empty
        <li class="p-6 text-center text-xs text-muted">Belum ada log aktivitas.</li>
      @endforelse
    </ul>
  </section>
@endsection
