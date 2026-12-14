<?php

namespace App\Http\Controllers\Dashboard\Guru\Bk;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReopenController extends Controller
{
    public function index(Request $request): View
    {
        $statusFilter = $request->string('status', 'semua')->toString();

        $baseQuery = DB::table('laporan')
            ->leftJoin('users as korban', 'laporan.korban_id', '=', 'korban.id')
            ->leftJoin('kelas', 'korban.kelas_id', '=', 'kelas.id')
            ->whereIn('laporan.status', ['reopen', 'diproses', 'diverifikasi', 'diterima'])
            ->select(
                'laporan.id',
                'laporan.tanggal_kejadian',
                'laporan.lokasi_kejadian',
                'laporan.deskripsi',
                'laporan.status',
                'laporan.created_at',
                'korban.name as korban_nama',
                'kelas.nama_kelas as korban_kelas'
            )
            ->orderByRaw("CASE WHEN laporan.status = 'reopen' THEN 0 ELSE 1 END")
            ->orderByDesc('laporan.updated_at');

        $allActive = $baseQuery->get();
        $jmlReopen = $allActive->where('status', 'reopen')->count();

        $laporanList = $statusFilter !== 'semua' && $statusFilter !== ''
            ? $allActive->where('status', $statusFilter)->values()
            : $allActive->values();

        $ids = $allActive->pluck('id')->all();

        $kategoriMap = [];
        $terlaporMap = [];
        $tindakMap = [];
        $tanggapanMap = [];
        $buktiMap = [];

        if ($ids !== []) {
            $kategoriRows = DB::table('laporan_kategori')
                ->join('kategori', 'laporan_kategori.kategori_id', '=', 'kategori.id')
                ->whereIn('laporan_kategori.laporan_id', $ids)
                ->select('laporan_kategori.laporan_id', 'kategori.nama')
                ->get();
            foreach ($kategoriRows as $row) {
                $kategoriMap[$row->laporan_id][] = $row->nama;
            }

            $terlaporRows = DB::table('laporan_terlapor')
                ->join('users', 'laporan_terlapor.terlapor_id', '=', 'users.id')
                ->leftJoin('kelas', 'users.kelas_id', '=', 'kelas.id')
                ->whereIn('laporan_terlapor.laporan_id', $ids)
                ->select('laporan_terlapor.laporan_id', 'users.name', 'kelas.nama_kelas')
                ->get();
            foreach ($terlaporRows as $row) {
                $label = $row->name.($row->nama_kelas ? " ({$row->nama_kelas})" : '');
                $terlaporMap[$row->laporan_id][] = $label;
            }

            $tindakRows = DB::table('tindak_lanjut')
                ->leftJoin('users as bk', 'tindak_lanjut.guru_bk_id', '=', 'bk.id')
                ->whereIn('tindak_lanjut.laporan_id', $ids)
                ->select(
                    'tindak_lanjut.laporan_id',
                    'tindak_lanjut.jenis',
                    'tindak_lanjut.tanggal',
                    'tindak_lanjut.catatan',
                    'tindak_lanjut.created_at',
                    'bk.name as guru_bk_nama'
                )
                ->orderBy('tindak_lanjut.tanggal')
                ->orderBy('tindak_lanjut.id')
                ->get();
            foreach ($tindakRows as $row) {
                $tindakMap[$row->laporan_id][] = $row;
            }

            $tanggapanRows = DB::table('tanggapan')
                ->leftJoin('users', 'tanggapan.user_id', '=', 'users.id')
                ->whereIn('tanggapan.laporan_id', $ids)
                ->select(
                    'tanggapan.laporan_id',
                    'tanggapan.tahap',
                    'tanggapan.catatan',
                    'tanggapan.created_at',
                    'users.name as user_nama',
                    'users.role as user_role'
                )
                ->orderBy('tanggapan.created_at')
                ->orderBy('tanggapan.id')
                ->get();
            foreach ($tanggapanRows as $row) {
                $tanggapanMap[$row->laporan_id][] = $row;
            }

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

        $kasus = $laporanList->map(function ($item) use ($kategoriMap, $terlaporMap, $tindakMap, $tanggapanMap, $buktiMap): array {
            $tindakItems = $tindakMap[$item->id] ?? [];
            $tanggapanItems = $tanggapanMap[$item->id] ?? [];
            $lastTindak = $tindakItems !== [] ? end($tindakItems) : null;

            $timeline = collect();
            $timeline->push([
                'tgl' => substr((string) $item->created_at, 0, 10) ?: $item->tanggal_kejadian,
                'tahap' => 'Diterima',
                'oleh' => 'Siswa',
                'ket' => $item->deskripsi,
                'sort' => (string) $item->created_at,
            ]);

            foreach ($tanggapanItems as $tg) {
                $roleLabel = match ($tg->user_role) {
                    'guru_bk' => 'Guru BK',
                    'admin' => 'Admin',
                    default => 'Siswa',
                };
                $timeline->push([
                    'tgl' => substr((string) $tg->created_at, 0, 10),
                    'tahap' => ucfirst((string) $tg->tahap),
                    'oleh' => $tg->user_nama ?: $roleLabel,
                    'ket' => $tg->catatan ?: 'Status laporan diperbarui.',
                    'sort' => (string) $tg->created_at,
                ]);
            }

            foreach ($tindakItems as $tl) {
                $timeline->push([
                    'tgl' => (string) $tl->tanggal,
                    'tahap' => (string) $tl->jenis,
                    'oleh' => $tl->guru_bk_nama ?: 'Guru BK',
                    'ket' => $tl->catatan ?: 'Tindak lanjut dicatat.',
                    'sort' => (string) $tl->created_at,
                ]);
            }

            return [
                'id' => $item->id,
                'kode' => '#LPR-'.str_pad((string) $item->id, 3, '0', STR_PAD_LEFT),
                'korban' => ($item->korban_nama ?: '-').($item->korban_kelas ? " ({$item->korban_kelas})" : ''),
                'terlapor' => isset($terlaporMap[$item->id]) ? implode(', ', $terlaporMap[$item->id]) : '-',
                'kategori' => isset($kategoriMap[$item->id]) ? implode(', ', $kategoriMap[$item->id]) : 'Umum',
                'tindak_terakhir' => $lastTindak ? $lastTindak->jenis : 'Belum ada tindak lanjut',
                'status' => $item->status,
                'korban_nama' => $item->korban_nama ?: '-',
                'korban_kelas' => $item->korban_kelas ?: '-',
                'tanggal_kejadian' => $item->tanggal_kejadian,
                'deskripsi' => $item->deskripsi,
                'bukti' => $buktiMap[$item->id] ?? [],
                'timeline' => $timeline->sortBy('sort')->values()->all(),
            ];
        })->values();

        $selectedId = (int) $request->integer('id', $kasus->first()['id'] ?? 0);
        if ($kasus->isNotEmpty() && ! $kasus->contains('id', $selectedId)) {
            $selectedId = (int) $kasus->first()['id'];
        }

        return view('dashboard.guru_bk.manajemen-kasus', [
            'kasus' => $kasus,
            'jmlReopen' => $jmlReopen,
            'statusFilter' => $statusFilter,
            'selectedId' => $selectedId,
        ]);
    }

    public function storeTindakLanjut(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'jenis' => ['required', 'in:Konseling,Mediasi,Panggilan Orang Tua,Pembinaan,Sanksi'],
            'tanggal' => ['required', 'date'],
            'catatan' => ['required', 'string', 'max:2000'],
        ]);

