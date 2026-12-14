<?php

namespace App\Http\Controllers\Dashboard\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Laporan;
use App\Models\Tanggapan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class RiwayatController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $laporanList = Laporan::with(['korban.kelas', 'terlapor.kelas', 'kategori', 'bukti', 'tanggapan.user', 'tindakLanjut'])
            ->where(function ($q) use ($user): void {
                $q->where('pelapor_id', $user->id)
                    ->orWhere('korban_id', $user->id);
            })
            ->latest()
            ->get();

        $reports = $laporanList->map(function (Laporan $l): array {
            $terlaporText = $l->terlapor->isNotEmpty()
                ? $l->terlapor->map(fn ($t) => $t->name.($t->kelas ? " ({$t->kelas->nama_kelas})" : ''))->implode(', ')
                : 'Tidak diketahui';

            $korbanText = $l->korban
                ? $l->korban->name.($l->korban->kelas ? " ({$l->korban->kelas->nama_kelas})" : '')
                : '-';

            $logs = $l->tanggapan
                ->filter(fn (Tanggapan $t): bool => trim((string) $t->catatan) !== '')
                ->map(function (Tanggapan $t): array {
                    $who = $t->user?->role === 'guru_bk' ? 'Guru BK' : 'Siswa';

                    return [
                        't' => $t->created_at?->toIso8601String(),
                        'step' => $t->tahap,
                        'who' => $who,
                        'msg' => $t->catatan,
                        'show' => true,
                    ];
                })->values()->all();

            $evaluated = $l->tanggapan->contains(
                fn (Tanggapan $t): bool => str_contains((string) $t->catatan, 'sudah aman')
            );

            $hasBkResponse = $l->tanggapan->contains(
                fn (Tanggapan $t): bool => $t->user?->role === 'guru_bk'
            );
            $canModify = in_array($l->status, ['diterima', 'diproses'], true)
                && ! $hasBkResponse
                && $l->tindakLanjut->isEmpty();

            return [
                'db_id' => $l->id,
                'id' => 'LB-'.$l->created_at?->format('Y').'-'.str_pad((string) $l->id, 3, '0', STR_PAD_LEFT),
                'date' => $l->tanggal_kejadian?->toIso8601String() ?? $l->created_at?->toIso8601String(),
                'date_iso' => $l->tanggal_kejadian?->format('Y-m-d') ?? $l->created_at?->format('Y-m-d'),
                'lokasi' => $l->lokasi_kejadian,
                'kat' => $l->kategori->pluck('nama')->implode(', ') ?: 'Umum',
                'kategori_ids' => $l->kategori->pluck('id')->values()->all(),
                'peran' => ucfirst($l->peran_pelapor),
                'korban' => $korbanText,
                'terlapor' => $terlaporText,
                'status' => $l->status,
                'can_modify' => $canModify,
                'evaluated' => $evaluated,
                'tindak' => $l->tindakLanjut->pluck('jenis')->map(fn ($j) => ucfirst(str_replace('_', ' ', $j)))->values()->all(),
                'kron' => $l->deskripsi,
                'bukti' => $l->bukti->map(fn ($b): array => [
                    $b->tipe === 'dokumen' ? 'dok' : $b->tipe,
                    basename($b->file_path),
                ])->values()->all(),
                'log' => $logs,
            ];
        })->values()->all();

        $kategoriList = Kategori::orderBy('nama')->get(['id', 'nama']);

        return view('dashboard.siswa.riwayat', [
            'reports' => $reports,
            'kategoriList' => $kategoriList,
        ]);
    }

    public function update(Request $request, Laporan $laporan): JsonResponse
    {
        $user = $request->user();

        if ($laporan->pelapor_id !== $user->id && $laporan->korban_id !== $user->id) {
            abort(403);
        }

        if (! $this->canModify($laporan)) {
            return response()->json([
                'ok' => false,
                'message' => 'Laporan yang sudah ditanggapi Guru BK tidak dapat diubah.',
            ], 422);
        }

        $validated = $request->validate([
            'lokasi_kejadian' => ['required', 'string', 'max:255'],
            'tanggal_kejadian' => ['required', 'date'],
            'deskripsi' => ['required', 'string', 'min:10'],
            'kategori_ids' => ['required', 'array', 'min:1'],
            'kategori_ids.*' => ['integer', 'exists:kategori,id'],
        ]);

        $laporan->update([
            'lokasi_kejadian' => $validated['lokasi_kejadian'],
            'tanggal_kejadian' => $validated['tanggal_kejadian'],
            'deskripsi' => $validated['deskripsi'],
        ]);

        $laporan->kategori()->sync($validated['kategori_ids']);
        $laporan->load('kategori');

        return response()->json([
            'ok' => true,
            'message' => 'Laporan berhasil diperbarui.',
            'laporan' => [
                'lokasi' => $laporan->lokasi_kejadian,
                'date' => $laporan->tanggal_kejadian?->toIso8601String(),
                'date_iso' => $laporan->tanggal_kejadian?->format('Y-m-d'),
                'kron' => $laporan->deskripsi,
                'kat' => $laporan->kategori->pluck('nama')->implode(', ') ?: 'Umum',
                'kategori_ids' => $laporan->kategori->pluck('id')->values()->all(),
            ],
        ]);
    }

    public function destroy(Request $request, Laporan $laporan): JsonResponse
    {
        $user = $request->user();

        if ($laporan->pelapor_id !== $user->id && $laporan->korban_id !== $user->id) {
            abort(403);
        }

        if (! $this->canModify($laporan)) {
            return response()->json([
                'ok' => false,
                'message' => 'Laporan yang sudah ditanggapi Guru BK tidak dapat dihapus.',
            ], 422);
        }

        $laporan->load('bukti');
        foreach ($laporan->bukti as $bukti) {
            if ($bukti->file_path) {
                Storage::disk('public')->delete($bukti->file_path);
            }
        }

        $laporan->delete();

        return response()->json([
            'ok' => true,
            'message' => 'Laporan berhasil dihapus.',
        ]);
    }

    private function canModify(Laporan $laporan): bool
    {
        if (! in_array($laporan->status, ['diterima', 'diproses'], true)) {
            return false;
        }

        $laporan->loadMissing(['tanggapan.user', 'tindakLanjut']);

        $hasBkResponse = $laporan->tanggapan->contains(
            fn (Tanggapan $t): bool => $t->user?->role === 'guru_bk'
        );

        return ! $hasBkResponse && $laporan->tindakLanjut->isEmpty();
    }

    public function evaluasi(Request $request, Laporan $laporan): JsonResponse
    {
        $user = $request->user();

        if ($laporan->pelapor_id !== $user->id && $laporan->korban_id !== $user->id) {
            abort(403);
        }

        $aman = $request->boolean('aman');

        if ($aman) {
            Tanggapan::create([
                'laporan_id' => $laporan->id,
                'user_id' => $user->id,
                'tahap' => 'selesai',
                'catatan' => 'Dinilai sudah aman. Kasus diarsipkan.',
            ]);
        } else {
            $laporan->update(['status' => 'diproses']);

            Tanggapan::create([
                'laporan_id' => $laporan->id,
                'user_id' => $user->id,
                'tahap' => 'diproses',
                'catatan' => 'Kasus dibuka kembali (Reopen) oleh siswa dan diteruskan ke Guru BK.',
            ]);
        }

        return response()->json([
            'ok' => true,
            'status' => $laporan->status,
        ]);
    }

    public function sync(Request $request): JsonResponse
    {
        $user = $request->user();

        $rows = Laporan::with(['kategori', 'tanggapan' => fn ($q) => $q->latest()])
            ->where(function ($q) use ($user): void {
                $q->where('pelapor_id', $user->id)
                    ->orWhere('korban_id', $user->id);
            })
            ->latest()
            ->get()
            ->map(fn (Laporan $l): array => [
                'id' => $l->id,
                'kode' => 'LB-'.$l->created_at?->format('Y').'-'.str_pad((string) $l->id, 3, '0', STR_PAD_LEFT),
                'status' => $l->status,
                'kategori' => $l->kategori->pluck('nama')->implode(', ') ?: 'Umum',
                'updated_at' => $l->updated_at?->toIso8601String(),
                'last_note' => $l->tanggapan->first(fn (Tanggapan $t): bool => trim((string) $t->catatan) !== '')?->catatan,
            ])
            ->values();

        return response()->json([
            'synced_at' => now()->format('H:i:s'),
            'total' => $rows->count(),
            'reports' => $rows,
        ]);
    }
}
