<?php

namespace App\Http\Controllers\Dashboard\Guru\Bk;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PemantauanController extends Controller
{
    public function index(): View
    {
        $kasusList = DB::table('laporan')
            ->leftJoin('users as korban', 'laporan.korban_id', '=', 'korban.id')
            ->leftJoin('kelas', 'korban.kelas_id', '=', 'kelas.id')
            ->select(
                'laporan.id',
                'laporan.status',
                'korban.name as korban_nama',
                'kelas.nama_kelas as korban_kelas'
            )
            ->orderByDesc('laporan.updated_at')
            ->get();

        $pemantauanList = DB::table('tindak_lanjut')
            ->join('laporan', 'tindak_lanjut.laporan_id', '=', 'laporan.id')
            ->leftJoin('users as korban', 'laporan.korban_id', '=', 'korban.id')
            ->leftJoin('kelas', 'korban.kelas_id', '=', 'kelas.id')
            ->leftJoin('users as bk', 'tindak_lanjut.guru_bk_id', '=', 'bk.id')
            ->whereIn('tindak_lanjut.jenis', ['Pemantauan', 'Koordinasi WA'])
            ->select(
                'tindak_lanjut.id',
                'tindak_lanjut.laporan_id',
                'tindak_lanjut.jenis',
                'tindak_lanjut.tanggal',
                'tindak_lanjut.catatan',
                'laporan.status as laporan_status',
                'korban.name as korban_nama',
                'kelas.nama_kelas as korban_kelas',
                'bk.name as guru_bk_nama'
            )
            ->orderByDesc('tindak_lanjut.tanggal')
            ->orderByDesc('tindak_lanjut.id')
            ->get();

        return view('dashboard.guru_bk.tugas-pemantauan', compact('kasusList', 'pemantauanList'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'laporan_id' => ['required', 'integer', 'exists:laporan,id'],
            'jenis' => ['required', 'in:Pemantauan,Koordinasi WA'],
            'tanggal' => ['required', 'date'],
            'catatan' => ['required', 'string', 'max:2000'],
        ]);

        $now = now();
        DB::table('tindak_lanjut')->insert([
            'laporan_id' => $validated['laporan_id'],
            'guru_bk_id' => $request->user()->id,
            'jenis' => $validated['jenis'],
            'tanggal' => $validated['tanggal'],
            'catatan' => $validated['catatan'],
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        return redirect()
            ->route('guru.bk.pemantauan.index')
            ->with('success', 'Catatan pemantauan & koordinasi berhasil disimpan ke database.');
    }
}
