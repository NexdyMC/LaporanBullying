<?php

namespace App\Http\Controllers\Dashboard\Guru\Wali;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class LaporanController extends Controller
{
    public function index(): Response
    {
        return response('Daftar Laporan Wali Kelas (view belum dibuat)', 200);
    }

    public function storeObservasi(Request $request, int|string $id): RedirectResponse
    {
        return redirect()
            ->route('guru.wali.laporan.index')
            ->with('success', "Catatan observasi untuk laporan #{$id} berhasil disimpan.");
    }
}
