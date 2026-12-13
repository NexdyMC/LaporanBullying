<?php

namespace App\Http\Controllers\Dashboard\Guru\Bk;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class LaporanController extends Controller
{
    public function index(): Response
    {
        return response('Daftar Laporan Guru BK (view belum dibuat)', 200);
    }

    public function storeTanggapan(Request $request, int|string $id): RedirectResponse
    {
        return redirect()
            ->route('guru.bk.laporan.index')
            ->with('success', "Tanggapan untuk laporan #{$id} berhasil disimpan.");
    }
}