        abort_unless(DB::table('laporan')->where('id', $id)->exists(), 404);

        $now = now();
        DB::transaction(function () use ($id, $validated, $request, $now): void {
            DB::table('tindak_lanjut')->insert([
                'laporan_id' => $id,
                'guru_bk_id' => $request->user()->id,
                'jenis' => $validated['jenis'],
                'tanggal' => $validated['tanggal'],
                'catatan' => $validated['catatan'],
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            DB::table('laporan')
                ->where('id', $id)
                ->update([
                    'status' => 'diproses',
                    'updated_at' => $now,
                ]);
        });

        return redirect()
            ->route('guru.bk.kasus.index', ['id' => $id])
            ->with('success', "Tindak lanjut \"{$validated['jenis']}\" untuk kasus #LPR-".str_pad((string) $id, 3, '0', STR_PAD_LEFT).' berhasil disimpan.');
    }

    public function markSelesai(Request $request, int $id): RedirectResponse
    {
        abort_unless(DB::table('laporan')->where('id', $id)->exists(), 404);

        $now = now();
        DB::transaction(function () use ($id, $request, $now): void {
            DB::table('laporan')
                ->where('id', $id)
                ->update([
                    'status' => 'selesai',
                    'updated_at' => $now,
                ]);

            DB::table('tanggapan')->insert([
                'laporan_id' => $id,
                'user_id' => $request->user()->id,
                'tahap' => 'selesai',
                'catatan' => 'Kasus dinyatakan selesai oleh Guru BK dan siap dipantau/dievaluasi.',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        });

        return redirect()
            ->route('guru.bk.kasus.index')
            ->with('success', 'Kasus #LPR-'.str_pad((string) $id, 3, '0', STR_PAD_LEFT).' ditandai Selesai.');
    }
}
