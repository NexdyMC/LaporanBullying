<?php

namespace App\Http\Controllers\Dashboard\Guru\Bk;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'diterima' => DB::table('laporan')->where('status', 'diterima')->count(),
            'diproses' => DB::table('laporan')->whereIn('status', ['diverifikasi', 'diproses'])->count(),
            'selesai' => DB::table('laporan')->where('status', 'selesai')->count(),
            'ditolak' => DB::table('laporan')->where('status', 'ditolak')->count(),
        ];

        $laporanTerbaru = DB::table('laporan')
            ->leftJoin('users as korban', 'laporan.korban_id', '=', 'korban.id')
            ->leftJoin('kelas', 'korban.kelas_id', '=', 'kelas.id')
            ->select(
                'laporan.id',
                'laporan.peran_pelapor',
                'laporan.tanggal_kejadian',
                'laporan.lokasi_kejadian',
                'laporan.status',
                'korban.name as korban_nama',
                'kelas.nama_kelas as korban_kelas'
            )
            ->orderByDesc('laporan.created_at')
            ->limit(5)
            ->get();

        return view('dashboard.guru_bk.dashboard', compact('stats', 'laporanTerbaru'));
    }
}
