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
        $sosLogs = SosAlert::with(['user.kelas', 'diakhiriOleh'])
            ->latest()
            ->get();

        return view('dashboard.guru_bk.konseling-sos', compact('sosLogs'));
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
