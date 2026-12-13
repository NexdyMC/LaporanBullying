<?php

namespace App\Http\Controllers\Dashboard\Guru\Bk;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LaporanController extends Controller
{
    public function index(): View
    {
        return view('dashboard.guru_bk.laporan-masuk');
    }

    public function storeTanggapan(Request $request, int|string $id): RedirectResponse
    {
        return redirect()
            ->route('guru.bk.laporan.index')
            ->with('success', "Tanggapan untuk laporan #{$id} berhasil disimpan.");
    }
}
