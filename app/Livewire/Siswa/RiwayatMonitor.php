<?php

namespace App\Livewire\Siswa;

use App\Models\Laporan;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Livewire\Component;

class RiwayatMonitor extends Component
{
    public function render(): View
    {
        $user = Auth::user();

        $laporan = $user
            ? Laporan::where(function ($q) use ($user): void {
                $q->where('pelapor_id', $user->id)
                    ->orWhere('korban_id', $user->id);
            })->get(['id', 'status', 'updated_at'])
            : collect();

        $counts = [
            'total' => $laporan->count(),
            'diterima' => $laporan->where('status', 'diterima')->count(),
            'ditinjau' => $laporan->whereIn('status', ['ditinjau', 'diverifikasi'])->count(),
            'diproses' => $laporan->where('status', 'diproses')->count(),
            'selesai' => $laporan->where('status', 'selesai')->count(),
            'ditolak' => $laporan->where('status', 'ditolak')->count(),
        ];

        return view('livewire.siswa.riwayat-monitor', [
            'counts' => $counts,
            'syncedAt' => now()->format('H:i:s'),
        ]);
    }
}
