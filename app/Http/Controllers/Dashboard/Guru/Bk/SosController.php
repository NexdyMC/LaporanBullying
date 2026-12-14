<?php

namespace App\Http\Controllers\Dashboard\Guru\Bk;

use App\Http\Controllers\Controller;
use App\Models\SosAlert;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SosController extends Controller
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

        $jadwalList = DB::table('tindak_lanjut')
            ->join('laporan', 'tindak_lanjut.laporan_id', '=', 'laporan.id')
            ->leftJoin('users as korban', 'laporan.korban_id', '=', 'korban.id')
            ->leftJoin('kelas', 'korban.kelas_id', '=', 'kelas.id')
            ->leftJoin('users as bk', 'tindak_lanjut.guru_bk_id', '=', 'bk.id')
            ->where('tindak_lanjut.jenis', 'Konseling')
            ->select(
                'tindak_lanjut.id',
                'tindak_lanjut.laporan_id',
                'tindak_lanjut.tanggal',
                'tindak_lanjut.catatan',
                'korban.name as korban_nama',
                'kelas.nama_kelas as korban_kelas',
                'bk.name as guru_bk_nama'
            )
            ->orderByDesc('tindak_lanjut.tanggal')
            ->orderByDesc('tindak_lanjut.id')
            ->get();

        $guruBkContacts = DB::table('users')
            ->where('role', 'guru_bk')
            ->select('id', 'name', 'email', 'no_telepon')
            ->orderBy('name')
            ->get();

        return view('dashboard.guru_bk.konseling-sos', compact('kasusList', 'jadwalList', 'guruBkContacts'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'laporan_id' => ['required', 'integer', 'exists:laporan,id'],
            'tanggal' => ['required', 'date'],
            'jam' => ['nullable', 'string', 'max:10'],
            'catatan' => ['nullable', 'string', 'max:1900'],
        ]);

        $catatan = trim((string) ($validated['catatan'] ?? ''));
        if (! empty($validated['jam'])) {
            $catatan = "[{$validated['jam']} WIB] ".($catatan !== '' ? $catatan : 'Jadwal sesi konseling.');
        } elseif ($catatan === '') {
            $catatan = 'Jadwal sesi konseling.';
        }

        $now = now();
        DB::table('tindak_lanjut')->insert([
            'laporan_id' => $validated['laporan_id'],
            'guru_bk_id' => $request->user()->id,
            'jenis' => 'Konseling',
            'tanggal' => $validated['tanggal'],
            'catatan' => $catatan,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        return redirect()
            ->route('guru.bk.konseling.index')
            ->with('success', 'Jadwal konseling berhasil disimpan ke database.');
    }

    public function aktif(): JsonResponse
    {
        $sos = SosAlert::with(['user.kelas'])
            ->where('status', 'aktif')
            ->latest()
            ->first();

        if (! $sos) {
            return response()->json(['active' => false, 'sos' => null]);
        }

        return response()->json([
            'active' => true,
            'sos' => [
                'id' => $sos->id,
                'nama' => $sos->user?->name ?? 'Siswa',
                'kelas' => $sos->user?->kelas?->nama_kelas ?? '-',
                'lokasi' => $sos->lokasi ?: 'Lokasi belum dipilih',
                'waktu' => $sos->created_at?->format('H.i') ?? '',
            ],
        ]);
    }

    public function selesai(Request $request, SosAlert $sosAlert): JsonResponse
    {
        $sosAlert->update([
            'status' => 'selesai',
            'diakhiri_oleh_id' => $request->user()->id,
            'ended_at' => now(),
        ]);

        return response()->json([
            'ok' => true,
            'status' => 'selesai',
        ]);
    }
}
