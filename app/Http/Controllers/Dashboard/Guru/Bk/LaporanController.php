<?php

namespace App\Http\Controllers\Dashboard\Guru\Bk;

use App\Http\Controllers\Controller;
use App\Models\Laporan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class LaporanController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->string('status')->toString();
        $q = $request->string('q')->toString();

        $query = DB::table('laporan')
            ->leftJoin('users as korban', 'laporan.korban_id', '=', 'korban.id')
            ->leftJoin('kelas', 'korban.kelas_id', '=', 'kelas.id')
            ->select(
                'laporan.id',
                'laporan.peran_pelapor',
                'laporan.tanggal_kejadian',
                'laporan.lokasi_kejadian',
                'laporan.deskripsi',
                'laporan.status',
                'korban.name as korban_nama',
                'kelas.nama_kelas as korban_kelas'
            )
            ->orderByDesc('laporan.created_at');

        if ($status !== '' && $status !== 'semua') {
            $query->where('laporan.status', $status);
        }

        if ($q !== '') {
            $query->where(function ($sub) use ($q): void {
                $sub->where('laporan.lokasi_kejadian', 'like', "%{$q}%")
                    ->orWhere('korban.name', 'like', "%{$q}%");
            });
        }

        $laporan = $query->get();
        $ids = $laporan->pluck('id')->all();
        $buktiMap = [];

        if ($ids !== []) {
            $buktiRows = DB::table('bukti_laporan')
                ->whereIn('laporan_id', $ids)
                ->select('laporan_id', 'tipe', 'file_path')
                ->orderBy('id')
                ->get();

            foreach ($buktiRows as $row) {
                $path = (string) $row->file_path;
                $url = str_starts_with($path, 'http') ? $path : asset('storage/'.ltrim($path, '/'));
                $buktiMap[$row->laporan_id][] = [
                    'tipe' => $row->tipe,
                    'url' => $url,
                ];
            }
        }

        return view('dashboard.guru_bk.laporan-masuk', compact('laporan', 'buktiMap', 'status', 'q'));
    }

    public function storeTanggapan(Request $request, int|string $id): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:diterima,diverifikasi,diproses,selesai,ditolak'],
            'catatan' => ['nullable', 'string', 'max:2000'],
        ]);

        $catatan = trim((string) ($validated['catatan'] ?? ''));
        $tahap = $validated['status'] === 'ditolak' ? 'diverifikasi' : $validated['status'];
        $userId = $request->user()?->id ?? 1;
        $now = now();

        DB::transaction(function () use ($id, $validated, $tahap, $catatan, $userId, $now): void {
            $currentStatus = DB::table('laporan')->where('id', $id)->value('status');

            DB::table('laporan')
                ->where('id', $id)
                ->update([
                    'status' => $validated['status'],
                    'updated_at' => $now,
                ]);

            $shouldInsert = $catatan !== '' || $currentStatus !== $validated['status'];
            $isDuplicate = DB::table('tanggapan')
                ->where('laporan_id', $id)
                ->where('user_id', $userId)
                ->where('tahap', $tahap)
                ->where('catatan', $catatan !== '' ? $catatan : null)
                ->where('created_at', '>=', now()->subSeconds(10))
                ->exists();

            if ($shouldInsert && ! $isDuplicate) {
                DB::table('tanggapan')->insert([
                    'laporan_id' => $id,
                    'user_id' => $userId,
                    'tahap' => $tahap,
                    'catatan' => $catatan !== '' ? $catatan : "Status diperbarui menjadi {$validated['status']}.",
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        });

        return redirect()
            ->route('guru.bk.laporan.index')
            ->with('success', "Tanggapan & status untuk laporan #{$id} berhasil disimpan.");
    }

    public function destroy(Laporan $laporan): RedirectResponse
    {
        $id = $laporan->id;
        $laporan->delete();

        return redirect()
            ->route('guru.bk.laporan.index')
            ->with('success', "Laporan #{$id} beserta seluruh file buktinya berhasil dihapus.");
    }
}
