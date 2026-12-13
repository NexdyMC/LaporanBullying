<?php

namespace App\Http\Controllers\Dashboard\Sekolah;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class LaporanController extends Controller
{
    public function index(): View
    {
        return view('dashboard.sekolah.rekap-laporan');
    }
}
