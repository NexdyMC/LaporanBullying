<?php

namespace App\Http\Controllers\Dashboard\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class RiwayatController extends Controller
{
    public function index(): View
    {
        return view('dashboard.siswa.riwayat');
    }
}
