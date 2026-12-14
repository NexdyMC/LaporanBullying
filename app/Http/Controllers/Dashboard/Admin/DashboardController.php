<?php

namespace App\Http\Controllers\Dashboard\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\kelas;
use App\Models\Laporan;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total_pengguna' => User::count(),
            'total_guru_bk' => User::where('role', 'guru_bk')->count(),
            'total_siswa' => User::where('role', 'siswa')->count(),
            'total_admin' => User::where('role', 'admin')->count(),
            'total_kelas' => kelas::count(),
            'total_kategori' => Kategori::count(),
            'total_laporan' => Laporan::count(),
        ];

        $laporanLogs = DB::table('laporan')
            ->select(
                'laporan.id as laporan_id',
                'laporan.status',
                'laporan.created_at as waktu'
            )
            ->orderByDesc('laporan.created_at')
            ->limit(10)
            ->get()
            ->map(fn ($row): array => [
                'waktu' => (string) $row->waktu,
                'kode' => '#LPR-'.str_pad((string) $row->laporan_id, 3, '0', STR_PAD_LEFT),
                'aktivitas' => 'Laporan masuk ('.ucfirst((string) $row->status).')',
                'badge' => 's-diterima',
                'oleh' => 'Siswa',
                'role' => 'siswa',
            ]);

        $tanggapanLogs = DB::table('tanggapan')
            ->leftJoin('users', 'tanggapan.user_id', '=', 'users.id')
            ->select(
                'tanggapan.laporan_id',
                'tanggapan.tahap',
                'tanggapan.created_at as waktu',
                'users.name as user_nama',
                'users.role as user_role'
            )
            ->orderByDesc('tanggapan.created_at')
            ->limit(10)
            ->get()
            ->map(fn ($row): array => [
                'waktu' => (string) $row->waktu,
                'kode' => '#LPR-'.str_pad((string) $row->laporan_id, 3, '0', STR_PAD_LEFT),
                'aktivitas' => 'Update status: '.ucfirst((string) $row->tahap),
                'badge' => 's-diproses',
                'oleh' => $row->user_nama ?: '-',
                'role' => $row->user_role ?: '-',
            ]);

        $tindakLogs = DB::table('tindak_lanjut')
            ->leftJoin('users', 'tindak_lanjut.guru_bk_id', '=', 'users.id')
            ->select(
                'tindak_lanjut.laporan_id',
                'tindak_lanjut.jenis',
                'tindak_lanjut.created_at as waktu',
                'users.name as user_nama',
                'users.role as user_role'
            )
            ->orderByDesc('tindak_lanjut.created_at')
            ->limit(10)
            ->get()
            ->map(fn ($row): array => [
                'waktu' => (string) $row->waktu,
                'kode' => '#LPR-'.str_pad((string) $row->laporan_id, 3, '0', STR_PAD_LEFT),
                'aktivitas' => 'Tindak lanjut: '.$row->jenis,
                'badge' => 's-selesai',
                'oleh' => $row->user_nama ?: 'Guru BK',
                'role' => $row->user_role ?: 'guru_bk',
            ]);

        $logs = collect()
            ->concat($laporanLogs)
            ->concat($tanggapanLogs)
            ->concat($tindakLogs)
            ->sortByDesc('waktu')
            ->take(10)
            ->values();

        return view('dashboard.admin.dashboard-admin', compact('stats', 'logs'));
    }
}
