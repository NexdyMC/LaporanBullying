<?php

namespace App\Http\Controllers\Dashboard\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Laporan;
use App\Models\Tanggapan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BerandaController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $laporanList = Laporan::with(['korban.kelas', 'terlapor.kelas', 'kategori', 'tanggapan.user'])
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

            $evaluated = $l->tanggapan->contains(
                fn (Tanggapan $t): bool => str_contains((string) $t->catatan, 'sudah aman')
            );

            return [
                'db_id' => $l->id,
                'id' => 'LB-'.$l->created_at?->format('Y').'-'.str_pad((string) $l->id, 3, '0', STR_PAD_LEFT),
                'date' => $l->tanggal_kejadian?->toIso8601String() ?? $l->created_at?->toIso8601String(),
                'korban' => $korbanText,
                'terlapor' => $terlaporText,
                'kat' => $l->kategori->pluck('nama')->implode(', ') ?: 'Umum',
                'status' => $l->status,
                'evaluated' => $evaluated,
            ];
        })->values()->all();

        $todayUpdates = Tanggapan::whereIn('laporan_id', $laporanList->pluck('id'))
            ->latest()
            ->take(5)
            ->get()
            ->map(fn (Tanggapan $t): array => [
                't' => $t->created_at?->format('H:i') ?? '00:00',
                'i' => $t->tahap === 'selesai' ? 'fa-circle-check' : ($t->tahap === 'diproses' ? 'fa-gears' : 'fa-inbox'),
                'x' => ($t->catatan ?: 'Status diperbarui').' (LB-'.$t->created_at?->format('Y').'-'.str_pad((string) $t->laporan_id, 3, '0', STR_PAD_LEFT).')',
            ])->values()->all();

        return view('dashboard.siswa.beranda', [
            'reports' => $reports,
            'todayUpdates' => $todayUpdates,
            'kelasNama' => $user->kelas?->nama_kelas ?? '-',
        ]);
    }
}
