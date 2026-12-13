<?php

namespace App\Http\Controllers\Dashboard\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LaporanController extends Controller
{
    public function index(): View
    {
        return view('dashboard.siswa.laporan');
    }

    public function create(): View
    {
        return view('dashboard.siswa.form-laporan');
    }

    public function store(Request $request): RedirectResponse
    {
        return redirect()
            ->route('siswa.riwayat')
            ->with('success', 'Laporan berhasil dikirim dan siap dipantau di halaman Riwayat.');
    }
}
